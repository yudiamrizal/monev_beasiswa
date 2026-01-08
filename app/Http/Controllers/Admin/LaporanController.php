<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Data untuk combobox
        $prodis = Mahasiswa::select('prodi')
            ->distinct()
            ->orderBy('prodi')
            ->pluck('prodi');

        $jenisKelamins = Mahasiswa::select('jeniskelamin')
            ->distinct()
            ->pluck('jeniskelamin');

        // Filter
        $query = Mahasiswa::query();

        if ($request->prodi && $request->prodi != 'semua') {
            $query->where('prodi', $request->prodi);
        }

        if ($request->jeniskelamin && $request->jeniskelamin != 'semua') {
            $query->where('jeniskelamin', $request->jeniskelamin);
        }

        $mahasiswas = $query->orderBy('nama')->get();

        return view('admin.laporan', compact(
            'prodis',
            'jenisKelamins',
            'mahasiswas'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->prodi && $request->prodi != 'semua') {
            $query->where('prodi', $request->prodi);
        }

        if ($request->jeniskelamin && $request->jeniskelamin != 'semua') {
            $query->where('jeniskelamin', $request->jeniskelamin);
        }

        $mahasiswas = $query->orderBy('nama')->get();

        $pdf = PDF::loadView('admin.laporan_pdf', compact('mahasiswas'));

        return $pdf->download('laporan-mahasiswa.pdf');
    }
}
