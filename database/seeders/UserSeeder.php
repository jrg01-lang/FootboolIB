<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\Traits\LoadsJson;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use LoadsJson;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $visitantRole = Role::where('name', 'visitant')->firstOrFail();

        // Usuario administrador principal indicado en el enunciado
        User::firstOrCreate(
            ['email' => 'admin@footballib.com'],
            [
                'name' => 'ADMIN',
                'lastname' => 'FOOTBALLIB',
                'dni' => '00000000A',
                'phone' => '600000000',
                'password' => '12345678',
                'role_id' => $adminRole->id,
            ]
        );

        $data = $this->loadJson('users.json');
        foreach ($data['usuaris']['usuari'] ?? [] as $userData) {
            $email = mb_strtolower($userData['email']);

            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => mb_strtoupper($userData['nom']),
                    'lastname' => mb_strtoupper($userData['llinatges']),
                    'dni' => $userData['dni'],
                    'phone' => $userData['telefon'],
                    'password' => $userData['password'],
                    'role_id' => $adminRole->id,
                ]
            );
        }

        // 100 usuarios visitant generados mediante factory
        User::factory(100)->create([
            'role_id' => $visitantRole->id,
        ]);
    }
}
