
<?php

use App\Http\Controllers\ProfilDesaController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\TanamanController;
use App\Http\Controllers\TransaksiDanaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Models\ProfilDesa;
use App\Models\Resep;
use App\Models\Tanaman;
use App\Models\TransaksiDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Pengunjung (Read-Only)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $profil = ProfilDesa::where('is_utama', true)->first() ?? ProfilDesa::latest()->first();
    $profilsUtama = $profil ? collect([$profil]) : collect();
    $totalTanaman = Tanaman::count();
    $totalResep = Resep::count();

    $totalPemasukan = (float) TransaksiDana::where(
        'jenis_transaksi',
        'pemasukan'
    )->sum('jumlah_dana');

    if ($totalPemasukan >= 1000000000) {
        $danaRingkas = 'Rp ' . number_format(
            $totalPemasukan / 1000000000,
            1,
            '.',
            ''
        ) . ' M';
    } elseif ($totalPemasukan >= 1000000) {
        $danaRingkas = 'Rp ' . number_format(
            $totalPemasukan / 1000000,
            1,
            '.',
            ''
        ) . ' Jt';
    } else {
        $danaRingkas = 'Rp ' . number_format(
            $totalPemasukan,
            0,
            ',',
            '.'
        );
    }

    return view('home.index', [
        'activeTab'    => 'home',
        'profil'       => $profil,
        'profils'      => $profilsUtama,
        'tanamans'     => Tanaman::latest()->take(6)->get(),
        'reseps'       => Resep::with('tanaman')->latest()->take(3)->get(),
        'totalTanaman' => $totalTanaman,
        'totalResep' => $totalResep,
        'danaRingkas' => $danaRingkas,
    ]);
})->name('home');

// Halaman profil hanya menampilkan satu profil utama, dengan profil terbaru sebagai fallback.
Route::get('/profil-desa', function () {
    $profilUtama = ProfilDesa::where('is_utama', true)->first()
        ?? ProfilDesa::latest()->first();
    $profils = $profilUtama ? collect([$profilUtama]) : collect();

    return view('home.index', [
        'activeTab' => 'profil',
        'profils' => $profils,
        'tanamans' => Tanaman::latest()->take(6)->get(),
        'reseps' => Resep::with('tanaman')->latest()->take(3)->get(),
        'totalTanaman' => Tanaman::count(),
        'totalResep' => Resep::count(),
    ]);
})->name('pengunjung.profil');

Route::get('/galeri-desa', function () {
    $profilUtama = ProfilDesa::where('is_utama', true)->first()
        ?? ProfilDesa::latest()->first();

    return view('home.index', [
        'activeTab' => 'galeri',
        'profils' => $profilUtama ? collect([$profilUtama]) : collect(),
        'tanamans' => Tanaman::latest()->take(6)->get(),
        'reseps' => Resep::with('tanaman')->latest()->take(3)->get(),
        'totalTanaman' => Tanaman::count(),
        'totalResep' => Resep::count(),
    ]);
})->name('pengunjung.galeri');

Route::get('/tanaman-obat', function (Request $request) {
    $query = Tanaman::with('reseps')->latest();

    if ($request->filled('q')) {
        $search = $request->string('q')->toString();

        $query->where(function ($q) use ($search) {
            $q->where('nama_tanaman', 'like', "%{$search}%")
                ->orWhere('nama_ilmiah', 'like', "%{$search}%")
                ->orWhere('manfaat', 'like', "%{$search}%");
        });
    }

    if ($request->filled('kategori')) {
        $query->where(
            'kategori',
            $request->string('kategori')->toString()
        );
    }

    return view('home.index', [
        'activeTab' => 'tanaman',
        'profils' => ProfilDesa::latest()->get(),
        'tanamans' => $query->get(),
        'reseps' => Resep::with('tanaman')->latest()->get(),
        'totalTanaman' => Tanaman::count(),
        'totalResep' => Resep::count(),
        'filterKategori' => $request->string('kategori')->toString(),
        'searchQuery' => $request->string('q')->toString(),
    ]);
})->name('pengunjung.tanaman');


