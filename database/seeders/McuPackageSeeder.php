<?php

namespace Database\Seeders;

use App\Models\McuPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class McuPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = 1; // Ganti sesuai user default kamu (superadmin / seed user)

        $packages = [
            [
                'name' => 'Paket A (Basic)',
                'description' => 'Tes fisik dasar, tensi, berat badan, tinggi badan, mata dan telinga',
                'price' => 150000,
                'user_id' => $userId,
            ],
            [
                'name' => 'Paket B (Standar)',
                'description' => 'Paket A + Darah lengkap, urin lengkap, dan rontgen dada',
                'price' => 300000,
                'user_id' => $userId,
            ],
            [
                'name' => 'Paket C (Lengkap)',
                'description' => 'Paket B + EKG, Fungsi hati, Kolesterol, Konsultasi dokter spesialis',
                'price' => 550000,
                'user_id' => $userId,
            ],
            [
                'name' => 'Paket Karyawan',
                'description' => 'Paket khusus untuk kebutuhan Medical Check-Up Karyawan Perusahaan',
                'price' => 250000,
                'user_id' => $userId,
            ],
        ];

        foreach ($packages as $pkg) {
            McuPackage::create($pkg);
        }
    }
}
