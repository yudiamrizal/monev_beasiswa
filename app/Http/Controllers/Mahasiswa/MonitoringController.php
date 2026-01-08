<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Validasi;
use App\Models\PeriodeAkademik;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa; // mahasiswa login

        // Ambil semua periode akademik
        $periodes = PeriodeAkademik::orderByDesc('tahunperiode')->get();

           $kodeperiode = $request->get('periode'); // bisa null jika "Semua Periode"

        // Periode yang dipilih dari filter
        //$kodeperiode = $request->get('periode') ?? ($periodes->first()->kodeperiode ?? null);

        // Ambil validasi mahasiswa sesuai periode
        $monitorings = Validasi::with('monitoring.kegiatan')
            ->where('nim', $mahasiswa->nim)
            ->whereHas('monitoring', function($q) use ($kodeperiode) {
                if ($kodeperiode) {
                    $q->where('kodeperiode', $kodeperiode); // filter melalui monitoring
                }
            })
            ->get();

        return view('mahasiswa.monitoring', compact('monitorings', 'periodes', 'kodeperiode'));
    }

    public function simpan(Request $request, $id)
{
    $validasi = Validasi::findOrFail($id);

    $request->validate([
        'dokumen' => 'required|file|mimes:pdf,doc,docx|max:10240', // batas 10MB, sesuaikan
    ]);

    // Simpan file ke storage/public/dokumen
    $filePath = $request->file('dokumen')->store('dokumen', 'public');

    // Update record validasi
    $validasi->dokumen = $filePath;
    $validasi->save();

    return redirect()->back()->with('success', 'Dokumen berhasil disimpan!');
}

}
