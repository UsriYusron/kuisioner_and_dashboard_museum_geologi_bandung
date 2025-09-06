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
                                        <h2 class="text-xl font-bold text-gray-800">Edit Pertanyaan</h2>
                                        <p class="text-sm text-gray-500 mt-1">Perbarui detail pertanyaan dan pilihan
                                            jawabannya di bawah ini.</p>
                                    </div>

                                    <div class="p-6">
                                        {{-- Form Edit --}}
                                        <form action="{{ route('questions.update', $question->id) }}" method="POST"
                                            class="space-y-6">
                                            @csrf
                                            {{-- @method('PUT') Method PUT lebih tepat untuk aksi update --}}

                                            {{-- Kolom Pertanyaan --}}
                                            <div>
                                                <label for="question_text"
                                                    class="block text-sm font-medium text-gray-700">Teks
                                                    Pertanyaan</label>
                                                <div class="mt-1">
                                                    <input type="text" name="question_text" id="question_text"
                                                        value="{{ old('question_text', $question->question_text) }}"
                                                        class="w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                </div>
                                                @error('question_text')
                                                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            {{-- Kolom Jenis Pertanyaan --}}
                                            <div>
                                                <label for="jenis_pertanyaan_id"
                                                    class="block text-sm font-medium text-gray-700">Jenis
                                                    Pertanyaan</label>
                                                <div class="mt-1">
                                                    <select name="jenis_pertanyaan_id" id="jenis_pertanyaan_id"
                                                        class="w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                        <option value="">-- Pilih Jenis --</option>
                                                        @foreach ($jenisPertanyaan as $jenis)
                                                            <option value="{{ $jenis->id }}"
                                                                {{ $question->jenis_pertanyaan_id == $jenis->id ? 'selected' : '' }}>
                                                                {{ $jenis->jenis_pertanyaan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            {{-- Pilihan Jawaban (Options) --}}
                                            <div class="pt-2">
                                                <label class="block text-sm font-medium text-gray-700">Pilihan
                                                    Jawaban</label>
                                                <div id="options-container" class="mt-2 space-y-3">
                                                    @foreach ($question->options as $option)
                                                        <div class="flex items-center gap-x-3">
                                                            <input type="hidden" name="option_ids[]"
                                                                value="{{ $option->id }}">

                                                            {{-- Input Teks Opsi --}}
                                                            <div class="flex-grow ">
                                                                <input type="text" name="options[]"
                                                                    class="block w-full border rounded-lg p-2  border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                                    value="{{ $option->option_text }}"
                                                                    placeholder="Teks Opsi Jawaban">
                                                            </div>

                                                            {{-- Input Nilai Opsi --}}
                                                            <div class="w-28">
                                                                <input type="number" name="option_values[]"
                                                                    class="block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                                    value="{{ $option->option_value }}"
                                                                    placeholder="Nilai">
                                                            </div>

                                                            {{-- Tombol Hapus Opsi dengan Ikon --}}
                                                            <button type="button" onclick="removeOption(this)"
                                                                class="inline-flex justify-center items-center w-8 h-8 bg-red-100 text-red-600 rounded-md hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                                                                <span class="sr-only">Hapus Opsi</span>
                                                                {{-- Ikon Sampah (Trash) --}}
                                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                {{-- Tombol Tambah Opsi --}}
                                                <button type="button" onclick="addOption()"
                                                    class="mt-4 inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    + Tambah Opsi
                                                </button>
                                            </div>

                                            {{-- Action Buttons --}}
                                            <div class="flex justify-end gap-x-4 pt-4 border-t border-gray-200">
                                                <a href="{{ route('pertanyaan') }}"
                                                    class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    Batal
                                                </a>
                                                <button type="submit"
                                                    class="px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    Update Pertanyaan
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
