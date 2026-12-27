<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Galeri extends Model
{
    use HasFactory;

    // Menghubungkan model dengan tabel foto galeri desa.
    protected $table = 'galeris';

    // Kolom yang boleh diisi dari form tambah dan ubah galeri.
    protected $fillable = [
        'judul',
        'keterangan',
        'foto',
        'urutan',
    ];

    public function getFotoUrlAttribute(): string
    {
        // Gunakan foto yang tersimpan jika file masih tersedia.
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        return asset('images/default/KebunHerbal.jpeg');
    }
}
