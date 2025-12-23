<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\LaporanController;

use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;

use App\Http\Controllers\ContactController;
// ==========================
// HALAMAN UTAMA (HOME PUBLIK)
// ==========================
Route::get('/', [PengaduanController::class, 'home'])
    ->name('home');

// ==========================
// HALAMAN UMUM
// ==========================
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


// kirim pesan contact
Route::post('/contact/send', [ContactController::class, 'send'])
    ->name('kontak.send');

Route::get('/kebijakan-privasi', function () {
    return view('kebijakan-privasi');
})->name('kebijakan.privasi');

Route::get('/disclaimer', function () {
    return view('disclaimer');
})->name('disclaimer');


// ==========================
// AUTH (Login & Register)
// ==========================
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================
// USER (LOGIN REQUIRED)
// ==========================
Route::middleware(['auth'])->group(function () {

    // Redirect dashboard lama (AMAN, BIAR TIDAK ERROR)
    Route::get('/dashboard', function () {
        return redirect()->route('user.home');
    })->name('user.dashboard');

    // 🔥 USER HOME (DASHBOARD USER)
    Route::get('/user/home', [UserController::class, 'home'])
        ->name('user.home');

    // 🔥 PROFIL USER
    Route::get('/user/profile', [UserController::class, 'profile'])
        ->name('user.profile');
    

        Route::put('/user/profile', [UserController::class, 'updateProfile'])
    ->name('user.profile.update');

    // ==========================
    // PENGADUAN USER
    // ==========================
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
        ->name('pengaduan.create');

    Route::post('/pengaduan/store', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

    Route::get('/pengaduan/sukses/{kode}', [PengaduanController::class, 'sukses'])
        ->name('pengaduan.sukses');

    Route::get('/pengaduan/status', [PengaduanController::class, 'status'])
        ->name('pengaduan.status');

    Route::post('/pengaduan/status', [PengaduanController::class, 'cekStatus'])
        ->name('pengaduan.cekStatus');

        Route::get('/kebijakan-privasi', function () {
    return view('privacy');
})->name('privacy');

Route::get('/disclaimer', function () {
    return view('disclaimer');
})->name('disclaimer');

});

// ==========================
// ADMIN (PREFIX: /admin)
// ==========================

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // PENGADUAN
    Route::get('/pengaduan', [PengaduanController::class, 'index'])
        ->name('admin.pengaduan.index');

    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])
        ->name('admin.pengaduan.show');

    Route::delete('/pengaduan/{id}', [AdminController::class, 'pengaduanDestroy'])
        ->name('admin.pengaduan.destroy');

    // LAPORAN
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
        ->name('admin.laporan.export.pdf');

    // ===== USER MANAGEMENT =====
    Route::get('/pengaturan', [UserController::class, 'index'])
        ->name('admin.pengaturan');

    Route::get('/pengaturan/create', [UserController::class, 'create'])
        ->name('admin.user.create');

    Route::post('/pengaturan', [UserController::class, 'store'])
        ->name('admin.user.store');

    Route::get('/pengaturan/{user}/edit', [UserController::class, 'edit'])
        ->name('admin.user.edit');

    Route::put('/pengaturan/{user}', [UserController::class, 'update'])
        ->name('admin.user.update');

    Route::delete('/pengaturan/{user}', [UserController::class, 'destroy'])
        ->name('admin.user.destroy');

        Route::get('/profile', [AdminController::class, 'profile'])
        ->name('admin.profile');

    Route::post('/profile', [AdminController::class, 'updateProfile'])
        ->name('admin.profile.update');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('user', UserController::class);
    });


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pengaduan', PengaduanController::class);
    });

    