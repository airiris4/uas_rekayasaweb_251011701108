<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Perusahaan;
use App\Models\Pelamar;
use App\Models\Lowongan;
use App\Models\Lamaran;

class AdminController extends Controller
{
    public function index()
    {
        // Memastikan hanya admin yang bisa mengakses
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin.');
        }

        // Menghitung jumlah data
        $totalUser = User::count();
        $totalPerusahaan = Perusahaan::count();
        $totalPelamar = Pelamar::count();
        $totalLowongan = Lowongan::count();
        $totalLamaran = Lamaran::count();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalPerusahaan',
            'totalPelamar',
            'totalLowongan',
            'totalLamaran'
        ));
    }
    public function users()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses hanya untuk admin.');
    }

    $users = User::latest()->get();

    return view('admin.users', compact('users'));
}
public function lowongan()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses hanya untuk admin.');
    }

    $lowongan = Lowongan::with(['perusahaan', 'bidang'])
        ->latest()
        ->get();

    return view('admin.lowongan', compact('lowongan'));
}
public function lamaran()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses hanya untuk admin.');
    }

    $lamaran = Lamaran::with([
        'pelamar.user',
        'lowongan.perusahaan'
    ])->latest()->get();

    return view('admin.lamaran', compact('lamaran'));
}
public function deleteUser($id)
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses hanya untuk admin.');
    }

    $user = User::findOrFail($id);

    // Mencegah admin menghapus akunnya sendiri
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Admin tidak dapat menghapus akunnya sendiri.');
    }

    $user->delete();

    return redirect('/admin/users')
        ->with('success', 'Pengguna berhasil dihapus.');
}
public function deleteLowongan($id)
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses hanya untuk admin.');
    }

    $lowongan = Lowongan::findOrFail($id);

    $lowongan->delete();

    return redirect('/admin/lowongan')
        ->with('success', 'Lowongan berhasil dihapus.');
}
}