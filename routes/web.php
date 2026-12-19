
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\AdminController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Registrasi
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout']);


// Dashboard (hanya untuk pengguna yang sudah login)
Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
});

// Daftar lowongan (khusus pengguna yang sudah login)
Route::middleware('auth')->get('/lowongan', [LowonganController::class, 'index']);

// Form tambah lowongan
Route::middleware('auth')->get('/lowongan/create', [LowonganController::class, 'create']);

// Proses simpan lowongan
Route::middleware('auth')->post('/lowongan', [LowonganController::class, 'store']);

Route::middleware('auth')->get('/lowongan/{id}/edit', [LowonganController::class, 'edit']);
Route::middleware('auth')->put('/lowongan/{id}', [LowonganController::class, 'update']);
Route::middleware('auth')->delete('/lowongan/{id}', [LowonganController::class, 'destroy']);

// Route Lamaran Pekerjaan
Route::middleware('auth')->get('/lamaran/{id}', [LamaranController::class, 'create']);

Route::middleware('auth')->post('/lamaran/{id}', [LamaranController::class, 'store']);
Route::middleware('auth')->get('/perusahaan/lowongan/{id}/pelamar', [LamaranController::class, 'daftarPelamar']);
Route::middleware('auth')->put('/lamaran/{id}/status', [LamaranController::class, 'updateStatus']);
// Dashboard Admin
Route::middleware('auth')->get('/admin/dashboard', [AdminController::class, 'index']);
Route::middleware('auth')->get('/admin/users', [AdminController::class, 'users']);
Route::middleware('auth')->get('/admin/lowongan', [AdminController::class, 'lowongan']);
Route::middleware('auth')->get('/admin/lamaran', [AdminController::class, 'lamaran']);
Route::middleware('auth')->delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);
Route::middleware('auth')->delete('/admin/lowongan/{id}', [AdminController::class, 'deleteLowongan']);