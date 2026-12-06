<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// 1. KHUSUS ADMIN: Pengelolaan User & RBAC
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::post('/users', [UserRoleController::class, 'store'])->name('users.store');
        Route::put('/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserRoleController::class, 'destroy'])->name('users.destroy');
    });

// 2. ADMIN & KASIR: Full CRUD Komik, Member, dan Transaksi Rental
    Route::middleware(['role:admin|kasir'])->group(function () {
        Route::resource('comics', ComicController::class);
        Route::resource('members', MemberController::class);
        Route::resource('rentals', RentalController::class);
        Route::patch('/rentals/{rental}/kembalikan', [RentalController::class, 'kembalikan'])->name('rentals.kembalikan');
    });

    // 3. KHUSUS MEMBER: Hanya bisa melihat Katalog Komik & Riwayat Sewa Pribadi
    Route::middleware(['role:member'])->group(function () {
        Route::get('/katalog-komik', [ComicController::class, 'katalogMember'])->name('member.katalog');
        Route::get('/riwayat-sewa', [RentalController::class, 'riwayatMember'])->name('member.riwayat');
    });
});

require __DIR__.'/auth.php';