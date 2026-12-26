<?php

namespace Database\Seeders;

use App\Models\ProfilDesa;
use App\Models\Resep;
use App\Models\Tanaman;
use App\Models\TransaksiDana;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin dibaca dari config/admin_seed.php (nilainya diisi di .env), bukan ditulis di kode.
        $adminEmail = config('admin_seed.email');
        $adminPassword = config('admin_seed.password');

        if ($adminEmail && $adminPassword) {
            // firstOrCreate agar password yang sudah diganti tidak ikut ter-reset.
            User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => config('admin_seed.name') ?: 'Admin',
                    'password' => Hash::make($adminPassword),
                ]
            );
        } else {
            $this->command?->warn('ADMIN_SEED_EMAIL dan ADMIN_SEED_PASSWORD belum diisi di .env, akun admin tidak dibuat.');
        }

        if (ProfilDesa::count() === 0) {
            ProfilDesa::create([
                'nama_desa' => 'Desa Wisata Edukasi Herbal Kaliurang Asri',
                'deskripsi_desa' => 'Desa Wisata Edukasi Herbal Kaliurang Asri merupakan kawasan pelestarian tanaman biofarmaka dan agrowisata berbasis pemberdayaan kelompok tani wanita serta peramu jamu tradisional turun-temurun.',
                'alamat' => 'Jl. Raya Wisata Herbal Km. 12, Dusun Argomulyo',
                'jarak_tempuh' => '24 km (± 45 menit dari pusat kota)',
                'informasi_wisata' => 'Tersedia paket edukasi budidaya tanaman obat keluarga (TOGA), tur kebun pembibitan organik, serta kelas meracik wedang herbal tradisional setiap hari pukul 07.30 – 16.30 WIB.',
                'jam_operasional' => 'Setiap hari, 07.30 – 16.30 WIB',
                'nomor_telepon' => '+62 812-3456-7890',
                'email' => 'sekretariat@desawisataherbal.id',
                'luas_wilayah' => '4,5 Ha',
                'jumlah_penduduk' => 1250,
                'visi_misi' => 'Melestarikan tanaman biofarmaka sekaligus memberdayakan masyarakat melalui pendidikan, wisata, dan pengolahan herbal berkelanjutan.',
                'is_utama' => true,
            ]);
        } elseif (! ProfilDesa::where('is_utama', true)->exists()) {
            // Data lama belum punya profil utama: tandai profil terbaru tanpa mengubah isinya.
            ProfilDesa::latest('id')->first()?->update(['is_utama' => true]);
        }

        if (Tanaman::count() === 0) {
            $temulawak = Tanaman::create([
                'nama_tanaman' => 'Temulawak',
                'nama_ilmiah' => 'Curcuma xanthorrhiza',
                'kategori' => 'Rimpang',
                'deskripsi' => 'Tanaman obat asli Indonesia yang memiliki rimpang besar berwarna kuning jingga dengan aroma khas menyegarkan.',
                'manfaat' => 'Membantu menjaga kesehatan fungsi hati, meningkatkan nafsu makan, dan memelihara daya tahan tubuh.',
                'cara_penggunaan' => 'Cuci bersih 2 ruas rimpang temulawak, iris tipis, rebus dengan 400 ml air selama 15 menit hingga mendidih, saring dan sajikan hangat.',
            ]);

            $jahe = Tanaman::create([
                'nama_tanaman' => 'Jahe Merah',
                'nama_ilmiah' => 'Zingiber officinale var. rubrum',
                'kategori' => 'Rimpang',
                'deskripsi' => 'Varietas jahe dengan kulit rimpang kemerahan dan kandungan minyak atsiri serta gingerol yang tinggi.',
                'manfaat' => 'Menghangatkan tubuh, meredakan pegal linu, dan membantu melegakan tenggorokan.',
                'cara_penggunaan' => 'Memarkan 2 ruas jahe merah yang sudah dicuci, seduh atau rebus bersama serai dan gula aren secukupnya.',
            ]);

            Resep::create([
                'tanaman_id' => $temulawak->id,
                'nama_resep' => 'Wedang Temulawak Jahe Hangat',
                'deskripsi' => 'Minuman herbal tradisional khas pendopo desa wisata untuk menjaga kebugaran tubuh setelah beraktivitas.',
                'bahan' => "- 2 ruas rimpang temulawak segar\n- 1 ruas jahe merah\n- 1 batang serai digeprek\n- 400 ml air bersih\n- Madu murni secukupnya",
                'cara_pembuatan' => "1. Cuci bersih temulawak dan jahe merah, lalu iris tipis.\n2. Rebus air bersama irisan temulawak, jahe, dan serai selama 15 menit dengan api kecil.\n3. Angkat, saring ke dalam gelas, lalu tambahkan madu saat hangat.",
                'manfaat_keamanan' => 'Bermanfaat menjaga kebugaran dan menghangatkan badan. Konsumsi wajar 1–2 gelas per hari; konsultasikan dengan tenaga kesehatan bila memiliki kondisi medis khusus.',
            ]);

            Resep::create([
                'tanaman_id' => $jahe->id,
                'nama_resep' => 'Secang Jahe Merah Rempah Desa',
                'deskripsi' => 'Racikan rempah tradisional berwarna merah alami dengan aroma kayu secang dan hangatnya jahe.',
                'bahan' => "- 2 ruas jahe merah bakar\n- 5 serut kayu secang\n- 2 butir cengkeh\n- 3 cm kayu manis\n- 500 ml air",
                'cara_pembuatan' => "1. Bakar sebentar jahe merah lalu memarkan.\n2. Didihkan air, masukkan jahe, kayu secang, cengkeh, dan kayu manis selama 10 menit.\n3. Saring dan sajikan selagi hangat.",
                'manfaat_keamanan' => 'Membantu melancarkan peredaran darah dan menghangatkan tubuh di cuaca dingin. Hindari konsumsi berlebihan bagi penderita gangguan lambung akut.',
            ]);
        }

        if (TransaksiDana::count() === 0) {
            TransaksiDana::create([
                'tanggal_transaksi' => now()->startOfYear()->addDays(10)->toDateString(),
                'jenis_transaksi' => 'pemasukan',
                'keterangan' => 'Alokasi Dana Desa Pengembangan Kebun Edukasi Herbal',
                'jumlah_dana' => 35000000,
            ]);
            TransaksiDana::create([
                'tanggal_transaksi' => now()->startOfYear()->addMonths(1)->addDays(5)->toDateString(),
                'jenis_transaksi' => 'pengeluaran',
                'keterangan' => 'Pengadaan Bibit Tanaman Obat Unggulan & Pupuk Organik',
                'jumlah_dana' => 8500000,
            ]);
            TransaksiDana::create([
                'tanggal_transaksi' => now()->startOfYear()->addMonths(2)->addDays(12)->toDateString(),
                'jenis_transaksi' => 'pemasukan',
                'keterangan' => 'Retribusi Kunjungan Edukasi & Workshop Jamu Triwulan I',
                'jumlah_dana' => 12500000,
            ]);
            TransaksiDana::create([
                'tanggal_transaksi' => now()->startOfYear()->addMonths(3)->addDays(8)->toDateString(),
                'jenis_transaksi' => 'pengeluaran',
                'keterangan' => 'Renovasi Pendopo Edukasi & Papan Nama Ilmiah Tanaman',
                'jumlah_dana' => 6250000,
            ]);
        }
    }
}