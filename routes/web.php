<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Models\User;

// HOME
Route::get('/', function () {
    return view('beranda');
});

// LAYOUT: tampilan setelah login dan mencegah back button setelah logout
Route::get('/layout', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    return response()
        ->view('layout')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
});

// TRANSAKSI
Route::get('/transaksi', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

// PRODUK
Route::resource('produk', ProdukController::class);
// PENCARIAN
Route::get('/produk/cari', [ProdukController::class, 'cari']);


// LAPORAN
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::post('/laporan/hapus-perhari', [LaporanController::class, 'hapusPerHari'])->name('laporan.hapus.perhari');
Route::delete('/laporan/hapus/{id}', [LaporanController::class, 'hapusTransaksi'])->name('laporan.hapus.transaksi');
Route::get('/laporan/print/{id}', [LaporanController::class, 'printNota'])->name('laporan.print');

// USER ADMIN
Route::prefix('admin')->group(function () {
    Route::get('/', [UserController::class, 'indexAdmin'])->name('admin.index');
    Route::get('/tambah', [UserController::class, 'createAdmin'])->name('admin.create');
    Route::post('/', [UserController::class, 'storeAdmin'])->name('admin.store');
    Route::get('/{id}/edit', [UserController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/{id}', [UserController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/{id}', [UserController::class, 'destroyAdmin'])->name('admin.destroy');
});

// USER PETUGAS
Route::prefix('petugas')->group(function () {
    Route::get('/', [UserController::class, 'indexPetugas'])->name('petugas.index');
    Route::get('/tambah', [UserController::class, 'createPetugas'])->name('petugas.create');
    Route::post('/', [UserController::class, 'storePetugas'])->name('petugas.store');
    Route::get('/{id}/edit', [UserController::class, 'editPetugas'])->name('petugas.edit');
    Route::put('/{id}', [UserController::class, 'updatePetugas'])->name('petugas.update');
    Route::delete('/{id}', [UserController::class, 'destroyPetugas'])->name('petugas.destroy');
});

// LOGIN & LOGOUT
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->with('error', 'mungkin password atau email yang anda masukan salah');
    }

    Auth::login($user);
    return redirect('/layout');
})->name('login.process');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login')->with('success', 'Berhasil logout.');
})->name('logout');

// PROFILE
Route::get('/profile', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();
    return view('profile', compact('user'));
})->name('profile');
Route::get('/cari-produk', [App\Http\Controllers\ProdukController::class, 'cari'])->name('produk.cari');
