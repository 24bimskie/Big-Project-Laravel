<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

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
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:150'],
            'deskripsi_desa' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'jarak_tempuh' => ['required', 'string', 'max:150'],
            'informasi_wisata' => ['nullable', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'maps_url' => ['nullable', 'url', 'max:2048'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'luas_wilayah' => ['nullable', 'string', 'max:100'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'visi_misi' => ['nullable', 'string'],
            'is_utama' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $validated['is_utama'] = $request->boolean('is_utama');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('profil-desa', 'public');
        }

        $hasPrimary = ProfilDesa::where('is_utama', true)->exists();

        // Profil pertama otomatis menjadi utama agar halaman publik selalu memiliki profil pilihan.
        if ($validated['is_utama'] || ! $hasPrimary) {
            ProfilDesa::query()->update(['is_utama' => false]);
            $validated['is_utama'] = true;
        }

        ProfilDesa::create($validated);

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
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:150'],
            'deskripsi_desa' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'jarak_tempuh' => ['required', 'string', 'max:150'],
            'informasi_wisata' => ['nullable', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'maps_url' => ['nullable', 'url', 'max:2048'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'luas_wilayah' => ['nullable', 'string', 'max:100'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'visi_misi' => ['nullable', 'string'],
            'is_utama' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $validated['is_utama'] = $request->boolean('is_utama');

        // Profil utama harus tetap tersedia; jadikan profil lain sebagai utama terlebih dahulu.
        if ($profil->is_utama && ! $validated['is_utama']) {
            return back()
                ->withInput()
                ->withErrors(['is_utama' => 'Profil utama tidak boleh dinonaktifkan. Jadikan profil lain sebagai profil utama terlebih dahulu.']);
        }

        if ($request->hasFile('foto')) {
            if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
                // Hapus foto lama agar tidak meninggalkan file yang sudah tidak dipakai.
                Storage::disk('public')->delete($profil->foto);
            }
            $validated['foto'] = $request->file('foto')->store('profil-desa', 'public');
        }

        if ($validated['is_utama']) {
            ProfilDesa::query()->where('id', '!=', $profil->id)->update(['is_utama' => false]);
        }

        $profil->update($validated);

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

        if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
            // Bersihkan file foto sebelum menghapus data profil.
            Storage::disk('public')->delete($profil->foto);
        }

        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil dihapus.');
    }
}
