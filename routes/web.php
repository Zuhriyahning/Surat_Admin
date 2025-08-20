<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SuratController as AdminSuratController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\RiwayatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Awal
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }
    return view('welcome');
});

// Autentikasi (Login/Register)
Auth::routes();

// Setelah login biasa
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Grup route untuk Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Surat ---
    Route::resource('surats', AdminSuratController::class);

    // ✅ Route tambahan untuk update status surat (khusus status saja)
    Route::patch('/surats/{surat}/status', [AdminSuratController::class, 'updateStatus'])->name('surats.updateStatus');

    // --- Data Penduduk ---
    Route::resource('penduduk', PendudukController::class);
    Route::post('penduduk/import', [PendudukController::class, 'import'])->name('penduduk.import');

    // --- Riwayat Surat ---
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});
