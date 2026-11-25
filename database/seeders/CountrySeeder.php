<?php

namespace Database\Seeders;

use App\Models\Country;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Country::firstOrCreate(['name' => 'Espanya']);

        $countries = $this->loadJson('countries.json') ?? [];
        foreach ($countries as $item) {
            Country::firstOrCreate(['name' => $item['DESCRIPCION']]);
        }
    }
}
