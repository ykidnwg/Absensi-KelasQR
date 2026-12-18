<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $daftarAbsensi = Absensi::with([
            'mahasiswa.user',
            'mahasiswa.kelas',
            'sesiAbsensi.kelas',
        ])
            ->latest('waktu_absen')
            ->paginate(15);

        return view('admin.rekap-absensi.index', [
            'daftarAbsensi' => $daftarAbsensi,
            'jumlahAbsensi' => Absensi::count(),
            'jumlahHadir' => Absensi::where('status', 'hadir')->count(),
            'jumlahTidakHadir' => Absensi::where('status', '!=', 'hadir')->count(),
        ]);
    }

    public function dosen(Request $request)
    {
        $semuaKelasIds = Kelas::where('dosen_id', $request->user()->id)->pluck('id');
        $kelasIds = $semuaKelasIds;

        if ($request->filled('kelas_id')) {
            $kelasId = (int) $request->query('kelas_id');
            if (! $semuaKelasIds->contains($kelasId)) {
                abort(403, 'Anda tidak memiliki akses ke kelas ini.');
            }
            $kelasIds = collect([$kelasId]);
        }

        $sesiIds = SesiAbsensi::whereIn('kelas_id', $kelasIds)->pluck('id');
        $rekap = Absensi::whereIn('sesi_absensi_id', $sesiIds)
            ->selectRaw('mahasiswa_id, status, COUNT(*) as total')
            ->groupBy('mahasiswa_id', 'status')
            ->get()
            ->groupBy('mahasiswa_id');

        $data = Mahasiswa::with(['user', 'kelas'])
            ->whereIn('kelas_id', $kelasIds)
            ->orderBy('nim')
            ->get()
            ->map(function (Mahasiswa $mahasiswa) use ($rekap) {
                $perStatus = $rekap->get($mahasiswa->id, collect())->pluck('total', 'status');
                $hasil = [];
                foreach (AbsensiController::STATUSES as $status) {
                    $hasil[$status] = (int) ($perStatus[$status] ?? 0);
                }
                $hasil['total'] = array_sum($hasil);

                return [
                    'mahasiswa_id' => $mahasiswa->id,
                    'nim' => $mahasiswa->nim,
                    'nama' => $mahasiswa->user->name,
                    'kelas_id' => $mahasiswa->kelas_id,
                    'kelas' => $mahasiswa->kelas->nama_kelas,
                    'rekap' => $hasil,
                ];
            });

        return response()->json(['data' => $data]);
    }
}
