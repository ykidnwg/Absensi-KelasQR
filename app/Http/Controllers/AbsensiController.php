<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AbsensiController extends Controller
{
    public const STATUSES = ['hadir', 'izin', 'sakit', 'alpa'];

    public function index(Request $request)
    {
        $absensi = Absensi::with(['mahasiswa.user', 'mahasiswa.kelas', 'sesiAbsensi.kelas'])
            ->when($request->user()->role === 'dosen', fn ($query) => $query
                ->whereHas('sesiAbsensi.kelas', fn ($kelas) => $kelas->where('dosen_id', $request->user()->id)))
            ->when($request->filled('sesi_absensi_id'), fn ($query) => $query
                ->where('sesi_absensi_id', $request->query('sesi_absensi_id')))
            ->when($request->filled('mahasiswa_id'), fn ($query) => $query
                ->where('mahasiswa_id', $request->query('mahasiswa_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->query('status')))
            ->latest('waktu_absen')
            ->get();

        return response()->json(['data' => $absensi]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sesi_absensi_id' => ['required', 'exists:sesi_absensi,id'],
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'waktu_absen' => ['nullable', 'date'],
        ], [
            'sesi_absensi_id.required' => 'Sesi absensi wajib dipilih.',
            'sesi_absensi_id.exists' => 'Sesi absensi tidak ditemukan.',
            'mahasiswa_id.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_id.exists' => 'Mahasiswa tidak ditemukan.',
            'status.in' => 'Status kehadiran tidak valid.',
        ]);

        $sesi = SesiAbsensi::with('kelas')->findOrFail($data['sesi_absensi_id']);
        $this->authorizeSession($request, $sesi);

        if (Mahasiswa::whereKey($data['mahasiswa_id'])->where('kelas_id', $sesi->kelas_id)->doesntExist()) {
            return response()->json([
                'message' => 'Mahasiswa tidak terdaftar di kelas sesi ini.',
                'errors' => ['mahasiswa_id' => ['Mahasiswa tidak terdaftar di kelas sesi ini.']],
            ], 422);
        }

        if (Absensi::where('sesi_absensi_id', $sesi->id)->where('mahasiswa_id', $data['mahasiswa_id'])->exists()) {
            return response()->json([
                'message' => 'Mahasiswa sudah tercatat pada sesi ini.',
                'errors' => ['mahasiswa_id' => ['Mahasiswa sudah tercatat pada sesi ini.']],
            ], 422);
        }

        $absensi = Absensi::create([
            'sesi_absensi_id' => $sesi->id,
            'mahasiswa_id' => $data['mahasiswa_id'],
            'waktu_absen' => $data['waktu_absen'] ?? now(),
            'status' => $data['status'],
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return response()->json([
            'message' => 'Data absensi berhasil ditambahkan.',
            'data' => $absensi->load(['mahasiswa.user', 'mahasiswa.kelas', 'sesiAbsensi.kelas']),
        ], 201);
    }

    public function update(Request $request, Absensi $absensi)
    {
        $absensi->loadMissing('sesiAbsensi.kelas');
        $this->authorizeSession($request, $absensi->sesiAbsensi);

        $data = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(self::STATUSES)],
            'keterangan' => ['sometimes', 'nullable', 'string', 'max:255'],
        ], [
            'status.in' => 'Status kehadiran tidak valid.',
        ]);

        $absensi->update($data);

        return response()->json([
            'message' => 'Data absensi berhasil diperbarui.',
            'data' => $absensi->fresh(['mahasiswa.user', 'mahasiswa.kelas', 'sesiAbsensi.kelas']),
        ]);
    }

    public function destroy(Request $request, Absensi $absensi)
    {
        $absensi->loadMissing('sesiAbsensi.kelas');
        $this->authorizeSession($request, $absensi->sesiAbsensi);

        $absensi->delete();

        return response()->json(['message' => 'Data absensi berhasil dihapus.']);
    }

    public function riwayat(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', $request->user()->id)->firstOrFail();

        $riwayat = Absensi::with('sesiAbsensi.kelas')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('waktu_absen')
            ->get();

        return response()->json(['data' => $riwayat]);
    }

    private function authorizeSession(Request $request, SesiAbsensi $sesi): void
    {
        $user = $request->user();

        if ($user->role === 'dosen' && $sesi->kelas->dosen_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke sesi ini.');
        }
    }
}
