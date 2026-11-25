<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Province;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::pluck('id', 'name');

        foreach (['provincias_espana.json', 'provincias_francia.json'] as $file) {
            foreach ($this->loadJson($file) ?? [] as $item) {
                $countryId = $countries[$item['PAIS_ID']] ?? null;

                if (! $countryId) {
                    continue;
                }

                Province::firstOrCreate([
                    'name' => $item['DESCRIPCION'],
                    'countrie_id' => $countryId,
                ]);
            }
        }
    }
}
