{{-- resources/views/dashboard.blade.php --}}
{{-- <x-app-layout> --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin - Tailwind + Chart.js</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Scrollbar halus untuk sidebar */
        .nice-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .nice-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 9999px;
        }

        .nice-scrollbar:hover::-webkit-scrollbar-thumb {
            background: #9ca3af;
        }

        #sparklineBar {
            x !important;
            /* atur tinggi chart */
        }
    </style>
</head>

<body class="text-gray-800">
    <!-- Wrapper -->
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('components.aside-dashboard')

        <!-- Main -->
        <main
            class="flex h-screen flex-col overflow-hidden w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto">
            <!-- Topbar -->
            <header class="sticky top-0 z-10 bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
                    <button id="btnSidebar"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold">DASHBOARD KEPUASAN PENGUNJUNG MUSEUM GEOLOGI</h1>
                    <div class="ml-auto flex items-center gap-2">
                        <!-- Pilih bulan -->
                        <select name="bulan" id="bulan"
                            class="px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Semua Bulan</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>

                        <!-- Pilih tahun -->
                        <select name="tahun" id="tahun"
                            class="px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Semua Tahun</option>
                            @for ($y = date('Y'); $y >= date('Y') - 2; $y--)
                                <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>

                        <!-- Tombol filter -->
                        <button onclick="applyFilter()" class="px-4 py-2 bg-indigo-500 text-white rounded-lg">
                            Filter
                        </button>
                    </div>
                </div>
            </header>


            <div class="flex-1 overflow-y-auto">
                <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto px-8 space-y-4">
                    <div class="mx-auto p-6 rounded-lg grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">
                        @foreach ($kuisioner as $index => $chat)
                            <div>
                                <div class="bg-[#dcf8c6] rounded-tr-none px-4 py-2 rounded-lg shadow">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="font-semibold text-sm text-gray-800">{{ $chat->nama }}</div>
                                        <div class="relative group">
                                            <div class="text-xs text-gray-500 mb-1">
                                                {{ \Carbon\Carbon::parse($chat->created_at)->translatedFormat('d F Y') }}
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-sm">{{ $chat->saran }}</p>
                                </div>
                                <div class="mt-6">
                            </div>
                            </div>
                        @endforeach
                                {{ $kuisioner->links() }}
                    </div>

                </div>
            </div>
    </div>
    {{-- content selesai --}}

    <footer class="px-4 py-6 text-center text-xs text-gray-500">© Museum Geologi</footer>
    </main>
    </div>

    <script>
        // fitur bulan DAN TAHUN
        function applyFilter() {
            const bulan = document.getElementById('bulan').value;
            const tahun = document.getElementById('tahun').value;
            let url = new URL(window.location.href);

            if (bulan) url.searchParams.set('bulan', bulan);
            else url.searchParams.delete('bulan');

            if (tahun) url.searchParams.set('tahun', tahun);
            else url.searchParams.delete('tahun');

            window.location.href = url.toString();
        }
    </script>
</body>

</html>

{{-- </x-app-layout> --}}
