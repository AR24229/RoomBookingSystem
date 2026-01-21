<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $rooms = [
            'Aula 1', 'Aula 2', 'Aula 3', 'Aula 4',
            'Aula 22', 'Aula 23', 'Aula 24', 'Aula 25',
            'Aula 36', 'Aula 41',
            'Aula 124', 'Aula 126', 'Aula 127', 'Aula 128',
            'Aula F', 'Aula G', 'Aula Johnson',
            'Aula Magna', 'Aula MI6',
            'Laboratorio 125 Archimede', 'Laboratorio 236',
            'Sala Consiglio'
        ];

        foreach ($rooms as $roomName) {
            $capacity = 50;
            $description = 'Standard lecture room';

            if (str_contains($roomName, 'Laboratorio')) {
                $capacity = 30;
                $description = 'Computer laboratory with workstations';
            } elseif ($roomName === 'Aula Magna') {
                $capacity = 200;
                $description = 'Main conference hall';
            } elseif ($roomName === 'Sala Consiglio') {
                $capacity = 15;
                $description = 'Meeting room for staff';
            } elseif ($roomName === 'Aula MI6') {
                $capacity = 100;
                $description = 'Large lecture hall';
            }

            Room::create([
                'name' => $roomName,
                'capacity' => $capacity,
                'description' => $description
            ]);
        }
    }
}