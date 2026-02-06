<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Support\Arr;

class DoctorScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $locations = ['Poli Umum', 'Poli Anak', 'Poli Kandungan', 'Poli Saraf', 'Poli Kulit', 'Poli Jantung'];

        // Ambil semua dokter aktif
        $doctors = Doctor::where('is_active', true)->get();

        foreach ($doctors as $doctor) {
            // Tentukan berapa hari dokter ini akan praktik (antara 1 sampai 5 hari)
            $totalDays = rand(1, 5);

            // Pilih hari secara acak
            $randomDays = Arr::random($days, $totalDays);

            foreach ($randomDays as $index => $day) {
                // Buat jam mulai antara jam 07:00 sampai 13:00
                $startHour = rand(7, 13);
                $startTime = sprintf('%02d:00:00', $startHour);
                $endTime   = sprintf('%02d:00:00', $startHour + 2); // praktik 2 jam

                DoctorSchedule::create([
                    'doctor_id'   => $doctor->id,
                    'day_of_week' => $day,
                    'start_time'  => $startTime,
                    'end_time'    => $endTime,
                    'location'    => Arr::random($locations),
                    'is_active'   => true,
                    'order_no'    => $index + 1,
                ]);
            }
        }
    }
}