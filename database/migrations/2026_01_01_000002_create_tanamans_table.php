<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanamans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tanaman', 150);
            $table->string('nama_ilmiah', 150);
            $table->string('kategori', 50)->default('Rimpang');
            $table->text('deskripsi');
            $table->text('manfaat');
            $table->text('cara_penggunaan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanamans');
    }
};
