@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Data Kegiatan Monitoring</h2>
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.monitoring.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-green-700">
    + Tambah Monitoring
</a>

<div class="bg-white shadow rounded overflow-x-auto">
<table class="min-w-full border">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-4 py-2 border text-center">No</th>
            <th class="px-4 py-2 border">Kegiatan</th>
            <th class="px-4 py-2 border">Periode</th>
            <th class="px-4 py-2 border">Tanggal</th>
            <th class="px-4 py-2 border">Jam</th>
            <th class="px-4 py-2 border text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($monitorings as $index => $m)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border text-center">{{ $index + 1 }}</td>

            <td class="px-4 py-2 border">
                {{ $m->kegiatan->namakegiatan ?? '-' }}
            </td>

            <td class="px-4 py-2 border">
                {{ $m->periode->tahunperiode ?? '' }} {{ $m->periode->semester ?? '' }}
            </td>

            <td class="px-4 py-2 border">
                {{ $m->tanggalmulai }} s/d {{ $m->tanggalselesai }}
            </td>

            <td class="px-4 py-2 border">
                {{ $m->jammulai }} - {{ $m->jamselesai }}
            </td>

            <td class="px-4 py-2 border text-center space-x-1">

              <!-- Tambah Peserta -->
            <a href="{{ route('admin.monitoring.peserta', $m->idmonitoring) }}"
   class="bg-purple-600 text-white px-3 py-1 rounded text-sm hover:bg-purple-700">
    Peserta
</a>

    <!-- Edit -->

    <a href="{{ route('admin.monitoring.edit', $m->idmonitoring) }}"
       class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
        Edit
    </a>

    <!-- Hapus -->
    <form action="{{ route('admin.monitoring.destroy', $m->idmonitoring) }}"
          method="POST"
          class="inline"
          onsubmit="return confirm('Yakin ingin menghapus data monitoring ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
            Hapus
        </button>
    </form>

</td>

        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center py-6 text-gray-500">
                Data monitoring belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
