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

                </div>
            </header>


            <div class="flex-1 overflow-y-auto">
                <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto px-8 space-y-4">
                    <div class="xl:col-span-2 p-4 bg-white rounded-2xl shadow-sm border border-gray-100 mt-5">
                        <div class="my-3">
                            <h2 class="font-semibold font-serif text-center">Tambah Jenis Pertanyaan</h2>
                        </div>
                        <hr>
                        <div class="card-body mt-5">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('jenis.store') }}" method="POST">
                                @csrf
                                <div>
                                    <label class="block font-medium">Jenis Pertanyaan</label>
                                    <input type="text" name="jenis_pertanyaan" value="{{ old('jenis_pertanyaan') }}"
                                        class="w-full border rounded-lg p-2" required placeholder="Masukan pertanyaan">
                                    @error('jenis_pertanyaan')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mt-5">
                                    <label class="block font-medium">Deskripsi</label>          
                                    <textarea name="desk" value="{{ old('desk') }}" class="w-full border rounded-lg p-2" required placeholder="Masukan pertanyaan"></textarea>    
                                    @error('desk')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mt-5 text-center">
                                    <button type="submit"
                                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Tambah jenis
                                        Pertanyaan</button>
                                </div>
                            </form>

                        </div>
                        <div class="card-body mt-5">
                            <canvas id="kotaPolarAreaChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>
    </div>
    {{-- content selesai --}}

    <footer class="px-4 py-6 text-center text-xs text-gray-500">© Museum Geologi</footer>
    </main>
    </div>


</body>

</html>

{{-- </x-app-layout> --}}
