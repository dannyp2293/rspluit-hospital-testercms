<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WilayahIndonesiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('villages')->truncate();
        DB::table('districts')->truncate();
        DB::table('cities')->truncate();
        DB::table('provinces')->truncate();

        $provinces = collect(json_decode(File::get(database_path('data/provinces.json')), true));
        $cities    = collect(json_decode(File::get(database_path('data/cities.json')), true));
        $districts = collect(json_decode(File::get(database_path('data/districts.json')), true));
        $villages  = collect(json_decode(File::get(database_path('data/villages.json')), true));

        $provinces->chunk(500)->each(fn($chunk) => DB::table('provinces')->insert($chunk->toArray()));
        $cities->chunk(1000)->each(fn($chunk) => DB::table('cities')->insert($chunk->toArray()));
        $districts->chunk(1000)->each(fn($chunk) => DB::table('districts')->insert($chunk->toArray()));
        $villages->chunk(1000)->each(fn($chunk) => DB::table('villages')->insert($chunk->toArray()));
    }
}
