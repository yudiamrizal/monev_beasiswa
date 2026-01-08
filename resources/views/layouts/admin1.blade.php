
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MONEV BEASISWA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">

<!-- ================= NAVBAR ================= -->
<header class="bg-indigo-500 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- HEADER -->
            <div class="flex-shrink-0 text-xl font-bold">
                MONEV BEASISWA
            </div>

             <!-- MENU -->
            <nav class="flex space-x-4 items-center">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                   class="px-3 py-2 rounded {{ request()->routeIs('admin.dashboard','mahasiswa.dashboard') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20' }}">
                    Dashboard
                </a>
<!-- ================= ADMIN MENU ================= -->
                @if(auth()->user()->role === 'admin')
                     <!-- PORTAL -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="px-3 py-2 rounded hover:bg-white/20">
                            Portal
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute mt-2 w-40 bg-white text-black rounded shadow-lg z-50">
                            <a href="{{ route('admin.mahasiswa') }}" class="block px-4 py-2 hover:bg-gray-200">Mahasiswa</a>
                            <a href="{{ route('admin.kegiatan') }}" class="block px-4 py-2 hover:bg-gray-200">Kegiatan</a>
                            <a href="{{ route('admin.periode') }}" class="block px-4 py-2 hover:bg-gray-200">Periode Akademik</a>
                        </div>
                    </div>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="px-3 py-2 rounded hover:bg-white/20">
                            Monitoring
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute mt-2 w-44 bg-white text-black rounded shadow-lg z-50">
                            <a href="{{ route('admin.monitoring.daftar') }}" class="block px-4 py-2 hover:bg-gray-200">Daftar Monitoring</a>
                            <a href="{{ route('admin.monitoring.validasi') }}" class="block px-4 py-2 hover:bg-gray-200">Validasi Monitoring</a>
                        </div>
                    </div>

                    <a href="{{ route('admin.evaluasi.index') }}" class="px-3 py-2 rounded hover:bg-white/20">Evaluasi</a>
                @endif

                @if(auth()->user()->role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.monitoring') }}" class="px-3 py-2 rounded hover:bg-white/20">Monitoring</a>
                @endif

                <!-- ================= LOGOUT ================= -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded bg-red-500 hover:bg-red-600">Logout</button>
                </form>
            </nav>
        </div>
    </div>
</header>

<!-- ================= CONTENT ================= -->
<main class="pt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @yield('content')
</main>

</body>
</html>