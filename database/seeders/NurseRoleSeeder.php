<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NurseRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'nurse',
            'username' => 'nurse',
            'email' => 'nurse@mail.com',
            'password' => bcrypt('rahasia123'),
            'role' => 'nurse',
        ]);

        $user->assignRole('nurse');
    }
}
