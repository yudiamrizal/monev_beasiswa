@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Laporan Daftar Mahasiswa</h1>

<form method="GET" action="{{ route('admin.laporan.mahasiswa') }}"
      class="bg-white p-4 rounded shadow mb-6 flex gap-4 items-end">

    <!-- Program Studi -->
    <div>
        <label class="block font-medium">Program Studi</label>
        <select name="prodi" class="border rounded px-3 py-2">
            <option value="semua">Semua</option>
            @foreach($prodis as $p)
                <option value="{{ $p }}"
                    {{ request('prodi') == $p ? 'selected' : '' }}>
                    {{ $p }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Jenis Kelamin -->
    <div>
        <label class="block font-medium">Jenis Kelamin</label>
        <select name="jeniskelamin" class="border rounded px-3 py-2">
            <option value="semua">Semua</option>
            @foreach($jenisKelamins as $jk)
                <option value="{{ $jk }}"
                    {{ request('jeniskelamin') == $jk ? 'selected' : '' }}>
                    {{ $jk }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Tombol -->
    <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Tampilkan
        </button>

        <a href="{{ route('admin.laporan.mahasiswa.cetak', request()->query()) }}"
           class="bg-red-600 text-white px-4 py-2 rounded">
            Cetak PDF
        </a>
    </div>
</form>

<!-- TABEL -->
<div class="bg-white rounded shadow">
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">NIM</th>
                <th class="border p-2">Nama</th>
                <th class="border p-2">Prodi</th>
                <th class="border p-2">Jenis Kelamin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswas as $m)
                <tr>
                    <td class="border p-2">{{ $m->nim }}</td>
                    <td class="border p-2">{{ $m->nama }}</td>
                    <td class="border p-2">{{ $m->prodi }}</td>
                    <td class="border p-2">{{ $m->jeniskelamin }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center p-4">
                        Data tidak ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
