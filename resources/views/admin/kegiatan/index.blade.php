@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Data Kegiatan</h2>
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif
<a href="{{ route('admin.kegiatan.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-green-700 transition">
    + Tambah Kegiatan
</a>

<div class="bg-white shadow rounded overflow-x-auto">
<table class="min-w-full border border-gray-200">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-4 py-2 border">No</th>
            <th class="px-4 py-2 border">Kode Kegiatan</th>
            <th class="px-4 py-2 border">Nama Kegiatan</th>
            <th class="px-4 py-2 border">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($kegiatans as $index => $k)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border text-center">
                {{ $index + 1 }}
            </td>
            <td class="px-4 py-2 border">
                {{ $k->kodekegiatan }}
            </td>
            <td class="px-4 py-2 border">
                {{ $k->namakegiatan }}
            </td>
            <td class="px-4 py-2 border text-center space-x-1">

                <!-- EDIT -->
                <a href="{{ route('admin.kegiatan.edit', $k->idkegiatan) }}"
                   class="inline-flex items-center px-3 py-1 text-sm font-medium
                          text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                    Edit
                </a>

                <!-- HAPUS -->
                <form action="{{ route('admin.kegiatan.destroy', $k->idkegiatan) }}"
                      method="POST"
                      class="inline-block"
                      onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-3 py-1 text-sm font-medium
                               text-white bg-red-600 rounded hover:bg-red-700 transition">
                        Hapus
                    </button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center py-4 text-gray-500">
                Data kegiatan belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
