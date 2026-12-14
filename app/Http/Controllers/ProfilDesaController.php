<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilDesaController extends Controller
{
    public function index(): View
    {
        $profils = ProfilDesa::latest()->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create(): View
    {
        return view('admin.profil.create');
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

    public function show(ProfilDesa $profil): View
    {
        return view('admin.profil.index', [
            'profils' => collect([$profil]),
        ]);
    }

    public function edit(ProfilDesa $profil): View
    {
        return view('admin.profil.edit', compact('profil'));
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
}
