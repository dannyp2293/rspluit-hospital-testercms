<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Doctor',
            'username' => 'doctor',
            'email' => 'doctor@mail.com',
            'password' => bcrypt('rahasia123'),
            'role' => 'doctor',
        ]);

        $user->assignRole('doctor');
    }
}
