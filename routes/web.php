<?php
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. LANDING PAGE
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// 2. DASHBOARD (Hanya untuk yang sudah login)
Route::get('/dashboard', function () {
    // Data dummy untuk grafik
    $chartData = [
        'sembako' => 1250,
        'simpanpinjam' => 850,
        'klinik' => 420,
        'apotek' => 380,
        'gudang' => 210,
        'logistik' => 150,
        'administrasi' => 45,
    ];
    
    $totalData = array_sum($chartData);

    return view('dashboard', compact('chartData', 'totalData'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. RUTE YANG BUTUH LOGIN
Route::middleware('auth')->group(function () {
        // Rute Kasir Sembako
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
    
    // Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // CRUD 7 UNIT USAHA
    Route::middleware('unit:sembako|simpanpinjam|klinik|apotek|gudang|logistik|administrasi')
        ->prefix('u/{unit}/{t}')
        ->name('crud.')
        ->group(function () {
            Route::get('/', [CrudController::class, 'index'])->name('index');
            Route::get('/create', [CrudController::class, 'create'])->name('create');
            Route::post('/', [CrudController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [CrudController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CrudController::class, 'update'])->name('update');
            Route::delete('/{id}', [CrudController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/bayar', [CrudController::class, 'bayarAngsuran'])->name('bayar');
        });

    // Admin Kelola User
    Route::middleware('role:admin')
        ->resource('users', UserController::class)
        ->only(['index','store','update','destroy']);
});

// 4. RUTE AUTH BREEZE (JANGAN DIHAPUS)
require __DIR__.'/auth.php';

// Rute Katalog Publik (Bisa diakses tanpa login)
Route::get('/katalog', [App\Http\Controllers\KasirController::class, 'katalog'])->name('katalog');
Route::post('/katalog/checkout', [App\Http\Controllers\KasirController::class, 'checkoutPublik'])->name('katalog.checkout');