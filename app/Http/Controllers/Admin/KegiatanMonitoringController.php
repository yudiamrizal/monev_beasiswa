<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\Kegiatan;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Mahasiswa;
use App\Models\Validasi;

class KegiatanMonitoringController extends Controller
{
    public function index()
    {
        $monitorings = Monitoring::with(['kegiatan', 'periode'])
            ->orderByDesc('idmonitoring')
            ->get();

        return view('admin.kegiatanmonitoring.index', compact('monitorings'));
    }

    public function create()
    {
        $kegiatans = Kegiatan::orderBy('namakegiatan')->get();
        $periodes  = PeriodeAkademik::orderBy('tahunperiode')->get();

        return view('admin.kegiatanmonitoring.create', compact('kegiatans', 'periodes'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'kodekegiatan' => [
            'required',
            Rule::unique('monitoring')
                ->where('kodeperiode', $request->kodeperiode),
        ],
        'kodeperiode' => 'required',
        'tanggalmulai' => 'required|date',
        'tanggalselesai' => 'required|date|after_or_equal:tanggalmulai',
        'jammulai' => 'required',
        'jamselesai' => 'required',
        'keterangan' => 'nullable',
    ], [
        'kodekegiatan.unique' =>
            'Monitoring untuk kegiatan dan periode ini sudah ada.',
    ]);

    Monitoring::create($validated);

    return redirect()->route('admin.monitoring.daftar')
        ->with('success', 'Monitoring berhasil ditambahkan');
}

    public function edit(Monitoring $monitoring)
    {
        $kegiatans = Kegiatan::orderBy('namakegiatan')->get();
        $periodes  = PeriodeAkademik::orderBy('tahunperiode')->get();

        return view('admin.kegiatanmonitoring.edit', compact(
            'monitoring', 'kegiatans', 'periodes'
        ));
    }

   public function update(Request $request, Monitoring $monitoring)
{
    $validated = $request->validate([
        'kodekegiatan' => [
            'required',
            Rule::unique('monitoring')
                ->where('kodeperiode', $request->kodeperiode)
                ->ignore($monitoring->idmonitoring, 'idmonitoring'),
        ],
        'kodeperiode' => 'required',
        'tanggalmulai' => 'required|date',
        'tanggalselesai' => 'required|date|after_or_equal:tanggalmulai',
        'jammulai' => 'required',
        'jamselesai' => 'required',
        'keterangan' => 'nullable',
    ], [
        'kodekegiatan.unique' =>
            'Monitoring untuk kegiatan dan periode ini sudah ada.',
    ]);

    $monitoring->update($validated);

    return redirect()->route('admin.monitoring.daftar')
        ->with('success', 'Monitoring berhasil diperbarui');
}

    public function destroy(Monitoring $monitoring)
{
    $monitoring->delete();

    return redirect()->route('admin.monitoring.daftar')
        ->with('success', 'Monitoring berhasil dihapus');
}

public function peserta(Monitoring $monitoring)
{
    $mahasiswas = Mahasiswa::orderBy('nama')->get();

    $pesertas = Validasi::with('mahasiswa')
        ->where('idmonitoring', $monitoring->idmonitoring)
        ->get();

    return view('admin.kegiatanmonitoring.peserta', compact(
        'monitoring',
        'mahasiswas',
        'pesertas'
    ));
}

public function storePeserta(Request $request, Monitoring $monitoring)
{
    $request->validate([
        'nim' => 'required|exists:mahasiswas,nim',
        'dokumen' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
    ]);

    // Cegah mahasiswa ganda
    $cek = Validasi::where('idmonitoring', $monitoring->idmonitoring)
        ->where('nim', $request->nim)
        ->exists();

    if ($cek) {
        return back()->withErrors(['nim' => 'Mahasiswa sudah terdaftar']);
    }

    $filePath = null;
    if ($request->hasFile('dokumen')) {
        $filePath = $request->file('dokumen')
            ->store('dokumen-monitoring', 'public');
    }

    Validasi::create([
        'idmonitoring' => $monitoring->idmonitoring,
        'nim' => $request->nim,
        'dokumen' => $filePath,
        'status' => 'Diproses',
        'catatan' => null
    ]);

    return back()->with('success', 'Peserta berhasil ditambahkan');
}

public function destroyPeserta($monitoringId, $pesertaId)
{
    $peserta = Validasi::where('idvalidasi', $pesertaId)
        ->where('idmonitoring', $monitoringId)
        ->firstOrFail();

    // Hapus file dokumen jika ada
    if ($peserta->dokumen && Storage::disk('public')->exists($peserta->dokumen)) {
        Storage::disk('public')->delete($peserta->dokumen);
    }

    $peserta->delete();

    return redirect()
        ->back()
        ->with('success', 'Peserta monitoring berhasil dihapus');
}

public function detailValidasi($id)
{
    $validasi = Validasi::with([
        'mahasiswa',
        'monitoring.kegiatan',
        'monitoring.periode'
    ])->findOrFail($id);

    return view('admin.validasimonitoring.detail', compact('validasi'));
}


public function validasi()
{
    $validasis = Validasi::with([
        'mahasiswa',
        'monitoring.kegiatan',
        'monitoring.periode'
    ])->paginate(10);

    return view('admin.validasimonitoring.index', compact('validasis'));
}

public function updateValidasi(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Diterima,Ditolak',
        'catatan' => 'nullable|string'
    ]);

    $validasi = Validasi::findOrFail($id);

    $validasi->update([
        'status'   => $request->status,
        'catatan' => $request->catatan
    ]);

    return redirect()
        ->route('admin.monitoring.validasi')
        ->with('success', 'Validasi berhasil disimpan');
}


}
