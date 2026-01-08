@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Edit Kegiatan</h2>

<form action="{{ route('admin.kegiatan.update', $kegiatan->idkegiatan) }}"
      method="POST" class="bg-white p-6 rounded shadow max-w-xl">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Kode Kegiatan</label>
        <input type="text" name="kodekegiatan"
               value="{{ $kegiatan->kodekegiatan }}"
               class="border rounded w-full px-3 py-2" required>
    </div>

    <div class="mb-6">
        <label class="block mb-1">Nama Kegiatan</label>
        <input type="text" name="namakegiatan"
               value="{{ $kegiatan->namakegiatan }}"
               class="border rounded w-full px-3 py-2" required>
    </div>

    <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-6 py-2 rounded">
            Update
        </button>
        <a href="{{ route('admin.kegiatan') }}"
           class="bg-gray-500 text-white px-6 py-2 rounded">
            Kembali
        </a>
    </div>
</form>
@endsection
