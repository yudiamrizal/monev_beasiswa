@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Mahasiswa</h1>

<h1 class="text-2xl font-bold mb-2">
    Selamat datang, {{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})
</h1>


<!-- FILTER PERIODE -->
<form method="GET" class="mb-6">
    <label class="block mb-2 font-semibold">Periode Akademik</label>
    <select name="periode" onchange="this.form.submit()"
        class="border rounded px-3 py-2">

    @foreach($periodes as $p)
        <option value="{{ $p->idperiode }}"
            {{ $periodeAktif == $p->idperiode ? 'selected' : '' }}>
            {{ $p->tahunperiode }} - {{ $p->semester }}
        </option>
    @endforeach

</select>

</form>

<!-- INFO CARD -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- STATUS MAHASISWA -->
    <div class="bg-white p-4 rounded shadow mb-4">
    <h3 class="font-semibold text-lg mb-1">Status Mahasiswa</h3>

    @if ($statusMahasiswa)
        <span class="px-3 py-1 rounded text-white
            {{ $statusMahasiswa->statusbeasiswa === 'Aktif' ? 'bg-green-600' : 'bg-gray-500' }}">
            {{ $statusMahasiswa->statusbeasiswa }}
        </span>
    @else
        <span class="px-3 py-1 rounded bg-red-500 text-white">
            Belum ada status
        </span>
    @endif
</div>


    <!-- JUMLAH KEGIATAN -->
    <div class="bg-white rounded shadow p-4">
    <h3 class="text-sm text-gray-500">Jumlah Kegiatan Diikuti</h3>
    <p class="text-3xl font-bold text-indigo-600">
        {{ $jumlahKegiatan }}
    </p>
</div>


</div>
@endsection
