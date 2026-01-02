<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@bengkelsoni.com',
        ], [
            'name' => 'Administrator',
            'password' => bcrypt('password'), // password default
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'operator@bengkelsoni.com',
        ], [
            'name' => 'Operator Bengkel',
            'password' => bcrypt('password'),
            'role' => 'operator',
        ]);

        User::updateOrCreate([
            'email' => 'gudang@bengkelsoni.com',
        ], [
            'name' => 'Kepala Gudang',
            'password' => bcrypt('password'),
            'role' => 'gudang',
        ]);
}
}
