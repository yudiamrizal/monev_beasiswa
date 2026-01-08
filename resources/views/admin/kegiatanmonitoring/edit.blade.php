@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Edit Kegiatan Monitoring</h2>

<form action="{{ route('admin.monitoring.update', $monitoring->idmonitoring) }}"
      method="POST"
      class="bg-white p-6 rounded shadow space-y-4">
@csrf
@method('PUT')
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
            <option value="{{ $k->kodekegiatan }}"
                {{ $monitoring->kodekegiatan == $k->kodekegiatan ? 'selected' : '' }}>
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
            <option value="{{ $p->kodeperiode }}"
                {{ $monitoring->kodeperiode == $p->kodeperiode ? 'selected' : '' }}>
                {{ $p->tahunperiode }} - {{ $p->semester }}
            </option>
        @endforeach
    </select>
</div>

<!-- Tanggal -->
<div class="grid grid-cols-2 gap-4">
    <div>
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggalmulai"
               value="{{ $monitoring->tanggalmulai }}"
               class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggalselesai"
               value="{{ $monitoring->tanggalselesai }}"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<!-- Jam -->
<div class="grid grid-cols-2 gap-4">
    <div>
        <label>Jam Mulai</label>
        <input type="time" name="jammulai"
               value="{{ $monitoring->jammulai }}"
               class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label>Jam Selesai</label>
        <input type="time" name="jamselesai"
               value="{{ $monitoring->jamselesai }}"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<!-- Keterangan -->
<div>
    <label>Keterangan</label>
    <textarea name="keterangan"
              class="w-full border rounded px-3 py-2">{{ $monitoring->keterangan }}</textarea>
</div>

<div class="flex gap-2">
    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Update
    </button>

    <a href="{{ route('admin.monitoring.daftar') }}"
       class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
        Kembali
    </a>
</div>

</form>
@endsection
