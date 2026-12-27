<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AndongrejoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('profil_desas')
            ->where('nama_desa', 'Desa Wisata Edukasi Herbal Kaliurang Asri')
            ->update([
                'nama_desa' => 'Desa Wisata Andongrejo',
                'deskripsi_desa' => 'Desa Wisata Andongrejo merupakan kawasan pelestarian tanaman biofarmaka dan agrowisata berbasis pemberdayaan kelompok tani wanita serta peramu jamu tradisional turun-temurun.',
                'alamat' => 'Andongrejo, Kec. Tempurejo, Kabupaten Jember, Jawa Timur 68173',
            ]);
    }
}