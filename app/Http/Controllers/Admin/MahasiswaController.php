<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MahasiswasImport;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan list Mahasiswa dengan search & pagination
     */
    public function index(Request $request)
{
    $query = \App\Models\Mahasiswa::query();

    // Search
    if ($request->search) {
        $query->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('nim', 'like', '%' . $request->search . '%');
    }

    $mahasiswas = $query->orderBy('id', 'desc')->paginate(10);

    return view('admin.mahasiswa.index', compact('mahasiswas'));
}


    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    Excel::import(new MahasiswasImport, $request->file('file'));

    return redirect()->route('admin.mahasiswa')->with('success', 'Data Mahasiswa berhasil diimport');
}
/**
     * Tampilkan detail mahasiswa
     */
public function show(Mahasiswa $mahasiswa)
{
    return view('admin.mahasiswa.show', compact('mahasiswa'));
}


    /**
     * Tampilkan form tambah Mahasiswa
     */
    public function create()
    {
        $genders = ['Laki-laki', 'Perempuan'];
        $prodis = ['D3 - Teknik Informatika', 'D4 - Rekayasa Perangkat Lunak', 'D4 - Keamanan Sistem Informasi']; // sesuaikan dengan prodi
        $agamAs = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

        return view('admin.mahasiswa.create', compact('genders', 'prodis', 'agamAs'));
    }

    /**
     * Simpan Mahasiswa baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required|string|max:255',
            'prodi' => 'required',
            'jeniskelamin' => 'required',
            'nik' => 'nullable|string|max:20',
            'agama' => 'required',
            'tempatlahir' => 'required|string|max:255',
            'tanggallahir' => 'required|date',
            'alamat' => 'required|string',
            'nohp' => 'required|string|max:20',
            'email' => 'required|email|unique:users',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'namaayah' => 'required|string|max:255',
            'pekerjaanayah' => 'required|string|max:255',
            'penghasilanayah' => 'required|string|max:50',
            'namaibu' => 'required|string|max:255',
            'pekerjaanibu' => 'required|string|max:255',
            'penghasilanibu' => 'required|string|max:50',
        ]);

        // Buat akun User otomatis
        $user = User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['nim']), // default password = NIM
            'role' => 'mahasiswa',
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_mahasiswa', 'public');
        }

        $validated['user_id'] = $user->id;

        Mahasiswa::create($validated);

        return redirect()->route('admin.mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit Mahasiswa
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $genders = ['Laki-laki', 'Perempuan'];
         $prodis = ['D3 - Teknik Informatika', 'D4 - Rekayasa Perangkat Lunak', 'D4 - Keamanan Sistem Informasi']; // sesuaikan dengan prodi
        $agamAs = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

        return view('admin.mahasiswa.edit', compact('mahasiswa', 'genders', 'prodis', 'agamAs'));
    }

    /**
     * Update Mahasiswa
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:255',
            'prodi' => 'required',
            'jeniskelamin' => 'required',
            'nik' => 'nullable|string|max:20',
            'agama' => 'required',
            'tempatlahir' => 'required|string|max:255',
            'tanggallahir' => 'required|date',
            'alamat' => 'required|string',
            'nohp' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $mahasiswa->user_id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'namaayah' => 'required|string|max:255',
            'pekerjaanayah' => 'required|string|max:255',
            'penghasilanayah' => 'required|string|max:50',
            'namaibu' => 'required|string|max:255',
            'pekerjaanibu' => 'required|string|max:255',
            'penghasilanibu' => 'required|string|max:50',
        ]);

        // Upload foto baru
        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_mahasiswa', 'public');
        }

        $mahasiswa->update($validated);

        // Update User terkait
        if ($mahasiswa->user_id) {
            $mahasiswa->user->update([
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()->route('admin.mahasiswa')->with('success', 'Data Mahasiswa berhasil diperbarui');
    }

    /**
     * Hapus Mahasiswa
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Hapus foto
        if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        // Hapus user terkait
        if ($mahasiswa->user_id) {
            $mahasiswa->user->delete();
        }

        $mahasiswa->delete();

        return back()->with('success', 'Mahasiswa berhasil dihapus');
    }
}
