<?php

namespace Database\Seeders\Traits;

use Illuminate\Support\Facades\File;

trait LoadsJson
{
    public function loadJson(string $filename)
    {
        $path = 'C:\\temp\\FootballIB\\' . $filename;

        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);

            if (is_array($data)) {
                return $data;
            }
        }
    }
}
