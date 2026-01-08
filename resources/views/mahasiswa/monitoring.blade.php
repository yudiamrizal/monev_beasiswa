@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-semibold mb-4">Daftar Kegiatan yang Diikuti</h2>

<!-- Filter Periode -->
<form method="GET" class="mb-4 flex items-center space-x-2">
    <label class="font-medium">Periode Akademik:</label>
    <select name="periode" class="border rounded px-3 py-2">
        <option value="">Semua Periode</option>
        @foreach($periodes as $periode)
            <option value="{{ $periode->kodeperiode }}"
                {{ ($kodeperiode == $periode->kodeperiode) ? 'selected' : '' }}>
                {{ $periode->tahunperiode }} - {{ $periode->semester }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
        Filter
    </button>
</form>

<table class="w-full border rounded">
    <thead class="bg-indigo-500 text-white">
        <tr>
            <th class="px-4 py-2">No</th>
            <th class="px-4 py-2">Nama Kegiatan</th>
            <th class="px-4 py-2">Tanggal</th>
            <th class="px-4 py-2">Jam</th>
            <th class="px-4 py-2">Keterangan</th>
            <th class="px-4 py-2">Dokumen</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Catatan</th>
            <th class="px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($monitorings as $index => $validasi)
            @php
                $monitoring = $validasi->monitoring;
                $kegiatan = optional($monitoring)->kegiatan;
            @endphp
            <tr class="border-b">
                <td class="px-4 py-2">{{ $index + 1 }}</td>
                <td class="px-4 py-2">{{ $kegiatan->namakegiatan ?? '-' }}</td>

                <!-- Tanggal -->
                <td class="px-4 py-2">
                    {{ optional($monitoring)->tanggalmulai ?? '-' }}
                    @if(optional($monitoring)->tanggalselesai)
                        s/d {{ $monitoring->tanggalselesai }}
                    @endif
                </td>

                <!-- Jam -->
                <td class="px-4 py-2">
                    {{ optional($monitoring)->jammulai ?? '-' }}
                    @if(optional($monitoring)->jamselesai)
                        s/d {{ $monitoring->jamselesai }}
                    @endif
                </td>

                <td class="px-4 py-2">{{ optional($monitoring)->keterangan ?? '-' }}</td>

                <!-- Dokumen -->
                <td class="px-4 py-2">
                    @if($validasi->dokumen)
                        <a href="{{ asset('storage/' . $validasi->dokumen) }}" target="_blank" class="text-blue-500 underline">
                            Lihat Dokumen
                        </a>
                    @else
                        -
                    @endif
                </td>

                <!-- Status -->
                <td class="px-4 py-2">{{ $validasi->status ?? 'Proses' }}</td>

                <!-- Catatan -->
                <td class="px-4 py-2">{{ $validasi->catatan ?? '-' }}</td>

                <!-- Aksi -->
                <td class="px-4 py-2 space-x-2">
    @if($validasi->status === 'Diproses')
        <!-- Form Unggah dan Simpan Dokumen -->
        <form action="{{ route('mahasiswa.monitoring.simpan', $validasi->idvalidasi) }}" 
              method="POST" enctype="multipart/form-data" class="inline-flex space-x-2">
            @csrf
            <!-- Tombol pilih file -->
            <input type="file" name="dokumen" class="border px-2 py-1 rounded" required>
            <!-- Tombol submit file -->
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                Simpan Berkas
            </button>
        </form>
    @else
        <!-- Jika status Diterima atau Ditolak -->
        -
    @endif
</td>

            </tr>
        @empty
            <tr>
                <td colspan="9" class="px-4 py-2 text-center">Belum ada kegiatan yang diikuti</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
