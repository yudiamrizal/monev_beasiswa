@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Periode Akademik</h2>
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif
<div class="flex justify-between mb-4">
    <a href="{{ route('admin.periode.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        + Tambah Periode
    </a>
</div>

<div class="bg-white shadow rounded overflow-x-auto">
<table class="min-w-full border">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-4 py-2 border">No</th>
            <th class="px-4 py-2 border">Kode Periode</th>
            <th class="px-4 py-2 border">Tahun</th>
            <th class="px-4 py-2 border">Semester</th>
            <th class="px-4 py-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($periodes as $index => $p)
        <tr>
            <td class="px-4 py-2 border text-center">
                {{ $index + 1 }}
            </td>
            <td class="px-4 py-2 border">{{ $p->kodeperiode }}</td>
            <td class="px-4 py-2 border">{{ $p->tahunperiode }}</td>
            <td class="px-4 py-2 border">{{ $p->semester }}</td>
            <td class="px-4 py-2 border text-center space-x-1">
                <a href="{{ route('admin.periode.edit', $p->idperiode) }}"
                   class="bg-blue-600 text-white px-2 py-1 rounded text-sm">
                    Edit
                </a>

                <form action="{{ route('admin.periode.destroy', $p->idperiode) }}"
                      method="POST" class="inline"
                      onsubmit="return confirm('Yakin hapus data?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-2 py-1 rounded text-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center py-4 text-gray-500">
                Data periode belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
