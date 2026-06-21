<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TenantController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. RUTE UMUM (GUEST / PUBLIC)
// ==========================================
Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// 2. RUTE SIMULASI & BYPASS CEPAT (UNTUK TESTING)
// ==========================================
// PENTING: Rute dummy /login dihapus karena sudah digantikan oleh Laravel Breeze

Route::get('/login-customer', function () {
    $user = User::where('role', 'customer')->first();
    if ($user) {
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    return 'Gagal simulasi: Data seeder user belum masuk ke Supabase. Jalankan "php artisan db:seed" dahulu.';
});

Route::get('/login-tenant', function () {
    $user = User::where('role', 'tenant')->first();
    if ($user) {
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    return 'Gagal simulasi: Data seeder user belum masuk ke Supabase. Jalankan "php artisan db:seed" dahulu.';
});

Route::get('/logout-kamu', function () {
    Auth::logout();
    return 'Sesi login berhasil dihapus. Kamu sekarang menjadi Guest kembali.';
});

// ==========================================
// 3. GERBANG UTAMA BREEZE (REDIRECT BERDASARKAN ROLE)
// ==========================================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ==========================================
// 4. RUTE AKUN PROFILE (BAWAAN BREEZE)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 5. RUTE KHUSUS PEMBELI (CUSTOMER MIDDLEWARE)
// ==========================================
Route::middleware(['auth', 'role:customer'])->group(function () {

    // Halaman katalog menu digital stan kantin
    Route::get('/menu', [CustomerController::class, 'index'])->name('customer.menu');

    // Detail menu
    Route::get('/menu/{id}', [CustomerController::class, 'showItem'])->name('customer.menu.show');

    // Aksi POST: Memproses dan menyimpan data pesanan ke database Supabase
    Route::post('/order', [CustomerController::class, 'storeOrder'])->name('customer.order.store');

    // Halaman pemantauan status pesanan secara real-time
    Route::get('/orders', [CustomerController::class, 'orders'])->name('customer.orders');

    // Fitur Keranjang Belanja (Cart)
    Route::get('/cart', [CustomerController::class, 'cartIndex'])->name('customer.cart');
    Route::post('/cart/add', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
    Route::post('/cart/checkout', [CustomerController::class, 'checkoutCart'])->name('customer.cart.checkout');

    // Halaman Riwayat Lengkap (History)
    Route::get('/history', [CustomerController::class, 'history'])->name('customer.history');
});

// ==========================================
// 6. RUTE KHUSUS PENJUAL (TENANT MIDDLEWARE)
// ==========================================
// Route::middleware(['auth', 'role:tenant'])->group(function () {

//     // Dasbor utama pemantau pesanan masuk secara real-time
//     Route::get('/tenant/dashboard', [TenantController::class, 'index'])->name('tenant.dashboard');

//     // Aksi PATCH: Mengubah status pesanan dari tombol dasbor
//     Route::patch('/tenant/order/{id}/status', [TenantController::class, 'updateStatus'])->name('tenant.order.update');

//     // Halaman manajemen menu stan (Tambah, ubah harga, kontrol stok)
//     Route::get('/tenant/menu', function () {
//         return 'Halaman Manajemen Item Menu Makanan & Minuman';
//     })->name('tenant.menu');

//     // Pengaturan buka atau tutup stan kantin secara publik
//     Route::get('/tenant/settings', function () {
//         return 'Halaman Pengaturan Status Operasional Stan';
//     })->name('tenant.settings');

//     Route::view('/tenant/menu', 'tenant.menu')->name('tenant.menu');

//     // Halaman Ringkasan Harian (Hanya UI)
//     Route::view('/tenant/summary', 'tenant.summary')->name('tenant.summary');
// });

// ==========================================
// 6. RUTE KHUSUS PENJUAL (TENANT MIDDLEWARE)
// ==========================================
Route::middleware(['auth', 'role:tenant'])->group(function () {

    // Dasbor utama pemantau pesanan masuk secara real-time
    Route::get('/tenant/dashboard', [TenantController::class, 'index'])->name('tenant.dashboard');

    // Aksi PATCH: Mengubah status pesanan dari tombol dasbor
    Route::patch('/tenant/order/{id}/status', [TenantController::class, 'updateStatus'])->name('tenant.order.update');

    // Pengaturan buka atau tutup stan kantin secara publik
    Route::get('/tenant/settings', function () {
        return 'Halaman Pengaturan Status Operasional Stan';
    })->name('tenant.settings');

    // Halaman manajemen menu stan (Memakai file view bladenya langsung)
    Route::view('/tenant/menu', 'tenant.menu')->name('tenant.menu');

    // Halaman Ringkasan Harian (Hanya UI)
    Route::view('/tenant/summary', 'tenant.summary')->name('tenant.summary');
});

// ==========================================
// 7. FILE ROUTING OTOMATIS BREEZE AUTH
// ==========================================
require __DIR__ . '/auth.php';
