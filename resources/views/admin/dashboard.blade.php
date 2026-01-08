@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

{{-- ===================== --}}
{{-- FILTER PERIODE --}}
{{-- ===================== --}}
<form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6">
    <label class="block mb-1 font-medium">Periode Akademik</label>
    <select name="periode"
            onchange="this.form.submit()"
            class="border rounded px-3 py-2 w-64">
        @foreach($periodes as $p)
            <option value="{{ $p->idperiode }}"
                {{ $periodeAktif->idperiode == $p->idperiode ? 'selected' : '' }}>
                {{ $p->tahunperiode }} {{ $p->semester }}
            </option>
        @endforeach
    </select>
</form>

{{-- ===================== --}}
{{-- KARTU INFORMASI --}}
{{-- ===================== --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

    {{-- Total Mahasiswa --}}
    <div class="bg-white p-4 rounded shadow">
        <div class="text-gray-500 text-sm">Total Mahasiswa</div>
        <div class="text-3xl font-bold mt-2">
            {{ $totalMahasiswa }}
        </div>
    </div>

    {{-- Status Beasiswa --}}
    @foreach($statusBeasiswa as $s)
    <div class="bg-white p-4 rounded shadow">
        <div class="text-gray-500 text-sm">
            Status {{ ucfirst($s->statusbeasiswa) }}
        </div>
        <div class="text-3xl font-bold mt-2">
            {{ $s->total }}
        </div>
    </div>
    @endforeach

</div>

{{-- ===================== --}}
{{-- GRAFIK --}}
{{-- ===================== --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Grafik Mahasiswa per Prodi --}}
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-3">Jumlah Mahasiswa per Prodi</h3>
        <canvas id="chartProdi"></canvas>
    </div>

    {{-- Diagram Peserta Kegiatan --}}
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-3">
            Peserta Kegiatan<br>
            <span class="text-sm text-gray-500">
                Periode {{ $periodeAktif->tahunperiode }} {{ $periodeAktif->semester }}
            </span>
        </h3>
        <canvas id="chartKegiatan"></canvas>
    </div>

</div>

{{-- ===================== --}}
{{-- CHART JS --}}
{{-- ===================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const COLORS = [
    '#2563eb', // biru
    '#16a34a', // hijau
    '#dc2626', // merah
    '#7c3aed', // ungu
    '#ea580c', // orange
    '#0891b2', // cyan
    '#9333ea', // violet
    '#65a30d', // lime
];
    
/* =======================
   GRAFIK PRODI
======================= */
new Chart(document.getElementById('chartProdi'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($mahasiswaPerProdi->pluck('prodi')) !!},
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: {!! json_encode($mahasiswaPerProdi->pluck('total')) !!},
            backgroundColor: COLORS,
            borderRadius: 8,
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return ctx.raw + ' Mahasiswa';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    drawBorder: false
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});


/* =======================
   DIAGRAM KEGIATAN
======================= */
new Chart(document.getElementById('chartKegiatan'), {
    type: 'pie',
    data: {
        labels: {!! json_encode($pesertaKegiatan->pluck('namakegiatan')) !!},
        datasets: [{
            data: {!! json_encode($pesertaKegiatan->pluck('total')) !!},
            backgroundColor: COLORS,
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return ctx.label + ': ' + ctx.raw + ' peserta';
                    }
                }
            }
        }
    }
});

</script>
@endsection
