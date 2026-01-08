<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswasImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Cegah NIM duplikat
        if (Mahasiswa::where('nim', $row['nim'])->exists()) {
            return null;
        }

        // Buat user mahasiswa
        $user = User::create([
            'name' => $row['nama'],
            'email' => $row['email'],
            'password' => Hash::make($row['nim']),
            'role' => 'mahasiswa',
        ]);

        return new Mahasiswa([
            'user_id' => $user->id,
            'nim' => $row['nim'],
            'nama' => $row['nama'],
            'prodi' => $row['prodi'],
            'jeniskelamin' => $row['jeniskelamin'],
            'nik' => $row['nik'] ?? null,
            'agama' => $row['agama'],
            'tempatlahir' => $row['tempatlahir'],
            'tanggallahir' => $row['tanggallahir'],
            'alamat' => $row['alamat'],
            'nohp' => $row['nohp'],
            'email' => $row['email'],

            'namaayah' => $row['namaayah'],
            'pekerjaanayah' => $row['pekerjaanayah'],
            'penghasilanayah' => $row['penghasilanayah'],
            'namaibu' => $row['namaibu'],
            'pekerjaanibu' => $row['pekerjaanibu'],
            'penghasilanibu' => $row['penghasilanibu'],
        ]);
    }
}
