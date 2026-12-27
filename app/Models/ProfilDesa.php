<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilDesa extends Model
{
    use HasFactory;

    // Menghubungkan model dengan tabel profil desa wisata.
    protected $table = 'profil_desas';

    // Kolom yang boleh diisi melalui create(), update(), dan form CRUD.
    protected $fillable = [
        'nama_desa',
        'deskripsi_desa',
        'alamat',
        'jarak_tempuh',
        'informasi_wisata',
        'jam_operasional',
        'maps_url',
        'nomor_telepon',
        'email',
        'luas_wilayah',
        'jumlah_penduduk',
        'visi_misi',
        'is_utama',
        'foto',
    ];

    protected function casts(): array
    {
        // Menyajikan status profil utama sebagai nilai boolean.
        return [
            'is_utama' => 'boolean',
        ];
    }

    // Menentukan URL foto profil yang tampil di halaman admin maupun pengunjung.
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        // Gunakan gambar pengganti jika foto profil belum tersedia.
        return asset('images/default/KebunHerbal.jpeg');
    }
}
