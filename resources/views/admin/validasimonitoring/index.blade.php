@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Validasi Kegiatan Monitoring</h2>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded overflow-x-auto">
    <table class="min-w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border text-center">No</th>
                <th class="px-4 py-2 border">NIM</th>
                <th class="px-4 py-2 border">Nama</th>
                <th class="px-4 py-2 border">Kegiatan</th>
                <th class="px-4 py-2 border text-center">Status</th>
                <th class="px-4 py-2 border text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($validasis as $i => $v)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center">
                    {{ $validasis->firstItem() + $i }}
                </td>
                <td class="px-4 py-2 border">{{ $v->mahasiswa->nim }}</td>
                <td class="px-4 py-2 border">{{ $v->mahasiswa->nama }}</td>
                <td class="px-4 py-2 border">
                    {{ $v->monitoring->kegiatan->namakegiatan ?? '-' }}
                </td>
                <td class="px-4 py-2 border text-center">
                    <span class="px-2 py-1 rounded text-sm
                        {{ $v->status == 'valid' ? 'bg-green-100 text-green-700' :
                           ($v->status == 'ditolak' ? 'bg-red-100 text-red-700' :
                           'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($v->status) }}
                    </span>
                </td>
                <td class="px-4 py-2 border text-center">
                    <a href="{{ route('admin.monitoring.validasi.detail', $v->idvalidasi) }}"
                       class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                        Validasi Dokumen
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-6 text-gray-500">
                    Data validasi belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $validasis->links() }}
</div>
@endsection
