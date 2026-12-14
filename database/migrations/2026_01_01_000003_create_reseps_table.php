<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tanaman_id')
                ->nullable()
                ->constrained('tanamans')
                ->nullOnDelete();
            $table->string('nama_resep', 150);
            $table->text('deskripsi')->nullable();
            $table->text('bahan');
            $table->text('cara_pembuatan');
            $table->text('manfaat_keamanan');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
