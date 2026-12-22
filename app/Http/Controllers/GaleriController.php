<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    // Menampilkan daftar foto dan memuat data terpilih ke form edit.
    public function index(Request $request): View
    {
        // Urutan utama mengikuti pilihan pengelola; ID terbaru menjadi penentu jika urutannya sama.
        $galeris = Galeri::orderBy('urutan')->latest('id')->get();
        $editing = $request->filled('edit')
            ? Galeri::find($request->integer('edit'))
            : null;

        return view('admin.galeri.index', compact('galeris', 'editing'));
    }

    // Menambahkan foto baru setelah memeriksa batas jumlah dan validasi unggahan.
    public function store(Request $request): RedirectResponse
    {
        // Batasi jumlah foto agar galeri tetap sesuai kapasitas yang disepakati.
        if (Galeri::count() >= 8) {
            return back()->withErrors([
                'foto' => 'Galeri hanya dapat berisi maksimal 8 foto.',
            ]);
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:255'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1000'],
        ]);

        // Simpan foto di disk publik agar dapat ditampilkan pada halaman pengunjung.
        $validated['foto'] = $request->file('foto')->store('galeri-desa', 'public');
        $validated['urutan'] = $request->integer('urutan');

        Galeri::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    // Memperbarui keterangan foto dan mengganti file bila ada foto baru.
    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1000'],
        ]);

        if ($request->hasFile('foto')) {
            if ($galeri->foto && Storage::disk('public')->exists($galeri->foto)) {
                // Ganti foto lama hanya jika pengelola mengunggah foto pengganti.
                Storage::disk('public')->delete($galeri->foto);
            }

            $validated['foto'] = $request->file('foto')->store('galeri-desa', 'public');
        }

        $validated['urutan'] = $request->integer('urutan');
        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    // Menghapus data galeri sekaligus file foto yang tersimpan.
    public function destroy(Galeri $galeri): RedirectResponse
    {
        if ($galeri->foto && Storage::disk('public')->exists($galeri->foto)) {
            // Hapus file fisik agar tidak tertinggal setelah data galeri dihapus.
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
