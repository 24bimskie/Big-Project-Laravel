<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDana extends Model
{
    use HasFactory;

    protected $table = 'transaksi_danas';

    protected $fillable = [
        'tanggal_transaksi',
        'jenis_transaksi',
        'keterangan',
        'jumlah_dana',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'jumlah_dana' => 'decimal:2',
    ];
}
