<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StatusSemester;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;

class StatusSemesterController extends Controller
{
    // LIST DATA
    public function index()
    {
        $data = StatusSemester::with(['mahasiswa', 'periode'])
            ->orderByDesc('idsemester')
            ->paginate(10);

        return view('admin.statussemester.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $periodes   = PeriodeAkademik::orderBy('tahunperiode')->get();

        return view('admin.statussemester.create', compact(
            'mahasiswas',
            'periodes'
        ));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|exists:mahasiswas,nim',
            'idperiode' => 'required|exists:periodeakademik,idperiode',
            'statusbeasiswa' => 'required|in:aktif,nonaktif,dicabut,selesai'
        ]);

        StatusSemester::create($request->all());

        return redirect()
            ->route('admin.statussemester.index')
            ->with('success', 'Status semester berhasil ditambahkan');
    }
}
