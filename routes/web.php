<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('auth.login');
});

Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Untuk User
Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::get('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');

//untuk tarif
Route::get('/Tarif', [TarifController::class, 'tarif'])->name('Tarif.tarif');
Route::get('/Tarif/create', [TarifController::class, 'create'])->name('Tarif.create');
Route::get('/Tarif/edit/{id}', [TarifController::class, 'show'])->name('Tarif.show');
Route::post('/Tarif/store', [TarifController::class, 'store'])->name('Tarif.store');
Route::delete('/Tarif/{id}', [TarifController::class, 'destroy'])->name('Tarif.destroy');

//untuk area
Route::get('/Area', [AreaController::class, 'area'])->name('Area.area');
Route::get('/Area/create', [AreaController::class, 'create'])->name('Area.form');
Route::get('/Area/{id}/edit', [AreaController::class, 'show'])->name('Area.edit');
Route::post('/Area/store', [AreaController::class, 'store'])->name('Area.store');
Route::delete('/Area/{id}', [AreaController::class, 'destroy'])->name('Area.destroy');

//untuk kendaraan
Route::get('/Kendaraan', [KendaraanController::class, 'kendaraan'])->name('Kendaraan.kendaraan');
Route::get('/Kendaraan/form', [KendaraanController::class, 'create'])->name('Kendaraan.form');
Route::get('/Kendaraan/edit/{id}', [KendaraanController::class, 'show'])->name('Kendaraan.show');
Route::post('/Kendaraan/store', [KendaraanController::class, 'store'])->name('Kendaraan.store');
Route::delete('/Kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('Kendaraan.destroy');

//untuk transaksi
Route::get('/Transaksi', [TransaksiController::class, 'dashboard'])->name('Transaksi.transaksi');
Route::post('Transaksi/masuk', [TransaksiController::class, 'masuk'])->name('Transaksi.masuk');
Route::get('/Transaksi/bayar/{id}', [TransaksiController::class, 'bayar'])->name('Transaksi.bayar');
Route::get('/bayar-sukses/{id}', [TransaksiController::class, 'bayarSukses'])->name('Transaksi.bayarSukses');
Route::post('/Transaksi/keluar/{id}', [TransaksiController::class, 'keluar'])->name('Transaksi.keluar');
Route::get('/Transaksi/bayar-sukses/{id}', [TransaksiController::class, 'bayarSukses'])->name('Transaksi.bayarSukses');
Route::post('/Transaksi/bayar-cash/{id}', [TransaksiController::class, 'bayarCash']);

// Untuk Riwayat
Route::get('/Riwayat', [RiwayatController::class, 'index'])->name('Riwayat.riwayat');

// Untuk Struk
Route::get('/struk/{id}', [TransaksiController::class, 'struk']);

// Untuk Log Aktivitas
Route::get('/Aktivitas', [LogAktivitasController::class, 'aktivitas'])->name('Aktivitas.aktivitas');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
