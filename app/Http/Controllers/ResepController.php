<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\Tanaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResepController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $reseps = Resep::with('tanaman')
            ->when($search, function ($query, $search) {
                $query->where('nama_resep', 'like', "%{$search}%")
                    ->orWhereHas('tanaman', function ($tanamanQuery) use ($search) {
                        $tanamanQuery->where('nama_tanaman', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->get();

        return view('admin.resep.index', compact('reseps', 'search'));
    }

    public function create(): View
    {
        $tanamans = Tanaman::orderBy('nama_tanaman')->get();

        return view('admin.resep.create', compact('tanamans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanaman_id' => ['nullable', 'exists:tanamans,id'],
            'nama_resep' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'bahan' => ['required', 'string'],
            'cara_pembuatan' => ['required', 'string'],
            'manfaat_keamanan' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('resep', 'public');
        }

        Resep::create($validated); // menyimpan

        return redirect()
            ->route('admin.resep.index')
            ->with('success', 'Data resep herbal berhasil ditambahkan.');
    }

    public function show(Resep $resep): View
    {
        $resep->load('tanaman');

        return view('admin.resep.show', compact('resep'));
    }

    public function edit(Resep $resep): View
    {
        $tanamans = Tanaman::orderBy('nama_tanaman')->get();

        return view('admin.resep.edit', compact('resep', 'tanamans'));
    }

    public function update(Request $request, Resep $resep): RedirectResponse
    {
        $validated = $request->validate([
            'tanaman_id' => ['nullable', 'exists:tanamans,id'],
            'nama_resep' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'bahan' => ['required', 'string'],
            'cara_pembuatan' => ['required', 'string'],
            'manfaat_keamanan' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($resep->foto && Storage::disk('public')->exists($resep->foto)) {
                Storage::disk('public')->delete($resep->foto);
            }
            $validated['foto'] = $request->file('foto')->store('resep', 'public');
        }

        $resep->update($validated);

        return redirect()
            ->route('admin.resep.index')
            ->with('success', 'Data resep herbal berhasil diperbarui.');
    }

    public function destroy(Resep $resep): RedirectResponse
    {
        if ($resep->foto && Storage::disk('public')->exists($resep->foto)) {
            Storage::disk('public')->delete($resep->foto);
        }

        $resep->delete();

        return redirect()
            ->route('admin.resep.index')
            ->with('success', 'Data resep herbal berhasil dihapus.');
    }
}
