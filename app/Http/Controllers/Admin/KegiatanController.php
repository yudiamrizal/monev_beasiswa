<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = DB::table('kegiatan')->get();
        return view('admin.kegiatan.index', compact('kegiatans'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kodekegiatan' => 'required|unique:kegiatan,kodekegiatan',
            'namakegiatan' => 'required',
        ]);

        DB::table('kegiatan')->insert([
            'kodekegiatan' => $request->kodekegiatan,
            'namakegiatan' => $request->namakegiatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kegiatan')
            ->with('success', 'Kegiatan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kegiatan = DB::table('kegiatan')
            ->where('idkegiatan', $id)
            ->first();

        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kodekegiatan' => 'required|unique:kegiatan,kodekegiatan,' . $id . ',idkegiatan',
            'namakegiatan' => 'required',
        ]);

        DB::table('kegiatan')
            ->where('idkegiatan', $id)
            ->update([
                'kodekegiatan' => $request->kodekegiatan,
                'namakegiatan' => $request->namakegiatan,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.kegiatan')
            ->with('success', 'Kegiatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('kegiatan')
            ->where('idkegiatan', $id)
            ->delete();

        return redirect()->route('admin.kegiatan')
            ->with('success', 'Kegiatan berhasil dihapus');
    }
}
