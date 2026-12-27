<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan informasi lokasi, statistik, visi-misi, dan status profil utama.
        Schema::table('profil_desas', function (Blueprint $table) {
            $table->string('jam_operasional', 150)->nullable()->after('informasi_wisata');
            $table->string('maps_url', 2048)->nullable()->after('alamat');
            $table->string('nomor_telepon', 30)->nullable()->after('maps_url');
            $table->string('email', 150)->nullable()->after('nomor_telepon');
            $table->string('luas_wilayah', 100)->nullable()->after('email');
            $table->unsignedInteger('jumlah_penduduk')->nullable()->after('luas_wilayah');
            $table->text('visi_misi')->nullable()->after('jumlah_penduduk');
            $table->boolean('is_utama')->default(false)->after('visi_misi');
        });
    }

    public function down(): void
    {
        Schema::table('profil_desas', function (Blueprint $table) {
            $table->dropColumn([
                'jam_operasional',
                'maps_url',
                'nomor_telepon',
                'email',
                'luas_wilayah',
                'jumlah_penduduk',
                'visi_misi',
                'is_utama',
            ]);
        });
    }
};
