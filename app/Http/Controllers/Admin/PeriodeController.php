<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = DB::table('periodeakademik')
            ->orderBy('tahunperiode', 'desc')
            ->get();

        return view('admin.periode.index', compact('periodes'));
    }

    public function create()
    {
        return view('admin.periode.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kodeperiode' => 'required|unique:periodeakademik,kodeperiode',
            'tahunperiode' => 'required',
            'semester' => 'required',
        ]);

        DB::table('periodeakademik')->insert([
            'kodeperiode' => $request->kodeperiode,
            'tahunperiode' => $request->tahunperiode,
            'semester' => $request->semester,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.periode')
            ->with('success', 'Periode berhasil ditambahkan');
    }

    public function edit($id)
    {
        $periode = DB::table('periodeakademik')
            ->where('idperiode', $id)
            ->first();

        return view('admin.periode.edit', compact('periode'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kodeperiode' => 'required|unique:periodeakademik,kodeperiode,' . $id . ',idperiode',
            'tahunperiode' => 'required',
            'semester' => 'required',
        ]);

        DB::table('periodeakademik')
            ->where('idperiode', $id)
            ->update([
                'kodeperiode' => $request->kodeperiode,
                'tahunperiode' => $request->tahunperiode,
                'semester' => $request->semester,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.periode')
            ->with('success', 'Periode berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('periodeakademik')
            ->where('idperiode', $id)
            ->delete();

        return redirect()->route('admin.periode')
            ->with('success', 'Periode berhasil dihapus');
    }
}
