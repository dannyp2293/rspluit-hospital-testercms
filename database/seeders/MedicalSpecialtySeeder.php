<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MedicalSpecialty;

class MedicalSpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialties = [
            ['name_id' => 'Penyakit Dalam', 'name_en' => 'Internal Medicine'],
            ['name_id' => 'Anak', 'name_en' => 'Pediatrics'],
            ['name_id' => 'Bedah Umum', 'name_en' => 'General Surgery'],
            ['name_id' => 'Jantung dan Pembuluh Darah', 'name_en' => 'Cardiology'],
            ['name_id' => 'Mata', 'name_en' => 'Ophthalmology'],
            ['name_id' => 'THT', 'name_en' => 'ENT (Ear, Nose, Throat)'],
            ['name_id' => 'Kulit dan Kelamin', 'name_en' => 'Dermatology and Venereology'],
            ['name_id' => 'Saraf', 'name_en' => 'Neurology'],
            ['name_id' => 'Kebidanan dan Kandungan', 'name_en' => 'Obstetrics and Gynecology'],
            ['name_id' => 'Paru', 'name_en' => 'Pulmonology'],
            ['name_id' => 'Bedah Ortopedi', 'name_en' => 'Orthopedic Surgery'],
            ['name_id' => 'Bedah Saraf', 'name_en' => 'Neurosurgery'],
            ['name_id' => 'Psikiatri', 'name_en' => 'Psychiatry'],
            ['name_id' => 'Radiologi', 'name_en' => 'Radiology'],
            ['name_id' => 'Anestesiologi', 'name_en' => 'Anesthesiology'],
            ['name_id' => 'Gigi dan Mulut', 'name_en' => 'Dentistry'],
            ['name_id' => 'Urologi', 'name_en' => 'Urology'],
            ['name_id' => 'Rehabilitasi Medik', 'name_en' => 'Physical Medicine and Rehabilitation'],
            ['name_id' => 'Onkologi Radiasi', 'name_en' => 'Radiation Oncology'],
            ['name_id' => 'Gizi Klinik', 'name_en' => 'Clinical Nutrition'],
        ];

        foreach ($specialties as $data) {
            try {
                MedicalSpecialty::create($data);
            } catch (\Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
        }
    }
}
