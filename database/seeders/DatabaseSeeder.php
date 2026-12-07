<?php

namespace Database\Seeders;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['client', 'employee', 'admin'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        }

        if (!app()->environment('local', 'testing')) {
            return;
        }

        $accounts = [
            ['client', 'Jonas', 'Jonaitis'],
            ['employee', 'Ieva', 'Petrauskaitė'],
            ['admin', 'Kasparas', 'Blažys'],
        ];

        foreach ($accounts as [$roleName, $firstName, $lastName]) {
            $user = User::firstOrCreate(
                ['email' => $roleName . '@example.test'],
                [
                    'name' => $firstName,
                    'last_name' => $lastName,
                    'password' => 'Demo12345!',
                ]
            );

            $role = Role::where('name', $roleName)->firstOrFail();
            $user->roles()->syncWithoutDetaching([$role->id]);
        }

        $conferences = [
            ['Interneto technologijos', 'Kaip kuriamos šiuolaikinės interneto svetainės.', 30],
            ['Duomenų analizė', 'Praktiniai duomenų analizės pavyzdžiai.', 60],
            ['Programavimo pagrindai', 'Programavimo uždavinių aptarimas.', -30],
        ];

        foreach ($conferences as [$title, $description, $days]) {
            $data = Conference::factory()->raw([
                'title' => $title,
                'description' => $description,
                'date' => today()->addDays($days)->toDateString(),
            ]);

            Conference::firstOrCreate(['title' => $title], $data);
        }
    }
}