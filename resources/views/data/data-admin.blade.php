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
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    <!-- Wrapper -->
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('components.aside-dashboard')

        <!-- Main -->
        <main class="flex h-screen flex-col overflow-hidden">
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
                        {{-- <form method="GET" action="{{ route('data') }}" class="mb-4 flex gap-2">
                            <!-- Pilih Bulan -->
                            <select name="month" class="border rounded p-2">
                                @foreach (range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ $m == $months ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endforeach
                            </select>

                            <!-- Pilih Tahun -->
                            <select name="year" class="border rounded p-2">
                                @foreach (range(date('Y'), date('Y') - 5) as $y)
                                    <option value="{{ $y }}" {{ $y == $years ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
                            <a href="{{ route('data.export', ['month' => $months, 'year' => $years]) }}"
                                class="bg-green-500 text-white px-4 py-2 rounded">
                                Export ke Excel
                            </a>
                        </form> --}}

                        <form method="GET" action="{{ route('data') }}"
                            class="p-4 bg-gray-50 rounded-lg border flex flex-wrap items-center gap-4">

                            <div>
                                <label for="month" class="sr-only">Bulan</label>
                                <select name="month" id="month"
                                    class="border rounded-md p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach ($months as $monthNumber => $monthName)
                                        <option value="{{ $monthNumber }}"
                                            {{ $monthNumber == $selectedMonth ? 'selected' : '' }}>
                                            {{ $monthName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="year" class="sr-only">Tahun</label>
                                <select name="year" id="year"
                                    class="border rounded-md p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach ($years as $y)
                                        <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Filter
                            </button>

                            <a href="{{ route('data.export', ['month' => $selectedMonth, 'year' => $selectedYear]) }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                Export ke Excel
                            </a>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-200 rounded-lg shadow-lg">
                                <thead class="bg-blue-500 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            No
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Nama
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Email
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Umur
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Jenis Kelamin
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Nomor HP
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Provinsi
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Kota
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Pendidikan
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Pekerjaan
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Alamat
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Instansi
                                        </th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold tracking-wider">
                                            Jenis Layanan
                                        </th>
                                        @foreach ($questionHeaders as $question)
                                            {{-- 
                                            - Tampilkan header generik "Pertanyaan 1", "Pertanyaan 2", ...
                                            - Tambahkan atribut 'title' untuk tooltip teks pertanyaan lengkap
                                            --}}
                                            <th scope="col" title="{{ $question->question_text }}">
                                                {{ $question->question_text }}
                                            </th>
                                        @endforeach
                                        <th class="px-6 py-3 text-center text-sm font-semibold tracking-wider">
                                            Saran
                                        </th>
                                        <th class="px-6 py-3 text-center text-sm font-semibold tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($data as $index => $row)
                                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                                            <td class="px-6 py-4">{{ $loop->iteration + $data->firstItem() - 1 }}</td>
                                            <td class="px-6 py-4">{{ $row->nama }}</td>
                                            <td class="px-6 py-4">{{ $row->email }}</td>
                                            <td class="px-6 py-4">{{ $row->umur }}</td>
                                            <td class="px-6 py-4">{{ $row->jenis_kelamin }}</td>
                                            <td class="px-6 py-4">{{ $row->nomor_hp }}</td>
                                            <td class="px-6 py-4">{{ $row->provinsi->nama }}</td>
                                            <td class="px-6 py-4">{{ $row->kota->nama }}</td>
                                            <td class="px-6 py-4">{{ $row->pendidikan->nama }}</td>
                                            <td class="px-6 py-4">{{ $row->pekerjaan->nama }}</td>
                                            <td class="px-6 py-4">{{ $row->alamat }}</td>
                                            <td class="px-6 py-4">{{ $row->instansi }}</td>
                                            <td class="px-6 py-4">{{ $row->layanan?->nama_layanan ?? 'Layanan Tidak Ditemukan' }}</td>
                                            @foreach ($questionHeaders as $question)
                                                <td class="px-6 py-4">

                                                    {{ $row->formatted_answers[$question->id] ?? '-' }}
                                                </td>
                                            @endforeach
                                            <td class="px-6 py-4">{{ $row->saran }}</td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <!-- Tombol Edit -->
                                                    <a href="{{ route('data.edit', $row->id) }}"
                                                        class="inline-flex items-center p-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15.232 5.232l3.536 3.536M9 13l6-6 3 3-6 6H9v-3z" />
                                                        </svg>
                                                    </a>
                                                    <!-- Tombol Delete -->
                                                    <form action="{{ route('data.destroy', $row->id) }}" method="POST"
                                                        onsubmit="return confirm('Yakin mau hapus data ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center p-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                            {{-- Tambahkan baris ini di bawah tabel --}}
                            <div class="mt-6">
                                {{ $data->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>

</html>

{{-- </x-app-layout> --}}
