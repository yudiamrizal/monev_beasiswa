@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Detail Validasi Monitoring</h2>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded p-6 space-y-4">

    <div>
        <strong>Mahasiswa:</strong><br>
        {{ $validasi->mahasiswa->nim }} - {{ $validasi->mahasiswa->nama }}
    </div>

    <div>
        <strong>Kegiatan:</strong><br>
        {{ $validasi->monitoring->kegiatan->namakegiatan ?? '-' }}
    </div>

    <div>
        <strong>Periode:</strong><br>
        {{ $validasi->monitoring->periode->tahunperiode }}
        {{ $validasi->monitoring->periode->semester }}
    </div>

    <hr class="my-4">

<div>
    <h3 class="font-semibold mb-2">Dokumen Monitoring</h3>

    @if($validasi->dokumen)
        @php
            $ext = pathinfo($validasi->dokumen, PATHINFO_EXTENSION);
        @endphp

        @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
            <!-- Preview Gambar -->
            <img src="{{ asset('storage/' . $validasi->dokumen) }}"
                 alt="Dokumen Monitoring"
                 class="max-w-md border rounded shadow">
        @else
            <!-- PDF / File lain -->
            <a href="{{ asset('storage/' . $validasi->dokumen) }}"
               target="_blank"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Lihat Dokumen
            </a>
        @endif
    @else
        <p class="text-gray-500 italic">
            Dokumen belum diunggah
        </p>
    @endif
</div>


    <!-- FORM VALIDASI -->
<form action="{{ route('admin.monitoring.validasi.update', $validasi->idvalidasi) }}"
      method="POST"
      class="space-y-4">

    @csrf
    @method('PUT')

    <!-- STATUS -->
    <div>
        <label class="block font-semibold mb-1">Status Validasi</label>
        <select name="status"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="">-- Pilih Status --</option>
            <option value="Diterima" {{ $validasi->status == 'Diterima' ? 'selected' : '' }}>
                Diterima
            </option>
            <option value="Ditolak" {{ $validasi->status == 'Ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>
        </select>
    </div>

    <!-- CATATAN -->
    <div>
        <label class="block font-semibold mb-1">Catatan</label>
        <textarea name="catatan"
                  rows="4"
                  class="w-full border rounded px-3 py-2">{{ $validasi->catatan }}</textarea>
    </div>

    <!-- BUTTON -->
    <div class="flex gap-2">
        <a href="{{ route('admin.monitoring.validasi') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded">
            Kembali
        </a>

        <button type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Simpan Validasi
        </button>
    </div>
</form>

</div>
@endsection
