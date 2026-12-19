<?php
namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Bidang;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongan = Lowongan::with(['perusahaan', 'bidang'])
            ->where('status', 'aktif')
            ->whereDate('batas_waktu', '>=', now())
            ->latest()
            ->get();

        return view('lowongan.index', compact('lowongan'));
    }

    public function create()
    {
        $bidang = Bidang::all();

        return view('lowongan.create', compact('bidang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidang,id',
            'deskripsi' => 'required|string',
            'batas_waktu' => 'required|date|after_or_equal:today',
        ]);

        $user = auth()->user();

        if ($user->role !== 'perusahaan' || !$user->perusahaan) {
            abort(403, 'Hanya perusahaan yang dapat menambahkan lowongan.');
        }

        Lowongan::create([
            'perusahaan_id' => $user->perusahaan->id,
            'bidang_id' => $validated['bidang_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'batas_waktu' => $validated['batas_waktu'],
            'status' => 'aktif',
        ]);

        return redirect('/lowongan')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $user = auth()->user();

        if (
            $user->role !== 'perusahaan' ||
            !$user->perusahaan ||
            $lowongan->perusahaan_id != $user->perusahaan->id
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit lowongan ini.');
        }

        $bidang = Bidang::all();

        return view('lowongan.edit', compact('lowongan', 'bidang'));
    }

    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $user = auth()->user();

        if (
            $user->role !== 'perusahaan' ||
            !$user->perusahaan ||
            $lowongan->perusahaan_id != $user->perusahaan->id
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah lowongan ini.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidang,id',
            'deskripsi' => 'required|string',
            'batas_waktu' => 'required|date|after_or_equal:today',
        ]);

        $lowongan->update($validated);

        return redirect('/lowongan')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $user = auth()->user();

        if (
            $user->role !== 'perusahaan' ||
            !$user->perusahaan ||
            $lowongan->perusahaan_id != $user->perusahaan->id
        ) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus lowongan ini.');
        }

        $lowongan->delete();

        return redirect('/lowongan')
            ->with('success', 'Lowongan berhasil dihapus!');
    }

    // API daftar lowongan
    public function apiIndex()
    {
        $lowongan = Lowongan::with(['perusahaan', 'bidang'])
            ->where('status', 'aktif')
            ->whereDate('batas_waktu', '>=', now())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar lowongan berhasil diambil',
            'data' => $lowongan
        ], 200);
    }

    // API detail lowongan
    public function apiDetail($id)
    {
        $lowongan = Lowongan::with(['perusahaan', 'bidang'])
            ->where('status', 'aktif')
            ->whereDate('batas_waktu', '>=', now())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail lowongan berhasil diambil',
            'data' => $lowongan
        ], 200);
    }
}
