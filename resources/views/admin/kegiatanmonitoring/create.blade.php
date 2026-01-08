@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Tambah Kegiatan Monitoring</h2>

<form action="{{ route('admin.monitoring.store') }}" method="POST"
      class="bg-white p-6 rounded shadow space-y-4">
@csrf
@if ($errors->any())
<div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Kegiatan -->
<div>
    <label class="font-medium">Kegiatan</label>
    <select name="kodekegiatan" class="w-full border rounded px-3 py-2">
        @foreach($kegiatans as $k)
            <option value="{{ $k->kodekegiatan }}">
                {{ $k->namakegiatan }}
            </option>
        @endforeach
    </select>
</div>

<!-- Periode -->
<div>
    <label class="font-medium">Periode Monitoring</label>
    <select name="kodeperiode" class="w-full border rounded px-3 py-2">
        @foreach($periodes as $p)
            <option value="{{ $p->kodeperiode }}">
                {{ $p->tahunperiode }} {{ $p->semester }}
            </option>
        @endforeach
    </select>
</div>

<!-- Tanggal -->
<div class="grid grid-cols-2 gap-4">
    <div>
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggalmulai" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggalselesai" class="w-full border rounded px-3 py-2">
    </div>
</div>

<!-- Jam -->
<div class="grid grid-cols-2 gap-4">
    <div>
        <label>Jam Mulai</label>
        <input type="time" name="jammulai" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label>Jam Selesai</label>
        <input type="time" name="jamselesai" class="w-full border rounded px-3 py-2">
    </div>
</div>

<div>
    <label>Keterangan</label>
    <textarea name="keterangan" class="w-full border rounded px-3 py-2"></textarea>
</div>

<button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
    Simpan
</button>

</form>
@endsection
