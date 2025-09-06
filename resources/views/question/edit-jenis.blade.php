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
                <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto px-4 space-y-4">
                    <div class="container mx-auto px-4 py-3">
                        <div class="">
                            {{-- Main container centered with a max-width for better readability on large screens --}}
                            <div class="w-full py-8 px-4">

                                {{-- Card Container for the form --}}
                                <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                                    <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
                                        <h2 class="text-xl font-bold text-gray-800">Edit Jenis Pertanyaan</h2>
                                        <p class="text-sm text-gray-500 mt-1">Perbarui detail pertanyaan dan pilihan
                                            jawabannya di bawah ini.</p>
                                    </div>

                                    <div class="p-6">
                                        {{-- Form Edit --}}
                                        <form action="{{ route('jenis.update', $jenisPertanyaan->id) }}" method="POST" class="space-y-6">
                                            @csrf
                                            {{-- @method('PUT') Method PUT lebih tepat untuk aksi update --}}

                                            {{-- Kolom Pertanyaan --}}
                                            <div>
                                                <label for="jenis_pertanyaan"
                                                    class="block text-sm font-medium text-gray-700">Tipe
                                                    Pertanyaan</label>
                                                <div class="mt-1">
                                                    <input type="text" name="jenis_pertanyaan" id="jenis_pertanyaan"
                                                        value="{{ old('jenis_pertanyaan', $jenisPertanyaan->jenis_pertanyaan) }}"
                                                        class="w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                </div>
                                                @error('jenis_pertanyaan')
                                                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            {{-- Kolom Pertanyaan --}}
                                            <div>
                                                <label for="desk"
                                                    class="block text-sm font-medium text-gray-700">Deksripsi</label>
                                                <div class="mt-1">
                                                    <textarea name="desk" id="desk" cols="30" rows="10"
                                                        class="w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('desk', $jenisPertanyaan->desk) }}
                                                    </textarea>
                                                </div>
                                                @error('desk')
                                                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            {{-- Action Buttons --}}
                                            <div class="flex justify-end gap-x-4 pt-4 border-t border-gray-200">
                                                <a href="{{ route('typeofquestions.jenis-pertanyaan') }}"
                                                    class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    Batal
                                                </a>
                                                <button type="submit"
                                                    class="px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    Update Jenis Pertanyaan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </div>
    <footer class="px-4 py-6 text-center text-xs text-gray-500">© Museum Geologi</footer>
    </main>


</body>

<script>
    const typeSelect = document.querySelector('select[name="type"]');
    const optionsWrapper = document.getElementById('options-wrapper');

    typeSelect.addEventListener('change', function() {
        if (this.value === 'dropdown') {
            optionsWrapper.classList.remove('hidden');
        } else {
            optionsWrapper.classList.add('hidden');
        }
    });

    function addOption() {
        const container = document.getElementById('options-container');
        const div = document.createElement('div');
        div.classList.add('flex', 'gap-2', 'mb-2');
        div.innerHTML = `
                                        <input type="text" name="options[]" class="w-full border rounded-lg p-2" placeholder="Masukkan opsi">
                                        <input type="number" name="option_values[]" class="w-24 border rounded-lg p-2" placeholder="Nilai">
                                        <button type="button" onclick="removeOption(this)" class="bg-red-500 text-white px-2 rounded">-</button>
                                    `;
        container.appendChild(div);
    }

    function removeOption(button) {
        button.parentElement.remove();
    }
</script>

</html>

{{-- </x-app-layout> --}}
