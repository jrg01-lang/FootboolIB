<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Person;
use App\Models\Referee;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RefereeSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::pluck('id', 'name');

        foreach ($this->loadJson('referees.json') ?? [] as $item) {
            if (Referee::where('shirt_number', $item['shirt_number'])->exists()) {
                continue;
            }

            $countryId = $countries[$item['country']] ?? null;

            if (! $countryId) {
                continue;
            }

            DB::transaction(function () use ($item, $countryId) {
                $person = Person::create([
                    'first_name' => $item['first_name'],
                    'last_name' => $item['last_name'],
                    'countrie_id' => $countryId,
                ]);

                Referee::create([
                    'person_id' => $person->id,
                    'shirt_number' => $item['shirt_number'],
                ]);
            });
        }
    }
}
