<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MONEV BEASISWA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 min-h-screen bg-indigo-500 text-white flex flex-col">

        <!-- HEADER -->
        <div class="p-4 text-xl font-bold border-b border-white/30">
            MONEV BEASISWA
        </div>

        <!-- MENU -->
        <nav class="mt-4 space-y-1 px-2 flex-1">

            @php
                $active = 'bg-white/30 font-semibold';
                $inactive = 'hover:bg-white/10';
            @endphp

            <!-- DASHBOARD -->
            <a href="{{ auth()->user()->role === 'admin'
                        ? route('admin.dashboard')
                        : route('mahasiswa.dashboard') }}"
               class="block px-4 py-2 rounded transition
               {{ request()->routeIs('admin.dashboard','mahasiswa.dashboard') ? $active : $inactive }}">
                Dashboard
            </a>

            <!-- ================= ADMIN MENU ================= -->
            @if(auth()->user()->role === 'admin')

                <!-- PORTAL -->
                @php
                    $portalActive = request()->routeIs('admin.mahasiswa*','admin.kegiatan*','admin.periode*');
                @endphp
                <div x-data="{ open: {{ $portalActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full px-4 py-2 rounded text-left transition
                            {{ $portalActive ? 'bg-black/20 font-semibold' : 'hover:bg-white/10' }}">
                        Portal
                    </button>
                    <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">
                        <a href="{{ route('admin.mahasiswa') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.mahasiswa*') ? $active : 'hover:bg-white/20' }}">
                            Mahasiswa
                        </a>
                        <a href="{{ route('admin.kegiatan') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.kegiatan*') ? $active : 'hover:bg-white/20' }}">
                            Kegiatan
                        </a>
                        <a href="{{ route('admin.periode') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.periode*') ? $active : 'hover:bg-white/20' }}">
                            Periode Akademik
                        </a>
                    </div>
                </div>

                <!-- MONITORING -->
                @php $monitoringActive = request()->routeIs('admin.monitoring*'); @endphp
                <div x-data="{ open: {{ $monitoringActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full px-4 py-2 rounded text-left transition
                            {{ $monitoringActive ? 'bg-black/20 font-semibold' : 'hover:bg-white/10' }}">
                        Monitoring
                    </button>
                    <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">
                        <a href="{{ route('admin.monitoring.daftar') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.monitoring.daftar') ? $active : 'hover:bg-white/20' }}">
                            Daftar Monitoring
                        </a>
                        <a href="{{ route('admin.monitoring.validasi') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.monitoring.validasi') ? $active : 'hover:bg-white/20' }}">
                            Validasi Monitoring
                        </a>
                    </div>
                </div>

                <!-- EVALUASI -->
                <a href="{{ route('admin.evaluasi.index') }}"
                   class="block px-4 py-2 rounded transition
                   {{ request()->routeIs('admin.evaluasi.*') ? $active : $inactive }}">
                    Evaluasi
                </a>

                <!-- LAPORAN -->
                @php $laporanActive = request()->routeIs('admin.laporan*'); @endphp
                <div x-data="{ open: {{ $laporanActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full px-4 py-2 rounded text-left transition
                            {{ $laporanActive ? 'bg-black/20 font-semibold' : 'hover:bg-white/10' }}">
                        Laporan
                    </button>
                    <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">
                        <a href="{{ route('admin.laporan.mahasiswa') }}"
                           class="block px-4 py-2 rounded transition
                           {{ request()->routeIs('admin.laporan.mahasiswa') ? $active : 'hover:bg-white/20' }}">
                            Daftar Mahasiswa
                        </a>
                    </div>
                </div>

            @endif

            <!-- ================= MAHASISWA MENU ================= -->
            @if(auth()->user()->role === 'mahasiswa')
                <a href="{{ route('mahasiswa.monitoring') }}"
                   class="block px-4 py-2 rounded transition
                   {{ request()->routeIs('mahasiswa.monitoring') ? $active : $inactive }}">
                    Monitoring
                </a>
            @endif

        </nav>

        <!-- ================= LOGOUT ================= -->
        <div class="px-2 pb-4 pt-6 border-t border-white/30">
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-2 rounded transition
                               bg-red-500/70 hover:bg-red-600 font-semibold">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- ================= CONTENT ================= -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>

</body>
</html>
