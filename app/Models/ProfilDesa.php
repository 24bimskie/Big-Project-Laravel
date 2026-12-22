<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilDesa extends Model
{
    use HasFactory;

    protected $table = 'profil_desas';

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
        return [
            'is_utama' => 'boolean',
        ];
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        // Gunakan gambar pengganti jika foto profil belum tersedia.
        return 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80';
    }
}
