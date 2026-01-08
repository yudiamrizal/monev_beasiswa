@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Evaluasi Mahasiswa</h2>

@if(session('success'))
<div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="bg-white shadow rounded overflow-x-auto">
<table class="min-w-full border">
<thead class="bg-gray-100">
<tr>
    <th class="border px-4 py-2">Mahasiswa</th>
    <th class="border px-4 py-2 text-center">Monitoring</th>
    <th class="border px-4 py-2 text-center">Kegiatan yang diikuti</th>
    <th class="border px-4 py-2 text-center">Keaktifan</th>
    <th class="border px-4 py-2">Periode Akademik</th>
    <th class="border px-4 py-2 text-center">Aksi</th>
</tr>
</thead>
<tbody>
@foreach($mahasiswas as $mhs)
@php
    $totalValidasi = \App\Models\Validasi::where('nim', $mhs->nim)->count();
    $diterima = \App\Models\Validasi::where('nim', $mhs->nim)
        ->where('status', 'Diterima')
        ->count();
    $persentase = $totalValidasi > 0 ? round(($diterima / $totalValidasi) * 100) : 0;
@endphp

<tr>
    <!-- Mahasiswa -->
    <td class="border px-4 py-2 flex items-center space-x-3">
        <img src="{{ asset('storage/'.$mhs->foto) }}"
             class="w-10 h-10 rounded-full object-cover">
        <div>
            <div class="font-semibold">{{ $mhs->nama }}</div>
            <div class="text-sm text-gray-600">{{ $mhs->nim }} - {{ $mhs->prodi }}</div>
        </div>
    </td>

    <td class="border px-4 py-2">
    @forelse($mhs->validasi as $v)
        <div class="text-sm mb-1">
            <div class="font-semibold">
                {{ $v->monitoring->kegiatan->namakegiatan ?? '-' }}
            </div>
            <div class="
                {{ $v->status === 'Diterima' ? 'text-green-600' :
                   ($v->status === 'Ditolak' ? 'text-red-600' : 'text-yellow-600') }}
            ">
                {{ $v->status }}
            </div>
        </div>
    @empty
        <span class="text-gray-500">Belum ada kegiatan</span>
    @endforelse
</td>


    <!-- Monitoring -->
   <td class="border px-4 py-2 text-center">
    {{ $totalValidasi }}
</td>


    <!-- Keaktifan -->
    <td class="border px-4 py-2 text-center">
        <span class="{{ $persentase >= 75 ? 'text-green-600' : 'text-red-600' }}">
            {{ $persentase }}%
        </span>
    </td>

    <!-- Periode -->
    <td class="border px-4 py-2">
        <form action="{{ route('admin.evaluasi.generate') }}" method="POST">
        @csrf
        <input type="hidden" name="nim" value="{{ $mhs->nim }}">

        <select name="idperiode" class="border rounded px-2 py-1 w-full">
            @foreach($periodes as $p)
                <option value="{{ $p->idperiode }}"
                    {{ $periodeSelanjutnya && $p->idperiode == $periodeSelanjutnya->idperiode ? 'selected' : '' }}>
                    {{ $p->tahunperiode }} {{ $p->semester }}
                </option>
            @endforeach
        </select>
    </td>

    <!-- Aksi -->
    <td class="border px-4 py-2 text-center">
        <button type="submit"
            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
            Generate Status Beasiswa
        </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>
@endsection
