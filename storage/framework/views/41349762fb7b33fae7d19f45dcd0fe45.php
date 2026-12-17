<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilDesaController extends Controller
{
    /**
     * Satu halaman berisi form (tambah/ubah) dan tabel data.
     * Mode ubah aktif saat ada parameter ?edit=ID.
     */
    public function index(Request $request): View
    {
        $query = ProfilDesa::orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($w) use ($q) {
                $w->where('nama_desa', 'like', "%{$q}%")
                    ->orWhere('deskripsi_desa', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%")
                    ->orWhere('jarak_tempuh', 'like', "%{$q}%");
            });
        }

        $profils = $query->paginate(5)->withQueryString();

        $editing = $request->filled('edit')
            ? ProfilDesa::find($request->integer('edit'))
            : null;

        return view('admin.profil.index', compact('profils', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index') . '#formProfil');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:150'],
            'deskripsi_desa' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'jarak_tempuh' => ['required', 'string', 'max:150'],
            'informasi_wisata' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('profil-desa', 'public');
        }

        ProfilDesa::create($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil ditambahkan.');
    }

    public function show(ProfilDesa $profil): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index', ['edit' => $profil->id]) . '#formProfil');
    }

    public function edit(ProfilDesa $profil): RedirectResponse
    {
        return redirect()->to(route('admin.profil.index', ['edit' => $profil->id]) . '#formProfil');
    }

    public function update(Request $request, ProfilDesa $profil): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:150'],
            'deskripsi_desa' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'jarak_tempuh' => ['required', 'string', 'max:150'],
            'informasi_wisata' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
                Storage::disk('public')->delete($profil->foto);
            }
            $validated['foto'] = $request->file('foto')->store('profil-desa', 'public');
        }

        $profil->update($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil diperbarui.');
    }

    public function destroy(ProfilDesa $profil): RedirectResponse
    {
        if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
            Storage::disk('public')->delete($profil->foto);
        }

        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Data profil desa wisata berhasil dihapus.');
    }
} ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\layouts\beranda.blade.php ENDPATH**/ ?>