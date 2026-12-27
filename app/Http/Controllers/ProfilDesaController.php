<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProfilDesaController extends Controller
{
    // Menampilkan daftar profil, hasil pencarian, dan data yang sedang diedit.
    public function index(Request $request): View
    {
        $query = ProfilDesa::orderByDesc('is_utama')->orderByDesc('id');

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($where) use ($search) {
                $where->where('nama_desa', 'like', "%{$search}%")
                    ->orWhere('deskripsi_desa', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $profils = $query->paginate(5)->withQueryString();
        $editing = $request->filled('edit')
            ? ProfilDesa::find($request->integer('edit'))
            : null;

        return view('admin.profil.index', compact('profils', 'editing'));
    }

    // Form tambah menggunakan halaman yang sama dengan daftar profil.
    public function create(): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index').'#formProfil');
    }

    // Memvalidasi dan menyimpan profil baru beserta foto jika diunggah.
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $uploadedFoto = null;

        try {
            if ($request->hasFile('foto')) {
                $uploadedFoto = $request->file('foto')->store('profil-desa', 'public');
                $validated['foto'] = $uploadedFoto;
            }

            DB::transaction(function () use (&$validated) {
                // Mengunci seluruh baris profil mencegah pergantian profil utama ganda.
                $profiles = ProfilDesa::query()->lockForUpdate()->get();
                $hasPrimary = $profiles->contains(fn (ProfilDesa $profil) => $profil->is_utama);

                if ($validated['is_utama'] || ! $hasPrimary) {
                    ProfilDesa::query()->update(['is_utama' => false]);
                    $validated['is_utama'] = true;
                }

                ProfilDesa::create($validated);
            });
        } catch (Throwable $exception) {
            if ($uploadedFoto) {
                Storage::disk('public')->delete($uploadedFoto);
            }
            throw $exception;
        }

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil ditambahkan.');
    }

    // Mengarahkan detail profil ke form edit pada halaman daftar.
    public function show(ProfilDesa $profil): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index', ['edit' => $profil->id]).'#formProfil');
    }

    // Memilih profil untuk dimuat ke form edit pada halaman daftar.
    public function edit(ProfilDesa $profil): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index', ['edit' => $profil->id]).'#formProfil');
    }

    // Memperbarui data profil dan mengganti foto jika ada unggahan baru.
    public function update(Request $request, ProfilDesa $profil): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $uploadedFoto = null;
        $oldFoto = $profil->foto;

        // Profil utama harus tetap tersedia; jadikan profil lain sebagai utama terlebih dahulu.
        if ($profil->is_utama && ! $validated['is_utama']) {
            return back()
                ->withInput()
                ->withErrors(['is_utama' => 'Profil utama tidak boleh dinonaktifkan. Jadikan profil lain sebagai profil utama terlebih dahulu.']);
        }

        try {
            if ($request->hasFile('foto')) {
                $uploadedFoto = $request->file('foto')->store('profil-desa', 'public');
                $validated['foto'] = $uploadedFoto;
            }

            DB::transaction(function () use ($validated, $profil) {
                ProfilDesa::query()->lockForUpdate()->get();

                if ($validated['is_utama']) {
                    ProfilDesa::query()->where('id', '!=', $profil->id)->update(['is_utama' => false]);
                }

                $profil->update($validated);
            });

            if ($uploadedFoto && $oldFoto && Storage::disk('public')->exists($oldFoto)) {
                Storage::disk('public')->delete($oldFoto);
            }
        } catch (Throwable $exception) {
            if ($uploadedFoto) {
                Storage::disk('public')->delete($uploadedFoto);
            }
            throw $exception;
        }

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil diperbarui.');
    }

    // Menghapus profil non-utama beserta file fotonya dari penyimpanan.
    public function destroy(ProfilDesa $profil): RedirectResponse
    {
        // Profil utama tidak boleh dihapus agar halaman publik tetap memiliki data utama.
        if ($profil->is_utama) {
            return back()->withErrors([
                'delete' => 'Profil utama tidak boleh dihapus. Jadikan profil lain sebagai profil utama terlebih dahulu.',
            ]);
        }

        $foto = $profil->foto;

        DB::transaction(function () use ($profil) {
            ProfilDesa::query()->lockForUpdate()->get();
            $profil->delete();
        });

        if ($foto && Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil dihapus.');
    }

    // Aturan validasi yang sama dipakai oleh store dan update.
    private function validatedData(Request $request): array
    {
        // Validasi memastikan hanya data profil yang sah yang disimpan ke database.
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:150'],
            'deskripsi_desa' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'jarak_tempuh' => ['required', 'string', 'max:150'],
            'informasi_wisata' => ['nullable', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            // Hanya tautan http/https agar aman dipakai langsung pada atribut href.
            'maps_url' => ['nullable', 'url:http,https', 'max:2048'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'luas_wilayah' => ['nullable', 'string', 'max:100'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'visi_misi' => ['nullable', 'string'],
            'is_utama' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_utama'] = $request->boolean('is_utama');

        return $validated;
    }
}
