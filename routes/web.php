<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AuthController;
use App\Models\Aspirasi;
use App\Models\AspirasiStatus;
use App\Models\KategoriAspirasi;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Jika admin, ambil semua data
        if ($user->role === 'admin') {
            $userPelaporanIds = Aspirasi::query()->pluck('id_pelaporan');
            $latestAspirasi = Aspirasi::query()->latest('created_at')->first();
            $totalAspirasi = Aspirasi::query()->count();
        } else {
            $userPelaporanIds = Aspirasi::query()
                ->where('nis', $user->nis)
                ->pluck('id_pelaporan');

            $latestAspirasi = Aspirasi::query()
                ->where('nis', $user->nis)
                ->latest('created_at')
                ->first();
            $totalAspirasi = Aspirasi::query()->where('nis', $user->nis)->count();
        }

        $statusQuery = AspirasiStatus::query()->whereIn('id_pelaporan', $userPelaporanIds);

        $kategoriAspirasiAll = KategoriAspirasi::all();
        $aspirasiPerKategori = [];
        
        foreach ($kategoriAspirasiAll as $kategori) {
            $queryCount = Aspirasi::query()->where('id_kategori', $kategori->id);
            if ($user->role !== 'admin') {
                $queryCount->where('nis', $user->nis);
            }
            $count = $queryCount->count();
            if ($count > 0 || $user->role === 'admin') { // show even if 0 for admin, or maybe just show all
                $aspirasiPerKategori[] = [
                    'nama_kategori' => $kategori->nama_kategori,
                    'count' => $count
                ];
            }
        }

        return view('dashboard', [
            'totalAspirasi' => $totalAspirasi,
            'kategoriTersedia' => KategoriAspirasi::query()->count(),
            'jumlahMenunggu' => (clone $statusQuery)->where('status', 'menunggu')->count(),
            'jumlahProses' => (clone $statusQuery)->where('status', 'proses')->count(),
            'jumlahSelesai' => (clone $statusQuery)->where('status', 'selesai')->count(),
            'laporanTerbaru' => $latestAspirasi,
            'aspirasiPerKategori' => $aspirasiPerKategori,
        ]);
    })->name('dashboard');

    Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::get('/aspirasi/create', [AspirasiController::class, 'create'])->name('aspirasi.create');
    Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
    Route::get('/aspirasi/{idPelaporan}', [AspirasiController::class, 'show'])->name('aspirasi.show');
    Route::get('/aspirasi/{idPelaporan}/edit', [AspirasiController::class, 'edit'])->name('aspirasi.edit');
    Route::put('/aspirasi/{idPelaporan}', [AspirasiController::class, 'update'])->name('aspirasi.update');
    Route::patch('/aspirasi/{idPelaporan}/status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.status.update');
    Route::post('/aspirasi/{idPelaporan}/feedback', [AspirasiController::class, 'userFeedback'])->name('aspirasi.feedback.user');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
