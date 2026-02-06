<?php

namespace Database\Seeders;

use App\Models\SettingMetaSeo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingMetaSeoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SettingMetaSeo::create([
            'meta_description' => 'Pluit Hospital',
            'canonical_url' => 'https://pluit-hospital.com/',
            'open_graph_title' => 'Pluit Hospital',
            'open_graph_description' => 'Pluit Hospital',
            'open_graph_image' => 'Pluit Hospital',
            'open_graph_url' => 'Pluit Hospital',
            'open_graph_type' => 'Pluit Hospital',
            'last_updated_by' => 1
        ]);
    }
}
