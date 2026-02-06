<?php

namespace Database\Seeders;

use App\Models\McuSuggestionTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class McuSuggestionTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        McuSuggestionTemplate::create([
            'name' => 'Hipertensi',
            'description' => 'Mengurangi makanan yang tinggi garam <br/>Kontrol tekanan darah rutin ke Fasilitas Kesehatan<br/>
                Bila cenderung naik sebaiknya konsultasi deokter spesialis penyakit dalam'
        ]);

        McuSuggestionTemplate::create([
            'name' => 'Obesitas',
            'description' => 'Olahraga secara teratur <br/> Makan banyak sayur dan buah (sumber serat) <br/> Batasi asupan makanan berlemak,
                gurih, asin dan sumber karbohidrat'
        ]);

        McuSuggestionTemplate::create([
            'name' => 'Hiperkolestrolemia',
            'description' => 'Batasi asupan makanan lemak jenuh seperti daging berlemak, keju, mentega, susu full cream, jeroan dll <br/>
                Bila perlu konsultasi lebih lanjut ke dokter spesialis penyakit dalam'
        ]);

        McuSuggestionTemplate::create([
            'name' => 'Hiperuricemia',
            'description' => 'Batasi makanan tinggi purin seperti kacang kacangan, jeroan,
                makanan yang diawetkan seperti sarden, jamur, melinjo, buncis, bayam, tape dll <br/>
                Cukup minum air putih kurang lebih 2-3 Liter / hari <br/>
                Bila perlu konsultasi lebih lanjut ke dokter spesialis penyakit dalam'
        ]);

        McuSuggestionTemplate::create([
            'name' => 'Prediabetes - Diabetes',
            'description' => 'Kontrol gula darah rutin di fasilitas <br/> Batasi makanan dan minuman yang tinggi gula / sumber karbohidrat <br/>
                Olahraga secara teratur <br/> Konsultasi lebih lanjut ke dokter spesialis penyakit dalam'
        ]);
    }
}
