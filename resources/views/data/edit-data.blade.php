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
    {{-- axios --}}
    <!-- Tambahkan axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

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
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    <!-- Wrapper -->
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('components.aside-dashboard')

        <!-- Main -->
        <main class="flex h-screen flex-col overflow-hidden w-full">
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

            <!-- Content -->
            <div class="flex-1 overflow-y-auto">
                <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto p-4 space-y-4">
                    <div class="rounded-2xl border-gray-100 p-4">
                        <!-- Stat Cards -->

                        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

                            {{-- Header Card --}}
                            <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
                                <h2 class="text-xl font-bold text-gray-800">Edit Data Responden</h2>
                                <p class="text-sm text-gray-500 mt-1">Perbarui informasi dan jawaban responden di bawah
                                    ini.</p>
                            </div>

                            {{-- Form Container --}}
                            <div class="p-6">
                                <form action="{{ route('data.update', $data->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    {{-- 1. Bagian Identitas Responden --}}
                                    <section class="mb-8">
                                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-6">
                                            Data Pribadi
                                        </h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                                            {{-- Nama --}}
                                            <div>
                                                <label for="nama"
                                                    class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                                <input type="text" name="nama" id="nama"
                                                    value="{{ old('nama', $data->nama) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>

                                            {{-- Email --}}
                                            <div>
                                                <label for="email"
                                                    class="block text-sm font-medium text-gray-700">Email</label>
                                                <input type="email" name="email" id="email"
                                                    value="{{ old('email', $data->email) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>

                                            {{-- Umur --}}
                                            <div>
                                                <label for="umur"
                                                    class="block text-sm font-medium text-gray-700">Umur</label>
                                                <input type="number" name="umur" id="umur"
                                                    value="{{ old('umur', $data->umur) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>

                                            {{-- Jenis Kelamin --}}
                                            <div>
                                                <label for="jenis_kelamin"
                                                    class="block text-sm font-medium text-gray-700">Jenis
                                                    Kelamin</label>
                                                <select name="jenis_kelamin" id="jenis_kelamin"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    <option value="L"
                                                        {{ $data->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki
                                                    </option>
                                                    <option value="P"
                                                        {{ $data->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan
                                                    </option>
                                                </select>
                                            </div>
                                            
                                            {{-- Alamat --}}
                                            <div>
                                                <label for="alamat"
                                                    class="block text-sm font-medium text-gray-700">Alamat</label>
                                                <input type="text" name="alamat" id="alamat"
                                                    value="{{ old('alamat', $data->alamat) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>
                                            
                                            {{-- Instansi --}}
                                            <div>
                                                <label for="instansi"
                                                    class="block text-sm font-medium text-gray-700">Instansi</label>
                                                <input type="text" name="instansi" id="instansi"
                                                    value="{{ old('instansi', $data->instansi) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>
                                            
                                            {{-- No HP --}}
                                            <div>
                                                <label for="nomor_hp"
                                                    class="block text-sm font-medium text-gray-700">No HP</label>
                                                <input type="number" name="nomor_hp" id="nomor_hp"
                                                    value="{{ old('nomor_hp', $data->nomor_hp) }}"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>

                                            {{-- Provinsi --}}
                                            <div>
                                                <label for="provinsi"
                                                    class="block text-sm font-medium text-gray-700">Provinsi</label>
                                                <select name="provinsi_id" id="provinsi"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    @foreach ($provinsi as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ $data->provinsi_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Pendidikan --}}
                                            <div>
                                                <label for="pendidikan"
                                                    class="block text-sm font-medium text-gray-700">Pendidikan</label>
                                                <select name="pendidikan_id" id="pendidikan"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    @foreach ($pendidikan as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ $data->pendidikan_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Pekerjaan --}}
                                            <div>
                                                <label for="pekerjaan"
                                                    class="block text-sm font-medium text-gray-700">Pekerjaan</label>
                                                <select name="pekerjaan_id" id="pekerjaan"
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    @foreach ($pekerjaan as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ $data->pekerjaan_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Kota/Daerah --}}
                                            <div>
                                                <label for="kota"
                                                    class="block text-sm font-medium text-gray-700">Kota/Daerah</label>
                                                <select name="kota_id" id="kota" required
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    <option value="" disabled selected>Pilih Kota/Daerah</option>
                                                    @foreach ($kota as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ $data->kota_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            {{-- Jenis Layanan --}}
                                            <div>
                                                <label for="layanan"
                                                    class="block text-sm font-medium text-gray-700">Layanan</label>
                                                <select name="layanan_id" id="layanan" required
                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    <option value="" disabled selected>Pilih Layanan</option>
                                                    @foreach ($layanan as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ $data->layanan_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama_layanan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        </div>
                                    </section>

                                    {{-- 2. Bagian Jawaban Kuesioner --}}
                                    <section class="mb-8">
                                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-6">
                                            Jawaban Kuesioner
                                        </h3>
                                        @foreach ($jenisPertanyaans as $jenis)
                                            <div class="mb-6">
                                                <h4 class="text-sm font-medium text-gray-800 mb-4">
                                                    {{ $jenis->jenis_pertanyaan }}</h4>
                                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-6 gap-y-5">
                                                    @foreach ($jenis->questions as $question)
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700">
                                                                {{ $question->question_text }}
                                                            </label>

                                                            @if ($question->type == 'dropdown')
                                                                <select name="answers[{{ $question->id }}][option_id]"
                                                                    required
                                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                                    @foreach ($question->options as $option)
                                                                        @php
                                                                            $isSelected =
                                                                                isset(
                                                                                    $existingAnswers[$question->id],
                                                                                ) &&
                                                                                $existingAnswers[$question->id]
                                                                                    ->option_id == $option->id;
                                                                        @endphp
                                                                        <option value="{{ $option->id }}"
                                                                            {{ $isSelected ? 'selected' : '' }}>
                                                                            {{ $option->option_text }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            @else
                                                                {{-- Asumsi lainnya adalah text/textarea --}}
                                                                <input type="text"
                                                                    name="answers[{{ $question->id }}][text_answer]"
                                                                    value="{{ $existingAnswers[$question->id]->text_answer ?? '' }}"
                                                                    required
                                                                    class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </section>

                                    {{-- 3. Bagian Saran --}}
                                    <section>
                                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-6">
                                            Saran & Masukan
                                        </h3>
                                        <div>
                                            <textarea name="saran" id="saran" rows="4"
                                                class="mt-1 block w-full border rounded-lg p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('saran', $data->saran) }}</textarea>
                                        </div>
                                    </section>

                                    {{-- Tombol Aksi --}}
                                    <div
                                        class="flex justify-end items-center gap-x-4 mt-8 pt-6 border-t border-gray-200">
                                        <a href="{{ url()->previous() }}"
                                            class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                            Batal
                                        </a>
                                        <button type="submit"
                                            class="px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        document.getElementById('provinsi').addEventListener('change', function() {
            let provinsiId = this.value;
            let kotaSelect = document.getElementById('kota');
            kotaSelect.innerHTML = '<option value="">Loading...</option>';

            axios.get(`/kota/${provinsiId}`).then(res => {
                let options = '<option value="">Pilih Kota</option>';
                res.data.forEach(kota => {
                    options += `<option value="${kota.id}">${kota.nama}</option>`;
                });
                kotaSelect.innerHTML = options;
            });
        });
    </script>
</body>

</html>

{{-- </x-app-layout> --}}
