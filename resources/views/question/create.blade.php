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
                            <h2 class="font-semibold font-serif text-center">Tambah Pertanyaan</h2>
                        </div>
                        <hr>
                        <div class="card-body mt-5">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('questions.store') }}" method="POST">
                                @csrf
                                <div>
                                    <label class="block font-medium">Pertanyaan</label>
                                    <input type="text" name="question_text" value="{{ old('question_text') }}"
                                        class="w-full border rounded-lg p-2" required placeholder="Masukan pertanyaan">
                                    @error('question_text')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- <div class="mt-5">
                                    <label class="block font-medium">Jenis Pertanyaan</label>
                                    <input type="text" name="jenis" value="{{ old('jenis') }}"
                                        class="w-full border rounded-lg p-2" required placeholder="Masukan pertanyaan">
                                    @error('jenis')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div> --}}

                                <div class="mt-5">
                                    <label for="jenis_pertanyaan_id" class="block font-medium">Jenis Pertanyaan</label>
                                    <select name="jenis_pertanyaan_id" id="jenis_pertanyaan_id"
                                        class="w-full border rounded-lg p-2">
                                        @foreach ($jenisPertanyaan as $jenis)
                                            <option value="{{ $jenis->id }}"
                                                {{ old('jenis_pertanyaan_id', $question->jenis_pertanyaan_id ?? '') == $jenis->id ? 'selected' : '' }}>
                                                {{ $jenis->jenis_pertanyaan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="mt-5 mb-5">
                                    <label class="block font-medium">Tipe Pertanyaan</label>
                                    <select name="type" class="w-full border rounded-lg p-2" required>
                                        <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>Text
                                        </option>
                                        <option value="dropdown" {{ old('type') == 'dropdown' ? 'selected' : '' }}>
                                            Dropdown</option>
                                    </select>
                                    @error('type')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Opsi dropdown (dinamis, bisa tambah/kurang) --}}
                                <div id="options-wrapper" class="m-5 hidden">
                                    <label class="block font-medium">Pilihan Jawaban</label>
                                    <div id="options-container">
                                        <div class="flex gap-2 mb-2">
                                            <input type="text" name="options[]" class="w-full border rounded-lg p-2"
                                                placeholder="Masukkan opsi">
                                            <input type="number" name="option_values[]"
                                                class="w-24 border rounded-lg p-2" placeholder="Nilai">
                                            <button type="button" onclick="removeOption(this)"
                                                class="bg-red-500 text-white px-2 rounded">-</button>
                                        </div>
                                    </div>
                                    <button type="button" onclick="addOption()"
                                        class="mt-2 bg-green-500 text-white px-4 py-1 rounded">+ Tambah Opsi</button>
                                </div>

                                <div class="flex justify-end gap-x-4 pt-4 border-t border-gray-200">
                                    <a href="{{ route('pertanyaan') }}"
                                        class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                        Batal
                                    </a>
                                    <button type="submit"
                                        class="px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                        + Tambah Pertanyaan
                                    </button>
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
