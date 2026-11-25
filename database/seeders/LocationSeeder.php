<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Province;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinces = Province::pluck('id', 'name');

        foreach (['localidades_espana.json', 'localidades_francia.json'] as $file) {
            foreach ($this->loadJson($file) ?? [] as $item) {
                $provinceId = $provinces[$item['PROVINCIA_ID']] ?? null;

                if (! $provinceId) {
                    continue;
                }

                Location::firstOrCreate([
                    'name' => $item['DESCRIPCION'],
                    'province_id' => $provinceId,
                ]);
            }
        }
    }
}
