<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel dokumentasi foto beserta urutan tampilannya.
        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('keterangan', 255)->nullable();
            $table->string('foto');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
