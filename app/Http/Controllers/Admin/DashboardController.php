<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\StatusSemester;
use App\Models\Validasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =========================
        // 1. LIST PERIODE AKADEMIK
        // =========================
        $periodes = PeriodeAkademik::orderBy('tahunperiode', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        // =========================
        // 2. PERIODE AKTIF (DEFAULT)
        // =========================
        $periodeAktif = $request->periode
            ? PeriodeAkademik::find($request->periode)
            : $periodes->first();

        // =========================
        // 3. TOTAL MAHASISWA
        // =========================
        $totalMahasiswa = Mahasiswa::count();

        // =========================
        // 4. STATUS BEASISWA PER PERIODE
        // =========================
        $statusBeasiswa = StatusSemester::select(
                'statusbeasiswa',
                DB::raw('COUNT(*) as total')
            )
            ->where('idperiode', $periodeAktif->idperiode)
            ->groupBy('statusbeasiswa')
            ->get();

        // =========================
        // 5. MAHASISWA PER PRODI
        // =========================
        $mahasiswaPerProdi = Mahasiswa::select(
                'prodi',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('prodi')
            ->get();

        // =========================
        // 6. PESERTA KEGIATAN PER KEGIATAN
        // =========================
        $pesertaKegiatan = Validasi::select(
                'kegiatan.namakegiatan',
                DB::raw('COUNT(validasi.idvalidasi) as total')
            )
            ->join('monitoring', 'validasi.idmonitoring', '=', 'monitoring.idmonitoring')
            ->join('kegiatan', 'monitoring.kodekegiatan', '=', 'kegiatan.kodekegiatan')
            ->where('monitoring.kodeperiode', $periodeAktif->kodeperiode)
            ->groupBy('kegiatan.namakegiatan')
            ->get();

        return view('admin.dashboard', compact(
            'periodes',
            'periodeAktif',
            'totalMahasiswa',
            'statusBeasiswa',
            'mahasiswaPerProdi',
            'pesertaKegiatan'
        ));
    }
}
