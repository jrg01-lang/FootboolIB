<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;
use App\Http\Resources\LeagueStandingResource;
use App\Models\Event;
use App\Models\LeagueStanding;
use App\Models\MatchDay;
use App\Models\Player;
use App\Models\Referee;
use App\Models\Team;
use Exception;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $teamFilter = $request->query('name') ?? $request->query('team');

        // Cerca per 'paràmetres de consulta'
        $events = Event::with([
            'homeTeam',
            'awayTeam',
            'comments' => fn ($q) => $q->orderByDesc('created_at'),
            'comments.images',
        ])
            ->when($request->home, function ($q, $home) {
                $team = $this->resolveTeam($home);
                $q->where('team_id_home', $team->id);
            })
            ->when($teamFilter, function ($q, $teamValue) {
                $team = $this->resolveTeam($teamValue);
                $q->where(function ($subQuery) use ($team) {
                    $subQuery->where('team_id_home', $team->id)
                        ->orWhere('team_id_away', $team->id);
                });
            })
            ->orderBy('id')
            ->get();

        return EventResource::collection($events)->additional(['meta' => 'Events mostrats correctament']);
    }

    /**
     * Cerca per 'agrupació de rutes'.
     */
    public function find($value)
    {
        return $this->show($value);
    }

    /**
     * Display the specified resource (by ID or team name).
     */
    public function show($value)
    {
        $decoded = urldecode($value);

        if (is_numeric($decoded)) {
            return $this->showById((int) $decoded);
        }

        return $this->showByTeam($decoded);
    }

    /**
     * Cerca per 'Rutes separades': per ID.
     */
    public function showById($id)
    {
        $event = Event::with([
            'homeTeam',
            'awayTeam',
            'comments' => fn ($q) => $q->orderByDesc('created_at'),
            'comments.images',
        ])->findOrFail($id);

        return (new EventResource($event))->additional(['meta' => 'Event mostrat correctament']);
    }

    /**
     * Cerca per 'Rutes separades': partits com a local d'un equip.
     */
    public function showByTeamHome($team)
    {
        $teamModel = $this->resolveTeam($team);

        $events = Event::with([
            'homeTeam',
            'awayTeam',
            'comments' => fn ($q) => $q->orderByDesc('created_at'),
            'comments.images',
        ])
            ->where('team_id_home', $teamModel->id)
            ->orderBy('id')
            ->get();

        return EventResource::collection($events)->additional(['meta' => 'Events mostrats correctament']);
    }

    /**
     * Cerca per 'Rutes separades': partits com a local i visitant d'un equip.
     */
    public function showByTeam($team)
    {
        $teamModel = $this->resolveTeam($team);

        $events = Event::with([
            'homeTeam',
            'awayTeam',
            'comments' => fn ($q) => $q->orderByDesc('created_at'),
            'comments.images',
        ])
            ->where(function ($q) use ($teamModel) {
                $q->where('team_id_home', $teamModel->id)
                    ->orWhere('team_id_away', $teamModel->id);
            })
            ->orderBy('id')
            ->get();

        return EventResource::collection($events)->additional(['meta' => 'Events mostrats correctament']);
    }

    /**
     * Store a newly created matchday and its events in storage.
     */
    public function store(StoreEventRequest $request)
    {
        $validated = $request->validated();

        try {
            $createdEvents = DB::transaction(function () use ($validated) {
                $matchday = MatchDay::firstOrCreate([
                    'day_of_reference' => $validated['reference'],
                ]);

                $teamNames = collect($validated['events'])
                    ->flatMap(fn ($item) => [$item['team_name_home'], $item['team_name_away']])
                    ->unique()
                    ->values();

                $teams = Team::whereIn('name', $teamNames)->get()->keyBy('name');
                $events = [];

                foreach ($validated['events'] as $index => $item) {
                    $teamHome = $teams->get($item['team_name_home']);
                    $teamAway = $teams->get($item['team_name_away']);

                    $exists = Event::where('matchday_id', $matchday->id)
                        ->where('team_id_home', $teamHome->id)
                        ->where('team_id_away', $teamAway->id)
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            "events.{$index}" => [
                                "El partit {$teamHome->name} vs {$teamAway->name} ja existeix a la jornada {$matchday->day_of_reference}.",
                            ],
                        ]);
                    }

                    $event = Event::create([
                        'matchday_id' => $matchday->id,
                        'day' => $item['day'],
                        'hour' => $item['hour'],
                        'team_id_home' => $teamHome->id,
                        'team_id_away' => $teamAway->id,
                        'goals_home' => $item['goals_home'],
                        'goals_away' => $item['goals_away'],
                    ]);

                    // Associar àrbitre(s) i jugadors dels dos equips
                    $shirtNumbers = is_array($item['referee']) ? $item['referee'] : [$item['referee']];
                    $refereeIds = Referee::whereIn('shirt_number', array_map('intval', $shirtNumbers))->pluck('id');
                    $event->referees()->attach($refereeIds);

                    $playerIds = Player::whereIn('team_id', [$teamHome->id, $teamAway->id])->pluck('id');
                    $event->players()->attach($playerIds);

                    $event->load(['homeTeam', 'awayTeam', 'comments.images']);
                    $events[] = $event;
                }

                return $events;
            });

            return EventResource::collection(collect($createdEvents))
                ->additional(['meta' => 'Jornada i events creats correctament'])
                ->response()
                ->setStatusCode(201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calcula i mostra la classificació del torneig emprant una taula temporal.
     */
    public function standings()
    {
        DB::statement('DROP TEMPORARY TABLE IF EXISTS league_standings');

        Schema::create('league_standings', function (Blueprint $table) {
            $table->temporary();
            $table->id();
            $table->unsignedBigInteger('team_id')->unique();
            $table->integer('points')->default(0);
            $table->integer('goalsScored')->default(0);
            $table->integer('goalsAgainst')->default(0);
            $table->timestamps();
        });

        $standingsMap = [];

        foreach (Team::all() as $team) {
            $standingsMap[$team->id] = LeagueStanding::create([
                'team_id' => $team->id,
                'points' => 0,
                'goalsScored' => 0,
                'goalsAgainst' => 0,
            ]);
        }

        foreach (Event::all() as $event) {
            $homeStanding = $standingsMap[$event->team_id_home] ?? null;
            $awayStanding = $standingsMap[$event->team_id_away] ?? null;

            if (! $homeStanding || ! $awayStanding) {
                continue;
            }

            $goalsHome = (int) $event->goals_home;
            $goalsAway = (int) $event->goals_away;

            $homePoints = 0;
            $awayPoints = 0;

            if ($goalsHome > $goalsAway) {
                $homePoints = 3;
            } elseif ($goalsHome < $goalsAway) {
                $awayPoints = 3;
            } else {
                $homePoints = 1;
                $awayPoints = 1;
            }

            $homeStanding->points += $homePoints;
            $homeStanding->goalsScored += $goalsHome;
            $homeStanding->goalsAgainst += $goalsAway;
            $homeStanding->save();

            $awayStanding->points += $awayPoints;
            $awayStanding->goalsScored += $goalsAway;
            $awayStanding->goalsAgainst += $goalsHome;
            $awayStanding->save();
        }

        $standings = LeagueStanding::with('team')
            ->orderByDesc('points')
            ->orderByRaw('(goalsScored - goalsAgainst) DESC')
            ->orderByDesc('goalsScored')
            ->orderBy('goalsAgainst', 'asc')
            ->get();

        return LeagueStandingResource::collection($standings)->additional(['meta' => 'Classificació mostrada correctament']);
    }

    private function resolveTeam(string $value): Team
    {
        $decoded = urldecode($value);

        if (is_numeric($decoded)) {
            return Team::findOrFail((int) $decoded);
        }

        return Team::where('name', $decoded)->firstOrFail();
    }
}
