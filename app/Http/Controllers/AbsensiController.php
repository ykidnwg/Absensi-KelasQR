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

    public function apiIndex(Request $request)
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'mahasiswa_id' => ['nullable', 'integer', 'exists:mahasiswa,id'],
            'sesi_absensi_id' => ['nullable', 'integer', 'exists:sesi_absensi,id'],
            'search' => ['nullable', 'string', 'max:100'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                Rule::when($request->filled('tanggal_mulai'), ['after_or_equal:tanggal_mulai']),
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $mahasiswaLogin = null;

        if ($user->role === 'dosen') {
            if (isset($data['kelas_id'])
                && ! $user->kelasDiampu()->whereKey($data['kelas_id'])->exists()) {
                abort(403, 'Anda tidak memiliki akses ke kelas ini.');
            }

            if (isset($data['mahasiswa_id'])
                && ! Mahasiswa::whereKey($data['mahasiswa_id'])
                    ->whereHas('kelas', fn ($kelas) => $kelas->where('dosen_id', $user->id))
                    ->exists()) {
                abort(403, 'Anda tidak memiliki akses ke data absensi mahasiswa ini.');
            }
        }

        if ($user->role === 'mahasiswa') {
            $mahasiswaLogin = Mahasiswa::where('user_id', $user->id)->first();
            if (! $mahasiswaLogin) {
                abort(403, 'Data mahasiswa untuk akun ini tidak ditemukan.');
            }

            if (isset($data['mahasiswa_id']) && (int) $data['mahasiswa_id'] !== $mahasiswaLogin->id) {
                abort(403, 'Anda tidak memiliki akses ke data absensi mahasiswa lain.');
            }

            if (isset($data['kelas_id']) && (int) $data['kelas_id'] !== $mahasiswaLogin->kelas_id) {
                abort(403, 'Anda tidak memiliki akses ke kelas ini.');
            }
        }

        $filteredQuery = Absensi::query()
            ->when($user->role === 'dosen', fn ($query) => $query
                ->whereHas('sesiAbsensi.kelas', fn ($kelas) => $kelas->where('dosen_id', $user->id)))
            ->when($mahasiswaLogin, fn ($query) => $query
                ->where('mahasiswa_id', $mahasiswaLogin->id))
            ->when($data['kelas_id'] ?? null, fn ($query, $kelasId) => $query
                ->whereHas('sesiAbsensi', fn ($sesi) => $sesi->where('kelas_id', $kelasId)))
            ->when($data['mahasiswa_id'] ?? null, fn ($query, $mahasiswaId) => $query
                ->where('mahasiswa_id', $mahasiswaId))
            ->when($data['sesi_absensi_id'] ?? null, fn ($query, $sesiId) => $query
                ->where('sesi_absensi_id', $sesiId))
            ->when($data['status'] ?? null, fn ($query, $status) => $query
                ->where('status', $status))
            ->when($data['search'] ?? null, fn ($query, $search) => $query
                ->whereHas('mahasiswa', fn ($mahasiswa) => $mahasiswa
                    ->where('nim', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"))))
            ->when($data['tanggal_mulai'] ?? null, fn ($query, $tanggal) => $query
                ->whereDate('waktu_absen', '>=', $tanggal))
            ->when($data['tanggal_selesai'] ?? null, fn ($query, $tanggal) => $query
                ->whereDate('waktu_absen', '<=', $tanggal));

        $summary = [
            'total' => (clone $filteredQuery)->count(),
            'hadir' => (clone $filteredQuery)->where('status', 'hadir')->count(),
            'tidak_hadir' => (clone $filteredQuery)->where('status', '!=', 'hadir')->count(),
        ];

        $absensi = $filteredQuery
            ->with(['mahasiswa.user', 'mahasiswa.kelas', 'sesiAbsensi.kelas'])
            ->latest('waktu_absen')
            ->orderByDesc('id')
            ->paginate((int) ($data['per_page'] ?? 15))
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil diambil.',
            'data' => $absensi->items(),
            'meta' => [
                'current_page' => $absensi->currentPage(),
                'last_page' => $absensi->lastPage(),
                'per_page' => $absensi->perPage(),
                'total' => $absensi->total(),
                'from' => $absensi->firstItem(),
                'to' => $absensi->lastItem(),
            ],
            'summary' => $summary,
        ]);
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
