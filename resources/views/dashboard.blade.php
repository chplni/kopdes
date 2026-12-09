<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        
        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">
            <div class="p-6 flex items-center gap-3">
                <div class="bg-red-700 text-white p-2 rounded-xl text-xl font-bold">🇮🇩</div>
                <h1 class="text-xl font-extrabold text-gray-800 tracking-wide">KOPDES</h1>
            </div>

            <!-- Menu Navigasi (Scrollable) -->
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
                
                <!-- Tombol Dashboard -->
                <a href="{{ route('dashboard') }}" style="background-color: #b91c1c; color: #ffffff; text-decoration: none;" class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold shadow-md transition mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>

                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-4">Unit Usaha</p>
                
                @php
                    $user = Auth::user();
                    $menus = [
                        ['unit' => 'sembako', 'label' => '🛒 Sembako'],
                        ['unit' => 'simpanpinjam', 'label' => '💰 Simpan Pinjam'],
                        ['unit' => 'klinik', 'label' => '🏥 Klinik'],
                        ['unit' => 'apotek', 'label' => '💊 Apotek'],
                        ['unit' => 'gudang', 'label' => '📦 Gudang'],
                        ['unit' => 'logistik', 'label' => '🚚 Logistik'],
                        ['unit' => 'administrasi', 'label' => '🏢 Administrasi'],
                    ];
                @endphp

                @foreach($menus as $menu)
                    @if($user->role === 'admin' || $user->unit === $menu['unit'])
                        <a href="{{ route('crud.index', ['unit' => $menu['unit'], 't' => $menu['unit']]) }}" class="flex items-center gap-3 px-4 py-2 text-gray-600 hover:bg-red-50 hover:text-red-700 rounded-xl transition text-sm">
                            {{ $menu['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <!-- BAGIAN BAWAH SIDEBAR (Kasir & Logout) -->
            <div class="p-4 border-t border-gray-200 space-y-2">
                <!-- TOMBOL KASIR DI ATAS LOGOUT -->
                <a href="{{ route('kasir.index') }}" style="background-color: #16a34a; color: #ffffff; text-decoration: none;" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold shadow-md transition hover:opacity-90">
                    🧾 Kasir Sembako
                </a>

                <!-- TOMBOL LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center justify-center gap-3 px-4 py-2 text-red-600 hover:bg-red-50 rounded-xl transition font-bold text-sm border border-red-200">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-8">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-800">Ringkasan KOPDES</h2>
                    <p class="text-gray-500 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-500 uppercase">{{ Auth::user()->role }}</p>
                </div>
            </div>

            <!-- Statistik Atas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div style="background-color: #b91c1c; color: #ffffff;" class="p-6 rounded-3xl shadow-lg relative overflow-hidden">
                    <p style="color: #fecaca; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Total Data Tercatat</p>
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff;">{{ number_format($totalData) }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-semibold mb-1">Total Unit Usaha</p>
                    <h3 class="text-4xl font-bold text-gray-800">7</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-semibold mb-1">Status Sistem</p>
                    <h3 class="text-4xl font-bold text-red-600">Aman</h3>
                </div>
            </div>

            <!-- Grafik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4">Persentase Unit</h3>
                    <div class="relative h-64 w-full flex justify-center">
                        <canvas id="donutChart"></canvas>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 md:col-span-2">
                    <h3 class="font-bold text-gray-800 mb-4">Peringkat Unit Usaha</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Menu Admin (Hanya muncul kalau login sebagai Admin) -->
            @if(Auth::user()->role === 'admin')
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                    <div class="p-6 text-gray-900 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg">Menu Administrator</h3>
                            <p class="text-sm text-gray-600">Kelola akun petugas dan sistem.</p>
                        </div>
                        <a href="{{ route('users.index') }}" style="background-color: #2563eb; color: #ffffff;" class="px-5 py-2 rounded-xl font-bold shadow hover:opacity-90">Kelola Petugas</a>
                    </div>
                </div>
            @endif

        </main>
    </div>

    <!-- SCRIPT GRAFIK -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let dataUnits = @json($chartData);
            let sortedEntries = Object.entries(dataUnits).sort((a, b) => b[1] - a[1]);
            let labels = sortedEntries.map(item => item[0].charAt(0).toUpperCase() + item[0].slice(1));
            let values = sortedEntries.map(item => item[1]);

            const ctxDonut = document.getElementById('donutChart').getContext('2d');
            new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: ['#991b1b', '#b91c1c', '#dc2626', '#ef4444', '#f87171', '#fca5a5', '#fecaca'],
                        borderWidth: 2, borderColor: '#ffffff'
                    }]
                },
                options: { cutout: '70%', plugins: { legend: { display: false } } }
            });

            const ctxBar = document.getElementById('barChart').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: values.map((val, index) => index === values.length - 1 ? '#fca5a5' : '#dc2626'),
                        borderRadius: 8,
                        barThickness: 25
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, grid: { display: false } }, y: { grid: { display: false } } }
                }
            });
        });
    </script>
</x-app-layout>