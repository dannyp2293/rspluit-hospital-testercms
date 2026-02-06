<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FrontOfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Administrasi',
            'username' => 'administrasi',
            'email' => 'administrasi@mail.com',
            'password' => bcrypt('getwellsoon'),
            'role' => 'frontoffice',
        ]);

        $user->assignRole('frontoffice');
    }
}
