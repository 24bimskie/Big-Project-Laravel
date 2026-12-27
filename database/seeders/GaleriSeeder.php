<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            [
                'judul' => 'Kebun Tanaman Obat',
                'keterangan' => 'Area budidaya berbagai tanaman obat herbal di Desa Wisata Herbal.',
                'urutan' => 0,
                'file' => 'YOij5FCXtG2mDfuCVmiOeTHtHCnEjldV30Xq5kFw.jpg',
            ],
            [
                'judul' => 'Suasana Kebun Herbal Desa',
                'keterangan' => 'Suasana lingkungan kebun herbal yang asri dan alami di Desa Wisata Herbal.',
                'urutan' => 1,
                'file' => '8e4hg1DuJimqOSlt8lZH1BsPElc8Gbx9Q1v6bFbr.jpg',
            ],
            [
                'judul' => 'Koleksi Tanaman Herbal',
                'keterangan' => 'Berbagai jenis tanaman herbal seperti jahe, kunyit, dan temulawak.',
                'urutan' => 2,
                'file' => 'G9xNM65YwXHhY4UQq2evhJccSWyDzCfotsNxOVsD.jpg',
            ],
            [
                'judul' => 'Pembibitan Tanaman Herbal',
                'keterangan' => 'Proses pembibitan tanaman herbal untuk mendukung pelestarian tanaman obat.',
                'urutan' => 3,
                'file' => 'fbpCzmO6KzBHVdF8RvOlvqwJrIkVRuWXY30KDZtk.jpg',
            ],
            [
                'judul' => 'Produk Olahan Herbal',
                'keterangan' => 'Berbagai produk olahan herbal yang memiliki nilai ekonomi dan manfaat kesehatan.',
                'urutan' => 4,
                'file' => 'ifxEHENszFTtMuu8GeIdssbfOQIRtlnHf6K4VEvu.png',
            ],
            [
                'judul' => 'Perawatan Tanaman Herbal',
                'keterangan' => 'Kegiatan penyiraman dan perawatan tanaman herbal untuk menjaga kualitas tanaman obat.',
                'urutan' => 5,
                'file' => '0CxRl7jTSnrQCfrh3qIlZo1Fr8VzZqS3ZA3JdpkB.jpg',
            ],
            [
                'judul' => 'Panen Tanaman Herbal',
                'keterangan' => 'Proses pemanenan tanaman herbal yang siap diolah menjadi berbagai produk bermanfaat.',
                'urutan' => 6,
                'file' => 'xkT3EAuOl0wQnfCI9uyEuYSfhVoYecLzWyifrIGK.jpg',
            ],
            [
                'judul' => 'Kegiatan Masyarakat Desa',
                'keterangan' => 'Partisipasi masyarakat dalam pengembangan dan pelestarian tanaman obat di Desa Wisata Herbal.',
                'urutan' => 7,
                'file' => 'wJLK8VZfmlA5nInwt6zuFIzfaiWRG0pggKNHRId1.jpg',
            ],
        ];

        $disk = Storage::disk('public');

        // Pastikan semua foto demo tersedia sebelum mengubah data database.
        foreach ($photos as $photo) {
            $source = public_path(
                'images/demo-galeri/'.$photo['file']
            );

            if (! is_file($source)) {
                throw new RuntimeException(
                    'Foto demo tidak ditemukan: '.$source
                );
            }
        }

        // Batasi total galeri agar tidak melebihi delapan foto.
        $missing = collect($photos)->filter(
            fn ($photo) => ! Galeri::where(
                'judul',
                $photo['judul']
            )->exists()
        );

        if (Galeri::count() + $missing->count() > 8) {
            $this->command?->warn(
                'Galeri tidak diubah: penambahan data akan melampaui batas 8 foto.'
            );

            return;
        }

        foreach ($photos as $photo) {
            $source = public_path(
                'images/demo-galeri/'.$photo['file']
            );

            $target = 'galeri-desa/'.$photo['file'];

            // Salin foto demo ke storage publik jika file belum tersedia.
            if (! $disk->exists($target)) {
                $contents = file_get_contents($source);

                if ($contents === false ||
                    ! $disk->put($target, $contents)) {
                    throw new RuntimeException(
                        'Gagal menyalin foto: '.$photo['file']
                    );
                }
            }

            // Hindari mengubah atau menduplikasi foto yang sudah ada.
            if (! Galeri::where(
                'judul',
                $photo['judul']
            )->exists()) {
                Galeri::create([
                    'judul' => $photo['judul'],
                    'keterangan' => $photo['keterangan'],
                    'foto' => $target,
                    'urutan' => $photo['urutan'],
                ]);

                $this->command?->info(
                    'Ditambahkan: '.$photo['judul']
                );
            } else {
                $this->command?->line(
                    'Sudah tersedia: '.$photo['judul']
                );
            }
        }

        $this->command?->info(
            'Pemeriksaan data galeri selesai.'
        );
    }
}
