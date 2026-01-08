<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\Validasi;
use App\Models\StatusSemester;

class EvaluasiController extends Controller
{
    /**
     * Halaman Evaluasi Mahasiswa
     */
    public function index()
    {
        // Ambil semua mahasiswa
         $mahasiswas = Mahasiswa::with([
        'validasi.monitoring.kegiatan'
    ])->get();

        // Ambil SEMUA periode (untuk combobox)
        $periodes = PeriodeAkademik::orderBy('tahunperiode', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        // Ambil periode TERBARU (default terpilih)
        $periodeSelanjutnya = PeriodeAkademik::orderBy('tahunperiode', 'desc')
            ->orderBy('semester', 'desc')
            ->first();

        return view('admin.evaluasi.index', compact(
            'mahasiswas',
            'periodes',
            'periodeSelanjutnya'
        ));
    }

    /**
     * Generate Status Beasiswa
     */
    public function generate(Request $request)
    {
        $request->validate([
            'nim'       => 'required|exists:mahasiswas,nim',
            'idperiode' => 'required|exists:periodeakademik,idperiode',
        ]);

        // Hitung keaktifan
        $totalValidasi = Validasi::where('nim', $request->nim)->count();
        $diterima = Validasi::where('nim', $request->nim)
            ->where('status', 'Diterima')
            ->count();

        $persentase = $totalValidasi > 0
            ? ($diterima / $totalValidasi) * 100
            : 0;

        // Minimal 75% agar aktif
        if ($persentase < 75) {
            return back()->with('error', 'Keaktifan mahasiswa kurang dari 75%');
        }

        // Simpan / update status semester
        StatusSemester::updateOrCreate(
            [
                'nim'       => $request->nim,
                'idperiode' => $request->idperiode,
            ],
            [
                'statusbeasiswa' => 'aktif',
            ]
        );

        return back()->with('success', 'Status beasiswa berhasil digenerate');
    }
}
