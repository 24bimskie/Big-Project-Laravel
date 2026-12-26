<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\ProfilDesa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilGaleriFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_one_profile_can_be_primary(): void
    {
        $admin = $this->createAdmin();

        $first = ProfilDesa::create($this->profileData([
            'nama_desa' => 'Profil Pertama',
            'is_utama' => true,
        ]));

        $second = ProfilDesa::create($this->profileData([
            'nama_desa' => 'Profil Kedua',
            'is_utama' => false,
        ]));

        $this->actingAs($admin)
            ->put(route('admin.profil.update', $second), $this->profileData([
                'nama_desa' => 'Profil Kedua',
                'is_utama' => true,
            ]));

        $this->assertTrue(ProfilDesa::findOrFail($second->id)->is_utama);
        $this->assertFalse(ProfilDesa::findOrFail($first->id)->is_utama);
    }

    public function test_primary_profile_cannot_be_unselected(): void
    {
        $admin = $this->createAdmin();
        $primary = ProfilDesa::create($this->profileData([
            'nama_desa' => 'Profil Utama',
            'is_utama' => true,
        ]));

        $response = $this->actingAs($admin)->put(
            route('admin.profil.update', $primary),
            $this->profileData(['nama_desa' => 'Profil Utama', 'is_utama' => false])
        );

        $response->assertSessionHasErrors('is_utama');
        $this->assertTrue(ProfilDesa::findOrFail($primary->id)->is_utama);
    }

    public function test_gallery_rejects_ninth_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        for ($index = 1; $index <= 8; $index++) {
            Galeri::create([
                'judul' => 'Foto '.$index,
                'keterangan' => null,
                'foto' => 'galeri-desa/foto-'.$index.'.jpg',
                'urutan' => $index,
            ]);
        }

        $response = $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'judul' => 'Foto Kesembilan',
            'keterangan' => null,
            'urutan' => 9,
            'foto' => UploadedFile::fake()->image('kesembilan.jpg'),
        ]);

        $response->assertSessionHasErrors('foto');
        $this->assertSame(8, Galeri::count());
    }

    public function test_gallery_order_is_normalized_after_update(): void
    {
        $admin = $this->createAdmin();
        $first = Galeri::create(['judul' => 'A', 'foto' => 'a.jpg', 'urutan' => 0]);
        $second = Galeri::create(['judul' => 'B', 'foto' => 'b.jpg', 'urutan' => 1]);

        $this->actingAs($admin)->put(route('admin.galeri.update', $second), [
            'judul' => 'B',
            'keterangan' => null,
            'urutan' => 0,
        ]);

        $this->assertSame(0, Galeri::findOrFail($second->id)->urutan);
        $this->assertSame(1, Galeri::findOrFail($first->id)->urutan);
    }

    public function test_gallery_store_normalizes_order_when_requested_position_is_too_high(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        Galeri::create(['judul' => 'A', 'foto' => 'a.jpg', 'urutan' => 0]);
        Galeri::create(['judul' => 'B', 'foto' => 'b.jpg', 'urutan' => 1]);

        $response = $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'judul' => 'C',
            'keterangan' => null,
            'urutan' => 255,
            'foto' => UploadedFile::fake()->image('c.jpg'),
        ]);

        $response->assertRedirect();
        $items = Galeri::orderBy('urutan')->get();
        $this->assertSame([0, 1, 2], $items->pluck('urutan')->all());
        $this->assertSame('C', $items->last()->judul);
    }

    public function test_public_gallery_route_is_available(): void
    {
        $this->get(route('pengunjung.galeri'))->assertOk();
    }

    private function profileData(array $overrides = []): array
    {
        return array_merge([
            'nama_desa' => 'Desa Wisata Herbal',
            'deskripsi_desa' => 'Deskripsi desa.',
            'alamat' => 'Alamat desa',
            'jarak_tempuh' => '10 menit',
            'informasi_wisata' => null,
            'jam_operasional' => null,
            'maps_url' => null,
            'nomor_telepon' => null,
            'email' => null,
            'luas_wilayah' => null,
            'jumlah_penduduk' => null,
            'visi_misi' => null,
            'is_utama' => false,
            'foto' => null,
        ], $overrides);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => uniqid('admin', true).'@example.test',
            'password' => Hash::make('password'),
        ]);
    }
}
