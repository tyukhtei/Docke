<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'permissions' => [
                'platform.index' => true,
                'platform.offices.list' => true,
                'platform.offices.create' => true,
                'platform.offices.edit' => true,
                'platform.offices.delete' => true,
                'platform.zones.list' => true,
                'platform.zones.create' => true,
                'platform.zones.edit' => true,
                'platform.zones.delete' => true,
            ],
        ]);
    }
}

