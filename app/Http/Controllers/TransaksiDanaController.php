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
    /**
     * Dashboard utama admin.
     */
    public function dashboard(): View
    {
        $jumlahProfil = ProfilDesa::count();
        $jumlahTanaman = Tanaman::count();
        $jumlahResep = Resep::count();

        $totalPemasukan = (float) TransaksiDana::where(
            'jenis_transaksi',
            'pemasukan'
        )->sum('jumlah_dana');

        $totalPengeluaran = (float) TransaksiDana::where(
            'jenis_transaksi',
            'pengeluaran'
        )->sum('jumlah_dana');

        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $transaksiTerbaru = TransaksiDana::orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $chartYear = (int) now()->format('Y');
        $chartData = $this->buildMonthlyChartData($chartYear);

        return view('admin.dashboard', compact(
            'jumlahProfil',
            'jumlahTanaman',
            'jumlahResep',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksiTerbaru',
            'chartData',
            'chartYear'
        ));
    }

    /**
     * Menampilkan daftar transaksi dan statistik.
     */
    public function index(Request $request): View
    {
        $query = TransaksiDana::query();

        if ($request->filled('bulan')) {
            $bulan = (int) $request->input('bulan');

            if ($bulan >= 1 && $bulan <= 12) {
                $query->whereMonth('tanggal_transaksi', $bulan);
            }
        }

        if ($request->filled('tahun')) {
            $tahun = (int) $request->input('tahun');

            if ($tahun >= 2000 && $tahun <= 2100) {
                $query->whereYear('tanggal_transaksi', $tahun);
            }
        }

        $transaksis = (clone $query)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        // Statistik mengikuti filter yang dipilih.
        $totalPemasukan = (float) (clone $query)
            ->where('jenis_transaksi', 'pemasukan')
            ->sum('jumlah_dana');

        $totalPengeluaran = (float) (clone $query)
            ->where('jenis_transaksi', 'pengeluaran')
            ->sum('jumlah_dana');

        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Grafik mengikuti tahun yang dipilih.
        $chartYear = $request->filled('tahun')
            ? (int) $request->input('tahun')
            : (int) now()->format('Y');

        $chartData = $this->buildMonthlyChartData($chartYear);

        // Daftar tahun yang tersedia.
        $availableYears = TransaksiDana::selectRaw(
            'YEAR(tanggal_transaksi) as tahun'
        )
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('admin.dana.index', compact(
            'transaksis',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'chartData',
            'chartYear',
            'availableYears'
        ));
    }

    /**
     * Form tambah transaksi.
     */
    public function create(): View
    {
        return view('admin.dana.create');
    }

    /**
     * Menyimpan transaksi baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'jenis_transaksi' => [
                'required',
                'in:pemasukan,pengeluaran'
            ],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah_dana' => ['required', 'numeric', 'min:1'],
        ]);

        TransaksiDana::create($validated);

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil dicatat.');
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(TransaksiDana $dana): View
    {
        $totalPemasukan = (float) TransaksiDana::where(
            'jenis_transaksi',
            'pemasukan'
        )->sum('jumlah_dana');

        $totalPengeluaran = (float) TransaksiDana::where(
            'jenis_transaksi',
            'pengeluaran'
        )->sum('jumlah_dana');

        $chartYear = (int) $dana->tanggal_transaksi->format('Y');

        return view('admin.dana.index', [
            'transaksis' => collect([$dana]),
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoAkhir' => $totalPemasukan - $totalPengeluaran,
            'chartData' => $this->buildMonthlyChartData($chartYear),
            'chartYear' => $chartYear,
            'availableYears' => collect([$chartYear]),
        ]);
    }

    /**
     * Form edit transaksi.
     */
    public function edit(TransaksiDana $dana): View
    {
        return view('admin.dana.edit', compact('dana'));
    }

    /**
     * Memperbarui transaksi.
     */
    public function update(
        Request $request,
        TransaksiDana $dana
    ): RedirectResponse {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'jenis_transaksi' => [
                'required',
                'in:pemasukan,pengeluaran'
            ],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah_dana' => ['required', 'numeric', 'min:1'],
        ]);

        $dana->update($validated);

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi.
     */
    public function destroy(TransaksiDana $dana): RedirectResponse
    {
        $dana->delete();

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Transaksi dana desa berhasil dihapus.');
    }

    /**
     * Membuat data grafik pemasukan dan pengeluaran bulanan.
     */
    private function buildMonthlyChartData(int $year): array
    {
        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        $pemasukan = array_fill(0, 12, 0.0);
        $pengeluaran = array_fill(0, 12, 0.0);

        $rows = TransaksiDana::whereYear(
            'tanggal_transaksi',
            $year
        )->get();

        foreach ($rows as $row) {
            $monthIndex = (int) $row->tanggal_transaksi->format('n') - 1;

            $amount = round(
                (float) $row->jumlah_dana / 1000000,
                2
            );

            if ($row->jenis_transaksi === 'pemasukan') {
                $pemasukan[$monthIndex] += $amount;
            } elseif ($row->jenis_transaksi === 'pengeluaran') {
                $pengeluaran[$monthIndex] += $amount;
            }
        }

        return [
            'labels' => $labels,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ];
    }
}
