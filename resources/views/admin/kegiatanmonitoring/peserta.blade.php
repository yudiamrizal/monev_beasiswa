@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded p-6 mt-6">
<h2 class="text-xl font-semibold mb-4">
    Peserta Monitoring – {{ $monitoring->kegiatan->namakegiatan }}
</h2>
<p>Periode: {{ $monitoring->periode->tahunperiode }}</p>
<p>Tanggal: {{ $monitoring->tanggalmulai }} - {{ $monitoring->tanggalselesai }}</p>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.monitoring.peserta.store', $monitoring->idmonitoring) }}">
    @csrf
    <select name="nim" class="border rounded w-full mb-2">
        <option value="">-- Pilih Mahasiswa --</option>
        @foreach($mahasiswas as $mhs)
            <option value="{{ $mhs->nim }}">
                {{ $mhs->nim }} - {{ $mhs->nama }}
            </option>
        @endforeach
    </select>

    <input type="file" name="dokumen" class="mb-2">

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Tambah Peserta
    </button>
</form>
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="mt-6 w-full border">
<thead>
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Status</th>
    <th>Dokumen</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
@foreach($pesertas as $p)
<tr class="hover:bg-gray-50">

    <td class="border px-2 py-1">{{ $p->nim }}</td>
    <td class="border px-2 py-1">{{ $p->mahasiswa->nama }}</td>
    <td class="border px-2 py-1">{{ ucfirst($p->status) }}</td>

    <td class="border px-2 py-1">
        @if($p->dokumen && file_exists(storage_path('app/public/' . $p->dokumen)))
            <a href="{{ asset('storage/'.$p->dokumen) }}"
               target="_blank"
               class="text-blue-600 underline">
                Lihat
            </a>
        @else
            -
        @endif
    </td>

    <!-- AKSI -->
    <td class="border px-2 py-1 text-center">
        <form
            action="{{ route('admin.monitoring.peserta.destroy', [$monitoring->idmonitoring, $p->idvalidasi]) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
            class="inline"
        >
            @csrf
            @method('DELETE')

            <button
                class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                Hapus
            </button>
        </form>
    </td>

</tr>
@endforeach
</tbody>

</table>
@endsection