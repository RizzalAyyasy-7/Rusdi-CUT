<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categorie;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['admin', 'user'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        }

        foreach (['Pomade', 'Hair Tonic', 'Hair Color'] as $name) {
            Categorie::firstOrCreate(['name' => $name]);
        }

        User::firstOrCreate(
        ['username' => 'admin'],
        [
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => '12345678',
            'role_id' => Role::where('name', 'admin')->value('id'),
        ]);

        User::firstOrCreate(
        ['username' => 'user'],
        [
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => '12345678',
            'role_id' => Role::where('name', 'user')->value('id'),
        ]);


    }
}
