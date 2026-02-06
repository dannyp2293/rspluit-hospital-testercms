<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\MedicalSpecialty;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar dokter (full_name dengan gelar, dan nama spesialisasinya)
        $doctors = [
          [
              'full_name'       => 'dr. Andreas Bambang Wahjudi. Sp.PD',
              'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Benny Santosa. Sp.PD-KEMD',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. Khie Chen. Sp.PD-KPTI',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Indra Kurniawan. Sp.PD',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. med. Albertus Djaja. Sp.PD. FINASIM',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Sayuri Suwandi. Sp.PD',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Tities Anggraeni Indra. Sp.PD-KGH',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Prof. Dr. dr. Marcellus Simadibrata. Sp.PD-KGEH',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Andry Tangkilisan. Sp.A',
            'specialty_name'  => 'Anak',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Noviati Tanoto, Sp.A, MSi, Med',
            'specialty_name'  => 'Anak',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Rahmadi Wibowo. Sp.A',
            'specialty_name'  => 'Anak',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Prof. Dr. dr. Sudigdo Sastroasmoro. Sp.A(K)',
            'specialty_name'  => 'Anak',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Andrie Ronggani. Sp.OG',
            'specialty_name'  => 'Kebidanan dan Kandungan',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Kendrick Liong. Sp.OG',
            'specialty_name'  => 'Kebidanan dan Kandungan',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Miranty Firmansyah. Sp.OG',
            'specialty_name'  => 'Kebidanan dan Kandungan',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Barlian Sutedja. Sp.B',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. Adil Sentosa Pasaribu. Sp.B-KBD',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Budi Irawan. Sp.B-KBD',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Hanni Djunadi. Sp.B',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Stephanus Haryanto Hokardi. Sp.B',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Darren Perdana. Sp.B',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Johana Titus. MS. Sp.GK',
            'specialty_name'  => 'Gizi Klinik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Meilani Kumala. MS. Sp.GK',
            'specialty_name'  => 'Gizi Klinik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Henie Soesanto. MS. Sp.GK',
            'specialty_name'  => 'Gizi Klinik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Lukman L. Halim. MS. Sp.GK',
            'specialty_name'  => 'Gizi Klinik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Christina Simadibrata. Sp.Ak',
            'specialty_name'  => 'Akupunktur',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Endang Ekaningrum Titipangesti. Sp.M',
            'specialty_name'  => 'Mata',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Abdi Kelana Putra. Sp.M',
            'specialty_name'  => 'Mata',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Nurbuanto Tradjutrisno. Sp.M',
            'specialty_name'  => 'Mata',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Alfian. Sp.THT-KL',
            'specialty_name'  => 'THT',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Trimartani. Sp.THT-KL',
            'specialty_name'  => 'THT',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Gunterus Evans. Sp.THT-KL',
            'specialty_name'  => 'THT',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Darmawan Muljono. Sp.N',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Georgius Dewanto. Sp.N. FAAN',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Michael Setiawan. Sp.N',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Octavianus Darmawan. Sp.N',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Budi Riyanto W. Sp.N',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Santoso Judian. Sp.JP',
            'specialty_name'  => 'Jantung dan Pembuluh Darah',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Joko Budiman Jong. Sp.PD-KKV',
            'specialty_name'  => 'Penyakit Dalam',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Eko Prakoso Wibowo. Sp.DV',
            'specialty_name'  => 'Kulit dan Kelamin',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Irvan Satyawan. Sp.DV',
            'specialty_name'  => 'Kulit dan Kelamin',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Jessica Lie. Sp.DVE',
            'specialty_name'  => 'Kulit dan Kelamin',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Lorettha Wijaya. Sp.DV',
            'specialty_name'  => 'Kulit dan Kelamin',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Elisa Tandiono. Sp.KJ',
            'specialty_name'  => 'Psikiatri',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Ferdi Trisnomihardja. Sp.KJ',
            'specialty_name'  => 'Psikiatri',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Slamet Iman Santoso. Sp.KJ',
            'specialty_name'  => 'Psikiatri',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Thomas D.C.Sino. Sp.KJ-KPAR',
            'specialty_name'  => 'Psikiatri',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Bambang Irawan Harsono. Sp.P',
            'specialty_name'  => 'Paru',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Paulus Handojo. Sp.P',
            'specialty_name'  => 'Paru',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. A. Bambang Darwono. Sp.B. Sp.OT',
            'specialty_name'  => 'Bedah Ortopedi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Muljana Hasan. Sp.OT. FICS',
            'specialty_name'  => 'Bedah Ortopedi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Prihardadi Turidho. Sp.OT. FICS',
            'specialty_name'  => 'Bedah Ortopedi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Bernardus Susantija Tjandra. Sp.U',
            'specialty_name'  => 'Urologi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Taufan Tenggara. Sp.U',
            'specialty_name'  => 'Urologi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Henry Wijono Notodihardjo. Sp.BP',
            'specialty_name'  => 'Bedah Plastik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'drg. Ivan Samaoen',
            'specialty_name'  => 'Gigi dan Mulut',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'drg. Anna Lestari Arsadjaja',
            'specialty_name'  => 'Gigi dan Mulut',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. drg. Amilia Jeni Susanto. Sp.Ort',
            'specialty_name'  => 'Gigi dan Mulut',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'drg. Fifi Prihasti. Sp.Perio',
            'specialty_name'  => 'Gigi dan Mulut',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Dr. dr. Cecilia Padang. PhD. FACR',
            'specialty_name'  => 'Nyeri dan Reumatik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Daniel Hadimartana. Sp.KFR',
            'specialty_name'  => 'Rehabilitasi Medik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Widyawati Soehendro, Sp.N',
            'specialty_name'  => 'Saraf',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'Aswini Widjaja, M.psi, Psi',
            'specialty_name'  => 'Psikolog',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Ali Suyono Purwita, Sp.U',
            'specialty_name'  => 'Urologi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Ardi Setiawan, Sp.OT(K) Hip & Knee',
            'specialty_name'  => 'Bedah Ortopedi',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'drg. Raditya Prihamanto, Sp.Perio',
            'specialty_name'  => 'Gigi dan Mulut',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Gunawan Halim, Sp.KJ',
            'specialty_name'  => 'Psikiatri',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Audria Graciela, Sp.GK',
            'specialty_name'  => 'Gizi Klinik',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Sugiharto Purnomo, Sp.B. Subsp.B.D.(K)',
            'specialty_name'  => 'Bedah Umum',       // contoh spesialisasi
          ],
          [
            'full_name'       => 'dr. Jansen Chitrahadinata, Sp. JP',
            'specialty_name'  => 'Jantung dan Pembuluh Darah',       // contoh spesialisasi
          ],
          // Tambahkan entri dokter lain sesuai kebutuhan...
      ];

      // **Langkah 1: Proses semua spesialisasi medis unik**
      // Kumpulkan nama-nama spesialisasi unik dari daftar dokter
      $specialtyNames = collect($doctors)->pluck('specialty_name')->unique();
      $specialtyIds   = [];

      foreach ($specialtyNames as $name) {
          // Gunakan firstOrCreate untuk mendapatkan id, membuat record baru jika belum ada
          $specialty = MedicalSpecialty::firstOrCreate(['name_id' => $name],['name_en' => $name]);
          $specialtyIds[$name] = $specialty->id;
      }

      // **Langkah 2: Loop setiap dokter dan buat record Doctor**
      foreach ($doctors as $index => $data) {
          $fullName = $data['full_name'];

          // Hapus gelar seperti "dr.", "Dr.", "drg.", "Sp." dari full_name untuk mendapatkan legal_name
          $legalName = preg_replace('/\bdr\.?\s*/i', '', $fullName);     // hilangkan "dr." atau "Dr." (case-insensitive)
          $legalName = preg_replace('/\bdrg\.?\s*/i', '', $legalName);   // hilangkan "drg." (dokter gigi) jika ada
          $legalName = preg_replace('/,?\s*Sp\.?.*/i', '', $legalName);  // hilangkan ", Sp.*" dan teks setelahnya (spesialisasi)
          $legalName = trim($legalName);  // rapikan spasi berlebih di awal/akhir

          // Dapatkan ID spesialisasi dari mapping yang sudah dibuat di atas
          $specId = $specialtyIds[$data['specialty_name']] ?? null;

          // Buat entri baru di tabel doctors
          Doctor::create([
              'full_name'           => $fullName,
              'legal_name'          => $legalName,
              'medical_specialty_id'=> $specId,
              'photo_path'          => null,
              'is_active'           => true,
              'order_no'            => $index + 1,  // nomor urut berdasarkan indeks (mulai 1),
              'slug'                => Str::slug($fullName, '-')
          ]);
      }
    }
}
