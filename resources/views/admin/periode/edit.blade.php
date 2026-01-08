@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Edit Periode Akademik</h2>

<form action="{{ route('admin.periode.update', $periode->idperiode) }}"
      method="POST" class="bg-white p-6 rounded shadow max-w-xl">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Kode Periode</label>
        <input type="text" name="kodeperiode"
               value="{{ $periode->kodeperiode }}"
               class="border rounded w-full px-3 py-2" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Tahun Periode</label>
        <select name="tahunperiode" class="border rounded w-full px-3 py-2">
            @for($i = date('Y')-3; $i <= date('Y')+3; $i++)
                <option value="{{ $i }}"
                    {{ $periode->tahunperiode == $i ? 'selected' : '' }}>
                    {{ $i }}
                </option>
            @endfor
        </select>
    </div>

    <div class="mb-6">
        <label class="block mb-1">Semester</label>
        <select name="semester" class="border rounded w-full px-3 py-2">
            <option {{ $periode->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
            <option {{ $periode->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-6 py-2 rounded">
            Update
        </button>
        <a href="{{ route('admin.periode') }}"
           class="bg-gray-500 text-white px-6 py-2 rounded">
            Kembali
        </a>
    </div>
</form>
@endsection
