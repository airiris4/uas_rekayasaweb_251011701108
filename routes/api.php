
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\LamaranController;
use App\Models\Bidang;

// 1. API LOGIN
Route::post('/login', [AuthController::class, 'login']);

// 2. API DAFTAR LOWONGAN
Route::get('/lowongan', [LowonganController::class, 'apiIndex']);

// 3. API DETAIL LOWONGAN
Route::get('/lowongan/{id}', [LowonganController::class, 'apiDetail']);

// 4. API PROFIL PENGGUNA
Route::get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'Profil pengguna berhasil diambil',
        'user' => $request->user()
    ]);
})->middleware('auth:sanctum');

// 5. API DAFTAR LAMARAN
Route::get('/lamaran', function (Request $request) {
    $user = $request->user();

    if ($user->role !== 'pelamar' || !$user->pelamar) {
        return response()->json([
            'success' => false,
            'message' => 'Hanya pelamar yang dapat melihat daftar lamaran.'
        ], 403);
    }

    $lamaran = \App\Models\Lamaran::with('lowongan')
        ->where('pelamar_id', $user->pelamar->id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Daftar lamaran berhasil diambil',
        'data' => $lamaran
    ], 200);
})->middleware('auth:sanctum');

// 6. API KIRIM LAMARAN
Route::post('/lamaran/{id}', [LamaranController::class, 'apiStore'])
    ->middleware('auth:sanctum');

// 7. API DAFTAR BIDANG PEKERJAAN
Route::get('/bidang', function () {
    $bidang = Bidang::all();

    return response()->json([
        'success' => true,
        'message' => 'Daftar bidang pekerjaan berhasil diambil',
        'data' => $bidang
    ], 200);
});

// 8. API LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
