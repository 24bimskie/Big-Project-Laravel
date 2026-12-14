<?php

namespace App\Http\Controllers;

use App\Models\ProfilDesa;
use App\Models\Resep;
use App\Models\Tanaman;
use App\Models\TransaksiDana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiDanaController extends Controller
{
    public function dashboard(): View
    {
        $jumlahProfil = ProfilDesa::count();
        $jumlahTanaman = Tanaman::count();
        $jumlahResep = Resep::count();

        $totalPemasukan = (float) TransaksiDana::where('jenis_transaksi', 'pemasukan')->sum('jumlah_dana');
        $totalPengeluaran = (float) TransaksiDana::where('jenis_transaksi', 'pengeluaran')->sum('jumlah_dana');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $transaksiTerbaru = TransaksiDana::orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $chartData = $this->buildMonthlyChartData();

        return view('admin.dashboard', compact(
            'jumlahProfil',
            'jumlahTanaman',
            'jumlahResep',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksiTerbaru',
            'chartData'
        ));
    }

    public function index(Request $request): View
    {
        $query = TransaksiDana::orderByDesc('tanggal_transaksi')->orderByDesc('id');

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_transaksi', (int) $request->input('bulan'));
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_transaksi', (int) $request->input('tahun'));
        }

        $transaksis = $query->get();

        $totalPemasukan = (float) TransaksiDana::where('jenis_transaksi', 'pemasukan')->sum('jumlah_dana');
        $totalPengeluaran = (float) TransaksiDana::where('jenis_transaksi', 'pengeluaran')->sum('jumlah_dana');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;
        $chartData = $this->buildMonthlyChartData();

        return view('admin.dana.index', compact(
            'transaksis',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'chartData'
        ));
    }

    public function create(): View
    {
        return view('admin.dana.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'jenis_transaksi' => ['required', 'in:pemasukan,pengeluaran'],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah_dana' => ['required', 'numeric', 'min:1'],
        ]);

        TransaksiDana::create($validated);

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil dicatat.');
    }

    public function show(TransaksiDana $dana): View
    {
        $totalPemasukan = (float) TransaksiDana::where('jenis_transaksi', 'pemasukan')->sum('jumlah_dana');
        $totalPengeluaran = (float) TransaksiDana::where('jenis_transaksi', 'pengeluaran')->sum('jumlah_dana');

        return view('admin.dana.index', [
            'transaksis' => collect([$dana]),
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoAkhir' => $totalPemasukan - $totalPengeluaran,
            'chartData' => $this->buildMonthlyChartData(),
        ]);
    }

    public function edit(TransaksiDana $dana): View
    {
        return view('admin.dana.edit', compact('dana'));
    }

    public function update(Request $request, TransaksiDana $dana): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'jenis_transaksi' => ['required', 'in:pemasukan,pengeluaran'],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah_dana' => ['required', 'numeric', 'min:1'],
        ]);

        $dana->update($validated);

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil diperbarui.');
    }

    public function destroy(TransaksiDana $dana): RedirectResponse
    {
        $dana->delete();

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil dihapus.');
    }

    private function buildMonthlyChartData(): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pemasukan = array_fill(0, 12, 0.0);
        $pengeluaran = array_fill(0, 12, 0.0);

        $rows = TransaksiDana::all();
        foreach ($rows as $row) {
            $monthIndex = (int) $row->tanggal_transaksi->format('n') - 1;
            if ($monthIndex >= 0 && $monthIndex < 12) {
                $inMillions = round(((float) $row->jumlah_dana) / 1000000, 2);
                if ($row->jenis_transaksi === 'pemasukan') {
                    $pemasukan[$monthIndex] += $inMillions;
                } else {
                    $pengeluaran[$monthIndex] += $inMillions;
                }
            }
        }

        return [
            'labels' => $labels,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ];
    }
}