Route::get('/resep-herbal', function (Request $request) {
    $query = Resep::with('tanaman')->latest();

    if ($request->filled('q')) {
        $search = $request->string('q')->toString();

        $query->where(function ($q) use ($search) {
            $q->where('nama_resep', 'like', "%{$search}%")
                ->orWhereHas('tanaman', function ($tanaman) use ($search) {
                    $tanaman->where(
                        'nama_tanaman',
                        'like',
                        "%{$search}%"
                    );
                });
        });
    }

    return view('home.index', [
        'activeTab' => 'resep',
        'profils' => ProfilDesa::latest()->get(),
        'tanamans' => Tanaman::latest()->get(),
        'reseps' => $query->get(),
        'totalTanaman' => Tanaman::count(),
        'totalResep' => Resep::count(),
        'searchQuery' => $request->string('q')->toString(),
    ]);
})->name('pengunjung.resep');


/*
|--------------------------------------------------------------------------
| Halaman Publik Dana Desa
|--------------------------------------------------------------------------
*/

Route::get('/dana-desa', function (Request $request) {

    // Mengambil transaksi berdasarkan filter
    $query = TransaksiDana::query()
        ->orderByDesc('tanggal_transaksi')
        ->orderByDesc('id');

    if ($request->filled('bulan')) {
        $query->whereMonth(
            'tanggal_transaksi',
            (int) $request->input('bulan')
        );
    }

    if ($request->filled('tahun')) {
        $query->whereYear(
            'tanggal_transaksi',
            (int) $request->input('tahun')
        );
    }

    // Daftar tahun tersedia dari database
    $availableYears = TransaksiDana::query()
        ->selectRaw('YEAR(tanggal_transaksi) as tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $availableYears = $availableYears
        ->push((int) date('Y'))
        ->unique()
        ->sortDesc()
        ->values();

    // Total pemasukan dan pengeluaran sesuai filter
    $totalPemasukan = (float) (clone $query)
        ->where('jenis_transaksi', 'pemasukan')
        ->sum('jumlah_dana');

    $totalPengeluaran = (float) (clone $query)
        ->where('jenis_transaksi', 'pengeluaran')
        ->sum('jumlah_dana');

    $saldoAkhir = $totalPemasukan - $totalPengeluaran;

    // Tahun untuk grafik
    $chartYear = $request->filled('tahun')
        ? (int) $request->input('tahun')
        : (int) date('Y');

    // Data grafik bulanan
    $labels = [
        'Jan', 'Feb', 'Mar', 'Apr',
        'Mei', 'Jun', 'Jul', 'Agu',
        'Sep', 'Okt', 'Nov', 'Des'
    ];

    $masukBulanan = array_fill(0, 12, 0.0);
    $keluarBulanan = array_fill(0, 12, 0.0);

    $transaksiGrafik = TransaksiDana::whereYear(
        'tanggal_transaksi',
        $chartYear
    )->get();

    foreach ($transaksiGrafik as $row) {

        $idx = (int) $row->tanggal_transaksi->format('n') - 1;

        $juta = round(
            ((float) $row->jumlah_dana) / 1000000,
            2
        );

        if ($row->jenis_transaksi === 'pemasukan') {
            $masukBulanan[$idx] += $juta;
        } else {
            $keluarBulanan[$idx] += $juta;
        }
    }

    return view('home.index', [
        'activeTab' => 'dana',

        'profils' => ProfilDesa::latest()->get(),
        'tanamans' => Tanaman::latest()->take(6)->get(),
        'reseps' => Resep::with('tanaman')->latest()->take(3)->get(),

        'totalTanaman' => Tanaman::count(),
        'totalResep' => Resep::count(),

        'transaksis' => $query->get(),

        'totalPemasukan' => $totalPemasukan,
        'totalPengeluaran' => $totalPengeluaran,
        'saldoAkhir' => $saldoAkhir,

        'filterBulan' => $request->input('bulan'),
        'filterTahun' => $request->input('tahun'),

        'availableYears' => $availableYears,
        'chartYear' => $chartYear,

        'chartData' => [
            'labels' => $labels,
            'pemasukan' => $masukBulanan,
            'pengeluaran' => $keluarBulanan,
        ],
    ]);

})->name('pengunjung.dana');


/*
|--------------------------------------------------------------------------
| Halaman Admin & Resource CRUD
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [TransaksiDanaController::class, 'dashboard'])->name('dashboard');

    Route::resource('profil', ProfilDesaController::class);
    Route::resource('galeri', GaleriController::class)->except(['create', 'show', 'edit']);
    Route::resource('tanaman', TanamanController::class);
    Route::resource('resep', ResepController::class);
    Route::resource('dana', TransaksiDanaController::class);

});
