<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Slider::create([
            'path' => '/files/sliders/slide1.jpg',
            'title' => 'We Provide Solutions 1',
            'subtitle' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
            'url_link' => 'https://pluit-hospital.com',
            'order_no' => 1,
            'is_active' => 1,
            'created_by' => 1
        ]);

        Slider::create([
            'path' => '/files/sliders/slide2.jpg',
            'title' => 'We Provide Solutions 2',
            'subtitle' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
            'url_link' => '',
            'order_no' => 2,
            'is_active' => 1,
            'created_by' => 1
        ]);

        Slider::create([
            'path' => '/files/sliders/slide3.jpg',
            'title' => 'We Provide Solutions 3',
            'subtitle' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
            'url_link' => 'https://pluit-hospital.com',
            'order_no' => 3,
            'is_active' => 1,
            'created_by' => 1
        ]);
    }
}
