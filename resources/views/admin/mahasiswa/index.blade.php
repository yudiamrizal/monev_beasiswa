@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Data Mahasiswa</h2>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<!-- ================= ALPINE WRAPPER ================= -->
<div x-data="{ openImport: false }">

    <!-- Search & Action -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-3">

        <!-- Search -->
        <form action="{{ route('admin.mahasiswa') }}" method="GET"
              class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari Nama atau NIM"
                   class="border border-gray-300 rounded px-3 py-2 w-full md:w-64 focus:ring focus:ring-blue-200">

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Cari
            </button>
        </form>

        <!-- Action Buttons -->
        <div class="flex gap-2">
            <a href="{{ route('admin.mahasiswa.create') }}"
               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                + Tambah Mahasiswa
            </a>

            <button type="button"
                    @click="openImport = true"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                Import Excel
            </button>
        </div>
    </div>

    <!-- ================= MODAL IMPORT ================= -->
    <div x-show="openImport"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

        <div class="bg-white w-full max-w-md rounded shadow-lg p-6"
             @click.outside="openImport = false">

            <h3 class="text-lg font-semibold mb-4">
                Import Excel Mahasiswa
            </h3>

            <form action="{{ route('admin.mahasiswa.import') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <input type="file"
                       name="file"
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 mb-3">

                <p class="text-sm text-gray-500 mb-4">
                    Format file: .xlsx / .xls / .csv
                </p>

                <div class="flex justify-end gap-2">
                    <button type="button"
                            @click="openImport = false"
                            class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">
                        Batal
                    </button>

                    <button type="submit"
                            class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                        Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Foto</th>
                    <th class="px-4 py-2 border">NIM</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Prodi</th>
                    <th class="px-4 py-2 border">JK</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($mahasiswas as $index => $m)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center">
                        {{ $mahasiswas->firstItem() + $index }}
                    </td>

                    <td class="px-4 py-2 border text-center">
                        @if($m->foto)
                            <img src="{{ asset('storage/'.$m->foto) }}"
                                 class="w-10 h-10 rounded-full mx-auto object-cover">
                        @else
                            -
                        @endif
                    </td>

                    <td class="px-4 py-2 border">{{ $m->nim }}</td>
                    <td class="px-4 py-2 border">{{ $m->nama }}</td>
                    <td class="px-4 py-2 border">{{ $m->prodi }}</td>
                    <td class="px-4 py-2 border">{{ $m->jeniskelamin }}</td>
                    <td class="px-4 py-2 border">{{ $m->email }}</td>

                    <td class="px-4 py-2 border text-center space-x-1">
                        <a href="{{ route('admin.mahasiswa.show', $m->id) }}"
                           class="bg-gray-600 text-white px-2 py-1 rounded text-sm hover:bg-gray-700">
                            Detail
                        </a>

                        <a href="{{ route('admin.mahasiswa.edit', $m->id) }}"
                           class="bg-blue-600 text-white px-2 py-1 rounded text-sm hover:bg-blue-700">
                            Edit
                        </a>

                        <form action="{{ route('admin.mahasiswa.destroy', $m->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-2 py-1 rounded text-sm hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-gray-500">
                        Data mahasiswa belum tersedia
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $mahasiswas->links() }}
    </div>

</div>
@endsection
