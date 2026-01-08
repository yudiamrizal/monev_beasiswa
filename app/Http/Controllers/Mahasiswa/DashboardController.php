<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeriodeAkademik;
use App\Models\Validasi;
use App\Models\StatusSemester;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        $periodes = PeriodeAkademik::orderByDesc('tahunperiode')->get();

        // Pilih periode aktif
        $periodeAktif = $request->periode ?? ($periodes->first()->idperiode ?? null);

        // Ambil status mahasiswa sesuai periode (gunakan idperiode, bukan kodeperiode)
        $statusMahasiswa = StatusSemester::where('nim', $mahasiswa->nim ?? '')
            ->where('idperiode', $periodeAktif)
            ->first();

        // Jumlah kegiatan yang diikuti mahasiswa di periode yang dipilih
        $jumlahKegiatan = Validasi::where('nim', $mahasiswa->nim ?? '')
            ->whereHas('monitoring', function($q) use ($periodeAktif) {
                $q->where('kodeperiode', $periodeAktif);
            })
            ->count();

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'periodes',
            'periodeAktif',
            'statusMahasiswa',
            'jumlahKegiatan'
        ));
    }
}
