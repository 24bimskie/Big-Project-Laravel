<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Tanaman extends Model
{
    use HasFactory;

    protected $table = 'tanamans';

    protected $fillable = [
        'nama_tanaman',
        'nama_ilmiah',
        'kategori',
        'deskripsi',
        'manfaat',
        'cara_penggunaan',
        'foto',
    ];

    public function reseps(): HasMany
    {
        return $this->hasMany(Resep::class, 'tanaman_id');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        return 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=800&q=80';
    }
}
