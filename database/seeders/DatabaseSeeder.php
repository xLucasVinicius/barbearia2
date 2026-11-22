<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Usuários de teste. A senha de todos é "password".
     */
    public function run(): void
    {
        User::factory()->owner()->create([
            'name' => 'Dono da Barbearia',
            'email' => 'dono@example.com',
            'phone' => '11900000001',
        ]);

        User::factory()->barber()->create([
            'name' => 'Carlos Barbeiro',
            'email' => 'carlos@example.com',
            'phone' => '11900000002',
        ]);

        User::factory()->barber()->create([
            'name' => 'Pedro Barbeiro',
            'email' => 'pedro@example.com',
            'phone' => '11900000003',
        ]);

        User::factory()->create([
            'name' => 'João Cliente',
            'email' => 'cliente@example.com',
            'phone' => '11900000004',
        ]);
    }
}
