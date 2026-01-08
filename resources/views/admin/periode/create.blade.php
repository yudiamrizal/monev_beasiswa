@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Tambah Periode Akademik</h2>

<form action="{{ route('admin.periode.store') }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-xl">
    @csrf

    <div class="mb-4">
        <label class="block mb-1">Kode Periode</label>
        <input type="text" name="kodeperiode"
               class="border rounded w-full px-3 py-2" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Tahun Periode</label>
        <select name="tahunperiode" class="border rounded w-full px-3 py-2" required>
            @for($i = date('Y')-3; $i <= date('Y')+3; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="mb-6">
        <label class="block mb-1">Semester</label>
        <select name="semester" class="border rounded w-full px-3 py-2" required>
            <option value="">-- Pilih --</option>
            <option>Ganjil</option>
            <option>Genap</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-6 py-2 rounded">
            Simpan
        </button>
        <a href="{{ route('admin.periode') }}"
           class="bg-gray-500 text-white px-6 py-2 rounded">
            Kembali
        </a>
    </div>
</form>
@endsection
