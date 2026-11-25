<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Location;
use App\Models\Person;
use App\Models\Player;
use App\Models\Stadium;
use App\Models\Team;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayerSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::pluck('id', 'name');
        $locations = Location::pluck('id', 'name');
        $data = $this->loadJson('players.json') ?? [];

        DB::transaction(function () use ($data, $countries, $locations) {
            foreach ($data['stadiums'] ?? [] as $stadiumData) {
                $locationId = $locations[$stadiumData['location']] ?? null;

                if (! $locationId) {
                    continue;
                }

                $stadium = Stadium::firstOrCreate(
                    ['name' => $stadiumData['name']],
                    [
                        'address' => $stadiumData['address'],
                        'location_id' => $locationId,
                    ]
                );

                foreach ($stadiumData['teams'] ?? [] as $teamData) {
                    $team = Team::firstOrCreate(
                        ['name' => $teamData['name']],
                        ['stadium_id' => $stadium->id]
                    );

                    foreach ($teamData['players'] ?? [] as $playerData) {
                        $countryId = $countries[$playerData['country']] ?? null;

                        if (! $countryId) {
                            continue;
                        }

                        $person = Person::create([
                            'first_name' => $playerData['first_name'],
                            'last_name' => $playerData['last_name'],
                            'countrie_id' => $countryId,
                        ]);

                        Player::create([
                            'person_id' => $person->id,
                            'team_id' => $team->id,
                            'nickname' => $playerData['nickname'],
                            'shirt_number' => $playerData['shirt_number'],
                        ]);
                    }
                }
            }
        });
    }
}
