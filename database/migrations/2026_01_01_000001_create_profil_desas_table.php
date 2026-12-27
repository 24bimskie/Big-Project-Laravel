<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat struktur awal data profil desa dan foto utamanya.
        Schema::create('profil_desas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa', 150);
            $table->text('deskripsi_desa');
            $table->string('alamat', 255);
            $table->string('jarak_tempuh', 150);
            $table->text('informasi_wisata')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_desas');
    }
};
