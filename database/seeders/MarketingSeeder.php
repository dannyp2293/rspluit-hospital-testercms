<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarketingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $user = User::create([
            'name' => 'Marketing',
            'username' => 'marketing',
            'email' => 'marketing@mail.com',
            'password' => bcrypt('rahasia123'),
            'role' => 'marketing',
        ]);

        $user->assignRole('marketing');
    }
}
