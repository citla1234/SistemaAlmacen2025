<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ome.com'],
            [
                'name' => 'Administrador',
                'password' => bcrypt('123456'),
            ]
        );
    }
}
