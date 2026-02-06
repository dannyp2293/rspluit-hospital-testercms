<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NationalHoliday;

class NationalHolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holidays = [
            ['holiday_date' => '2025-06-01', 'description' => 'Hari Lahir Pancasila'],
            ['holiday_date' => '2025-06-06', 'description' => 'Hari Raya Idul Adha 1446H'],
            ['holiday_date' => '2025-06-27', 'description' => 'Tahun Baru Islam 1447H'],
            ['holiday_date' => '2025-08-17', 'description' => 'Hari Kemerdekaan RI'],
            ['holiday_date' => '2025-09-05', 'description' => 'Maulid Nabi SAW'],
            ['holiday_date' => '2025-12-25', 'description' => 'Hari Raya Natal'],
        ];

        foreach ($holidays as $holiday) {
            NationalHoliday::updateOrCreate(
                ['holiday_date' => $holiday['holiday_date']],
                [
                    'description' => $holiday['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
