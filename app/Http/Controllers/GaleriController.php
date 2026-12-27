<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class GaleriController extends Controller
{
    // Batas kapasitas galeri dan ukuran foto (dalam KB) yang disepakati.
    private const MAKS_FOTO = 8;

    private const MAKS_KB = 1024;

    // Menampilkan daftar foto dan memuat data terpilih ke form edit.
    public function index(Request $request): View
    {
        // Urutan utama mengikuti pilihan pengelola; ID terbaru menjadi penentu jika urutannya sama.
        $galeris = Galeri::orderBy('urutan')->latest('id')->get();
        $editing = $request->filled('edit')
            ? Galeri::find($request->integer('edit'))
            : null;

        return view('admin.galeri.index', [
            'galeris' => $galeris,
            'editing' => $editing,
            'maksFoto' => self::MAKS_FOTO,
            'maksKb' => self::MAKS_KB,
            'penuh' => $galeris->count() >= self::MAKS_FOTO,
        ]);
    }

    // Menambahkan foto baru setelah memeriksa batas jumlah dan validasi unggahan.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:255'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAKS_KB],
        ]);
        $validated['urutan'] = $request->integer('urutan');
        $uploadedFoto = null;

        try {
            DB::transaction(function () use ($request, &$validated, &$uploadedFoto) {
                $existing = Galeri::query()->lockForUpdate()->orderBy('urutan')->orderBy('id')->get();

                if ($existing->count() >= self::MAKS_FOTO) {
                    throw ValidationException::withMessages([
                        'foto' => 'Galeri hanya dapat berisi maksimal '.self::MAKS_FOTO.' foto.',
                    ]);
                }

                $uploadedFoto = $request->file('foto')->store('galeri-desa', 'public');
                $validated['foto'] = $uploadedFoto;

                $this->insertWithUniqueOrder($existing, $validated);
            });
        } catch (Throwable $exception) {
            if (isset($uploadedFoto)) {
                Storage::disk('public')->delete($uploadedFoto);
            }
            throw $exception;
        }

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
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAKS_KB],
        ]);
        $validated['urutan'] = $request->integer('urutan');
        $uploadedFoto = null;
        $oldFoto = $galeri->foto;

        try {
            DB::transaction(function () use ($request, &$validated, $galeri, &$uploadedFoto) {
                $existing = Galeri::query()->lockForUpdate()->orderBy('urutan')->orderBy('id')->get();

                if ($request->hasFile('foto')) {
                    $uploadedFoto = $request->file('foto')->store('galeri-desa', 'public');
                    $validated['foto'] = $uploadedFoto;
                }

                $galeri->update($validated);
                $wanted = $validated['urutan'];
                $others = $existing->where('id', '!=', $galeri->id)->sortBy([
                    ['urutan', 'asc'],
                    ['id', 'asc'],
                ]);
                $others = $others->values();
                $position = min($wanted, $others->count());
                $ordered = $others->slice(0, $position)
                    ->push($galeri)
                    ->concat($others->slice($position));
                $this->assignOrdersInSequence($ordered);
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
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    // Menghapus data galeri sekaligus file foto yang tersimpan.
    public function destroy(Galeri $galeri): RedirectResponse
    {
        $foto = $galeri->foto;

        DB::transaction(function () use ($galeri) {
            Galeri::query()->lockForUpdate()->get();
            $galeri->delete();
            $remaining = Galeri::query()->lockForUpdate()->orderBy('urutan')->orderBy('id')->get();
            $this->normalizeOrders($remaining);
        });

        if ($foto && Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function insertWithUniqueOrder($existing, array &$validated): void
    {
        // Hitung posisi baru berdasarkan urutan yang diminta admin.
        $wanted = $validated['urutan'];
        $this->normalizeOrders($existing);

        $position = min($wanted, $existing->count());
        $items = $existing->values();
        $newItem = Galeri::create(array_merge($validated, ['urutan' => $position]));
        $ordered = $items->slice(0, $position)
            ->push($newItem)
            ->concat($items->slice($position));
        $this->assignOrdersInSequence($ordered);
    }

    private function normalizeOrders($items): void
    {
        // Rapikan urutan setelah foto ditambah, diubah, atau dihapus.
        $items = $items->sortBy([
            ['urutan', 'asc'],
            ['id', 'asc'],
        ]);

        $this->assignOrdersInSequence($items);
    }

    private function assignOrdersInSequence($items): void
    {
        $used = 0;
        foreach ($items as $item) {
            if ($item->urutan !== $used) {
                $item->update(['urutan' => $used]);
            }
            $used++;
        }
    }
}
