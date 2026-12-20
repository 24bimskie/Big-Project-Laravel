<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TanamanController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $tanamans = Tanaman::withCount('reseps')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_tanaman', 'like', '%' . $search . '%')
                        ->orWhere('nama_ilmiah', 'like', '%' . $search . '%')
                        ->orWhere('kategori', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->get();

        return view('admin.tanaman.index', compact('tanamans', 'search'));
    }

    public function create(): View
    {
        return view('admin.tanaman.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:150'],
            'nama_ilmiah' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'manfaat' => ['required', 'string'],
            'cara_penggunaan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('tanaman', 'public');
        }

        Tanaman::create($validated);

        return redirect()
            ->route('admin.tanaman.index')
            ->with('success', 'Data tanaman herbal berhasil ditambahkan.');
    }

    public function show(Tanaman $tanaman): View
    {
        $tanaman->load('reseps');

        return view('admin.tanaman.show', compact('tanaman'));
    }

    public function edit(Tanaman $tanaman): View
    {
        return view('admin.tanaman.edit', compact('tanaman'));
    }

    public function update(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:150'],
            'nama_ilmiah' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'manfaat' => ['required', 'string'],
            'cara_penggunaan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($tanaman->foto && Storage::disk('public')->exists($tanaman->foto)) {
                Storage::disk('public')->delete($tanaman->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('tanaman', 'public');
        }

        $tanaman->update($validated);

        return redirect()
            ->route('admin.tanaman.index')
            ->with('success', 'Data tanaman herbal berhasil diperbarui.');
    }

    public function destroy(Tanaman $tanaman): RedirectResponse
    {
        if ($tanaman->foto && Storage::disk('public')->exists($tanaman->foto)) {
            Storage::disk('public')->delete($tanaman->foto);
        }

        $tanaman->delete();

        return redirect()
            ->route('admin.tanaman.index')
            ->with('success', 'Data tanaman herbal berhasil dihapus tanpa merusak resep terkait.');
    }
}