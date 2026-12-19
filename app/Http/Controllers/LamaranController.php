<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    // Menampilkan form lamaran
    public function create($id)
    {
        $user = auth()->user();

        if ($user->role !== 'pelamar' || !$user->pelamar) {
            abort(403, 'Hanya pelamar yang dapat mengirim lamaran.');
        }

        $lowongan = Lowongan::findOrFail($id);

        if (
            $lowongan->status !== 'aktif' ||
            $lowongan->batas_waktu->isPast()
        ) {
            abort(403, 'Lowongan sudah ditutup.');
        }

        return view('lamaran.create', compact('lowongan'));
    }

    // Menyimpan lamaran pekerjaan
    public function store(Request $request, $id)
    {
        $user = auth()->user();

        if ($user->role !== 'pelamar' || !$user->pelamar) {
            abort(403, 'Hanya pelamar yang dapat mengirim lamaran.');
        }

        $lowongan = Lowongan::findOrFail($id);

        if (
            $lowongan->status !== 'aktif' ||
            $lowongan->batas_waktu->isPast()
        ) {
            abort(403, 'Lowongan sudah ditutup.');
        }

        $sudahMelamar = Lamaran::where('pelamar_id', $user->pelamar->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahMelamar) {
            return back()->withErrors([
                'file_cv' => 'Anda sudah pernah melamar lowongan ini.'
            ]);
        }

        $validated = $request->validate([
            'file_cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        $path = $request->file('file_cv')->store('cv', 'public');

        Lamaran::create([
            'pelamar_id' => $user->pelamar->id,
            'lowongan_id' => $lowongan->id,
            'file_cv' => $path,
            'status' => 'menunggu',
            'tanggal_melamar' => now()->toDateString(),
        ]);

        return redirect('/lowongan')
            ->with('success', 'Lamaran berhasil dikirim!');
    }
    // Menampilkan daftar pelamar untuk perusahaan
    public function daftarPelamar($id){
        $user = auth()->user();
        if ($user->role !== 'perusahaan' || !$user->perusahaan) {
        abort(403, 'Hanya perusahaan yang dapat melihat daftar pelamar.');
        }
        $lowongan = Lowongan::with([
        'lamaran.pelamar.user'
        ])->findOrFail($id);
        if ($lowongan->perusahaan_id != $user->perusahaan->id) {
        abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }
        return view('lamaran.daftar', compact('lowongan'));
        }
        // Mengubah status lamaran
public function updateStatus(Request $request, $id)
{
    $user = auth()->user();

    if ($user->role !== 'perusahaan' || !$user->perusahaan) {
        abort(403, 'Hanya perusahaan yang dapat mengubah status lamaran.');
    }

    $lamaran = Lamaran::with('lowongan')->findOrFail($id);

    if ($lamaran->lowongan->perusahaan_id != $user->perusahaan->id) {
        abort(403, 'Anda tidak memiliki akses untuk mengubah lamaran ini.');
    }

    $validated = $request->validate([
        'status' => 'required|in:menunggu,diterima,ditolak',
    ]);

    $lamaran->update([
        'status' => $validated['status'],
    ]);

    return back()->with('success', 'Status lamaran berhasil diperbarui!');
}
}
