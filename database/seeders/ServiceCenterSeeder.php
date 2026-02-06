<?php

namespace Database\Seeders;

use App\Models\ServiceCenter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServiceCenter::create([
            'name' => 'Heart Vascular',
            'img_path' => '/files/service-centers/heart-vascular.png',
            'notes' => 'Heart Vascular',
            'url_link' => 'https://pluit-hospital.com',
            'slug' => Str::slug('Heart Vascular', '-'),
            'order_no' => 1,
            'created_by' => 1
        ]);

        ServiceCenter::create([
            'name' => 'Brain Spine Pain',
            'img_path' => '/files/service-centers/brain-spine-pain.png',
            'notes' => 'Brain Spine Pain',
            'url_link' => 'https://pluit-hospital.com',
            'slug' => Str::slug('Brain Spine Pain', '-'),
            'order_no' => 1,
            'created_by' => 1
        ]);

        ServiceCenter::create([
            'name' => 'Orthopedic',
            'img_path' => '/files/service-centers/orthopedic.png',
            'notes' => 'Orthopedic',
            'url_link' => 'https://pluit-hospital.com',
            'slug' => Str::slug('Orthopedic', '-'),
            'order_no' => 1,
            'created_by' => 1
        ]);

        ServiceCenter::create([
            'name' => 'Advanced Liver Center',
            'img_path' => '/files/service-centers/liver-center.png',
            'notes' => 'Advanced Liver Center',
            'url_link' => 'https://pluit-hospital.com',
            'slug' => Str::slug('Advanced Liver Center', '-'),
            'order_no' => 1,
            'created_by' => 1
        ]);
    }
}
