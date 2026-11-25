<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Matchday;
use App\Models\Player;
use App\Models\Referee;
use App\Models\Team;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = Team::pluck('id', 'name');
        $playersByTeam = Player::all()->groupBy('team_id')->map->pluck('id');
        $refereeIds = Referee::pluck('id');

        if ($refereeIds->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($teams, $playersByTeam, $refereeIds) {
            foreach ($this->loadJson('events.json') ?? [] as $item) {
                $homeTeamId = $teams[$item['team_name_home']] ?? null;
                $awayTeamId = $teams[$item['team_name_away']] ?? null;

                if (! $homeTeamId || ! $awayTeamId) {
                    continue;
                }

                $matchday = Matchday::firstOrCreate([
                    'day_of_reference' => $item['day_of_reference'],
                ]);

                $event = Event::create([
                    'day' => $item['day'],
                    'hour' => $item['hour'],
                    'home_team_id' => $homeTeamId,
                    'away_team_id' => $awayTeamId,
                    'home_goals' => $item['goals_home'],
                    'away_goals' => $item['goals_away'],
                    'matchday_id' => $matchday->id,
                    'matchday_day_of_reference' => $item['day_of_reference'],
                ]);

                $eventPlayerIds = ($playersByTeam[$homeTeamId] ?? collect())
                    ->merge($playersByTeam[$awayTeamId] ?? collect())
                    ->all();

                $event->players()->attach($eventPlayerIds);
                $event->referees()->attach($refereeIds->random());
            }
        });
    }
}
