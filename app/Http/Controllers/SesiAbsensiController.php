<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SesiAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $sesi = SesiAbsensi::with('kelas.dosen')
            ->when($request->user()->role === 'dosen', fn ($query) => $query
                ->whereHas('kelas', fn ($kelas) => $kelas->where('dosen_id', $request->user()->id)))
            ->latest('mulai_at')
            ->get();

        return response()->json(['data' => $sesi]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:150'],
            'mulai_at' => ['required', 'date'],
            'berakhir_at' => ['required', 'date', 'after:mulai_at'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'judul.required' => 'Judul sesi wajib diisi.',
            'mulai_at.required' => 'Waktu mulai wajib diisi.',
            'berakhir_at.required' => 'Waktu berakhir wajib diisi.',
            'berakhir_at.after' => 'Waktu berakhir harus setelah waktu mulai.',
        ]);

        if ($request->user()->role === 'dosen'
            && Kelas::whereKey($data['kelas_id'])->where('dosen_id', $request->user()->id)->doesntExist()) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $token = bin2hex(random_bytes(32));
        $sesi = SesiAbsensi::create([
            'kelas_id' => $data['kelas_id'],
            'judul' => $data['judul'],
            'mulai_at' => $data['mulai_at'],
            'berakhir_at' => $data['berakhir_at'],
            'token_hash' => hash('sha256', $token),
            'status' => 'aktif',
        ]);

        return response()->json([
            'message' => 'Sesi absensi berhasil dibuat.',
            'data' => $sesi->load('kelas.dosen'),
            'token' => $token,
        ], 201);
    }

    public function update(Request $request, SesiAbsensi $sesiAbsensi)
    {
        $this->authorizeManage($request, $sesiAbsensi);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'mulai_at' => ['required', 'date'],
            'berakhir_at' => ['required', 'date', 'after:mulai_at'],
            'status' => ['required', Rule::in(['aktif', 'ditutup'])],
        ], [
            'judul.required' => 'Judul sesi wajib diisi.',
            'mulai_at.required' => 'Waktu mulai wajib diisi.',
            'berakhir_at.required' => 'Waktu berakhir wajib diisi.',
            'berakhir_at.after' => 'Waktu berakhir harus setelah waktu mulai.',
            'status.in' => 'Status sesi tidak valid.',
        ]);

        $sesiAbsensi->update($data);

        return response()->json([
            'message' => 'Sesi absensi berhasil diperbarui.',
            'data' => $sesiAbsensi->fresh('kelas.dosen'),
        ]);
    }

    public function destroy(Request $request, SesiAbsensi $sesiAbsensi)
    {
        $this->authorizeManage($request, $sesiAbsensi);

        if ($sesiAbsensi->absensi()->exists()) {
            return response()->json(['message' => 'Sesi absensi tidak dapat dihapus karena memiliki riwayat absensi.'], 409);
        }

        DB::transaction(fn () => $sesiAbsensi->delete());

        return response()->json(['message' => 'Sesi absensi berhasil dihapus.']);
    }

    public function regenerate(Request $request, SesiAbsensi $sesiAbsensi)
    {
        $this->authorizeManage($request, $sesiAbsensi);

        $token = bin2hex(random_bytes(32));
        $sesiAbsensi->update(['token_hash' => hash('sha256', $token)]);

        return response()->json([
            'message' => 'Token QR berhasil diperbarui.',
            'data' => $sesiAbsensi->fresh('kelas.dosen'),
            'token' => $token,
        ]);
    }

    private function authorizeManage(Request $request, SesiAbsensi $sesiAbsensi): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $sesiAbsensi->kelas->dosen_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke sesi ini.');
        }
    }
}
