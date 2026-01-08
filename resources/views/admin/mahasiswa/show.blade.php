@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Detail Mahasiswa</h2>

<div class="bg-white shadow rounded p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- FOTO -->
    <div class="text-center">
        @if($mahasiswa->foto)
            <img src="{{ asset('storage/'.$mahasiswa->foto) }}"
                 class="w-40 h-40 rounded object-cover mx-auto border">
        @else
            <div class="w-40 h-40 flex items-center justify-center border mx-auto text-gray-400">
                Tidak ada foto
            </div>
        @endif
    </div>

    <!-- DATA MAHASISWA -->
    <div class="md:col-span-2">
        <table class="w-full">
            <tr>
                <td class="py-1 font-semibold w-48">NIM</td>
                <td>: {{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Nama</td>
                <td>: {{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Prodi</td>
                <td>: {{ $mahasiswa->prodi }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Jenis Kelamin</td>
                <td>: {{ $mahasiswa->jeniskelamin }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Agama</td>
                <td>: {{ $mahasiswa->agama }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Tempat, Tgl Lahir</td>
                <td>: {{ $mahasiswa->tempatlahir }}, {{ $mahasiswa->tanggallahir }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Alamat</td>
                <td>: {{ $mahasiswa->alamat }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">No HP</td>
                <td>: {{ $mahasiswa->nohp }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Email</td>
                <td>: {{ $mahasiswa->email }}</td>
            </tr>
        </table>
    </div>
</div>

<!-- DATA ORANG TUA -->
<div class="bg-white shadow rounded p-6 mt-6">
    <h3 class="text-lg font-semibold mb-4">Data Orang Tua</h3>

    <table class="w-full">
        <tr>
            <td class="py-1 font-semibold w-48">Nama Ayah</td>
            <td>: {{ $mahasiswa->namaayah }}</td>
        </tr>
        <tr>
            <td class="py-1 font-semibold">Pekerjaan Ayah</td>
            <td>: {{ $mahasiswa->pekerjaanayah }}</td>
        </tr>
        <tr>
            <td class="py-1 font-semibold">Penghasilan Ayah</td>
            <td>: {{ $mahasiswa->penghasilanayah }}</td>
        </tr>
        <tr>
            <td class="py-1 font-semibold">Nama Ibu</td>
            <td>: {{ $mahasiswa->namaibu }}</td>
        </tr>
        <tr>
            <td class="py-1 font-semibold">Pekerjaan Ibu</td>
            <td>: {{ $mahasiswa->pekerjaanibu }}</td>
        </tr>
        <tr>
            <td class="py-1 font-semibold">Penghasilan Ibu</td>
            <td>: {{ $mahasiswa->penghasilanibu }}</td>
        </tr>
    </table>
</div>

<!-- BUTTON -->
<div class="mt-6 flex gap-2">
    <button type="button"
        onclick="window.location='{{ route('admin.mahasiswa.edit', $mahasiswa->id) }}'"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Edit
    </button>

    <button type="button"
        onclick="window.location='{{ route('admin.mahasiswa') }}'"
        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
        Kembali
    </button>
</div>
@endsection
