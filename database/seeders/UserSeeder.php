<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate([
            'name' => 'admin',
            'email' => 'ghoneim@admin.com',
            'phone' => '01069867870',
            'type' => 'admin',
            'status' => 1,
        ], [
            'password' => bcrypt('test1234r'),
            'email_verified_at' => now(),
        ]);
    }
}
