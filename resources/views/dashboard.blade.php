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

<body class="bg-gray-50 text-gray-800">
    <!-- Wrapper -->
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('components.aside-dashboard')

        <!-- Main -->
        <main
            class="flex h-screen flex-col overflow-hidden w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto">
            <!-- Topbar -->
            @include('components.header-dashboard')



            <div class="flex-1 overflow-y-auto">
                <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto px-4 space-y-4">
                    <div class="">
                        <!-- Content -->
                        <div class="w-full max-w-md sm:max-w-lg lg:max-w-7xl xl:max-w-[1600px] mx-auto p-4 space-y-4">
                            <!-- Stat Cards -->
                            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100 relative">
                                    <div class="flex justify-between items-start">
                                        <div class="text-sm text-gray-500">Total Tanggapan</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Total Keseluruhan dari pengunjung yang berhasil kirim kuisioner.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Nilai rata-rata -->
                                    <div class="mt-1 text-2xl font-semibold">
                                        {{ $totalKuisioner }}
                                    </div>

                                    {{-- @if ($selisihTanggapan > 0)
                                        <div class="mt-2 text-xs text-green-600">
                                            ▲ {{ number_format($selisihTanggapan, 1) }}% dibanding bulan lalu
                                        </div>
                                    @else
                                        <div class="mt-2 text-xs text-red-600">
                                            ▼ {{ number_format(abs($selisihTanggapan), 1) }}% dibanding bulan lalu
                                        </div>
                                    @endif --}}
                                </div>

                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100 relative">
                                    <div class="flex justify-between items-start">
                                        <div class="text-sm text-gray-500">Kualitas Layanan</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Nilai rata-rata dari pertanyaan yang diberikan responden.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Nilai rata-rata -->
                                    <div class="mt-1 text-2xl font-semibold">
                                        {{ number_format($selisihLayanan) }}%
                                    </div>

                                    @if ($selisihLayanan > 0)
                                        <div class="mt-2 text-xs text-green-600">
                                            ▲ {{ number_format($selisihLayanan, 1) }}% dibanding bulan lalu
                                        </div>
                                    @else
                                        <div class="mt-2 text-xs text-red-600">
                                            ▼ {{ number_format(abs($selisihLayanan), 1) }}% dibanding bulan lalu
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex justify-between items-start">
                                        <div class="text-sm text-gray-500">Keramahan Petugas</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Nilai rata-rata dari pertanyaan yang diberikan responden.
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-1 text-2xl font-semibold">
                                        {{ number_format($selisihKeramahan) }}%
                                    </div>

                                    @if ($selisihKeramahan > 0)
                                        <div class="mt-2 text-xs text-green-600">
                                            ▲ {{ number_format($selisihKeramahan, 1) }}% dibanding bulan lalu
                                        </div>
                                    @else
                                        <div class="mt-2 text-xs text-red-600">
                                            ▼ {{ number_format(abs($selisihKeramahan), 1) }}% dibanding bulan lalu
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex justify-between items-start">
                                        <div class="text-sm text-gray-500">Kecepatan Layanan</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Nilai rata-rata dari pertanyaan yang diberikan responden.
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-1 text-2xl font-semibold">
                                        {{ number_format($selisihKecepatan) }}%
                                    </div>
                                    @if ($selisihKecepatan > 0)
                                        <div class="mt-2 text-xs text-green-600">
                                            ▲ {{ number_format($selisihKecepatan, 1) }}% dibanding bulan lalu
                                        </div>
                                    @else
                                        <div class="mt-2 text-xs text-red-600">
                                            ▼ {{ number_format(abs($selisihKecepatan), 1) }}% dibanding bulan lalu
                                        </div>
                                    @endif
                                </div>
                            </section>

                            <!-- Charts Row 1 -->
                            <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">
                                <div class="xl:col-span-2 p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <h2 class="font-semibold">Data Responden per Kota</h2>
                                    </div>
                                    <select id="provinsiSelector" class="border p-2 rounded mt-3 w-full max-w-full">
                                        <option value="" disabled>-- Pilih Provinsi --</option>
                                        @foreach ($provinsis as $provinsi)
                                            <option class="rounded-xl border" value="{{ $provinsi->id }}"
                                                {{ $provinsi->id == $selectedProvinsiId ? 'selected' : '' }}>
                                                {{ $provinsi->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="card-body mt-5">
                                        <canvas id="kotaPolarAreaChart"></canvas>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-4 p-4 rounded-lg">
                                    <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                        <div class="flex items-center justify-between">
                                            <h2 class="font-semibold">Jenis Layanan</h2>
                                        </div>
                                        <div class="mt-4">
                                            <canvas id="doughnutChart"></canvas>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                        <div class="flex items-center justify-between">
                                            <h2 class="font-semibold">Data Provinsi</h2>
                                        </div>
                                        <div class="mt-4">
                                            <canvas id="doughnutChartProv"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Charts Row 2 -->
                            <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">
                                {{-- JENIS KELAMIN --}}
                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex justify-between items-start">
                                        <div class="font-semibold">Jenis Kelamin</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Grafik pengunjung berdasarkan jenis kelamin.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <canvas id="barChart"></canvas>
                                    </div>
                                </div>

                                {{-- PEKERJAAN --}}
                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex justify-between items-start">
                                        <div class="font-semibold">Pekerjaan</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Grafik pengunjung berdasarkan pekerjaan.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <canvas id="radarChart"></canvas>
                                    </div>
                                </div>

                                {{-- PENDIDIKAN --}}
                                <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex justify-between items-start">
                                        <div class="font-semibold">Pendidikan</div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Grafik pengunjung berdasarkan pendidikan.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-6">
                                        <canvas id="sparklineBar"></canvas>
                                    </div>
                                </div>
                            </section>

                            <!-- PERTANYAAN -->
                            @foreach ($chartsData as $chart)
                                <section class="mb-6">
                                    <div
                                        class="xl:col-span-2 p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                        <div class="font-semibold">{{ $chart['title'] }}</div>

                                        {{-- Dropdown sekarang menggunakan ID pertanyaan sebagai value --}}
                                        <select id="questionSelect-{{ $chart['id'] }}"
                                            class="border p-2 rounded mt-3 w-full max-w-full">
                                            @foreach ($chart['questions'] as $questionId => $questionText)
                                                <option value="{{ $questionId }}">{{ $questionText }}</option>
                                            @endforeach
                                        </select>

                                        <div class="mt-6">
                                            <canvas id="chartCanvas-{{ $chart['id'] }}"></canvas>
                                        </div>
                                    </div>
                                </section>
                            @endforeach

                            {{-- PER USIA --}}
                            <section class="">
                                <div class="xl:col-span-2 p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <div class="font-semibold">
                                            Data responden berdasarkan usia
                                        </div>
                                        <div class="relative group">
                                            <div
                                                class="w-5 h-5 flex items-center justify-center bg-blue-500 text-white rounded-full text-xs cursor-pointer">
                                                ?
                                            </div>
                                            <div
                                                class="absolute right-0 mt-2 w-48 bg-gray-800 text-white text-xs rounded-md px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                Grafik responden berdasarkan usia.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-5 w-full max-w-full">
                                        <canvas id="sparklineBarUsia"></canvas>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
            {{-- content selesai --}}

            <footer class="px-4 py-6 text-center text-xs text-gray-500">© Museum Geologi</footer>
        </main>
    </div>

    <script>
        // CHART JENIS LAYANAN
        const labels = {!! json_encode($labelsLayanan) !!};
        const values = {!! json_encode($valuesLayanan) !!};

        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [
                        'rgba(59,130,246,0.9)',
                        'rgba(99,102,241,0.9)',
                        'rgba(16,185,129,0.9)',
                        'rgba(251,191,36,0.9)',
                        'rgba(239,68,68,0.9)',
                        'rgba(34,197,94,0.9)',
                        'rgba(14,165,233,0.9)',
                        'rgba(202,138,4,0.9)',
                        'rgba(107,114,128,0.9)',
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });


        // CHART PROVINSI
        const labelsProv = {!! json_encode($labelsProvinsi) !!};
        const dataProv = {!! json_encode($dataProvinsi) !!};

        const doughnutCtxProv = document.getElementById('doughnutChartProv').getContext('2d');
        new Chart(doughnutCtxProv, {
            type: 'doughnut',
            data: {
                labels: labelsProv,
                datasets: [{
                    data: dataProv,
                    backgroundColor: [
                        'rgba(59,130,246,0.9)',
                        'rgba(99,102,241,0.9)',
                        'rgba(16,185,129,0.9)',
                        'rgba(251,191,36,0.9)',
                        'rgba(239,68,68,0.9)',
                        'rgba(34,197,94,0.9)',
                        'rgba(14,165,233,0.9)',
                        'rgba(202,138,4,0.9)',
                        'rgba(107,114,128,0.9)',
                        'rgba(120, 241, 13, 0.8)',
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });


        // CHART PEKERJAAN
        const radarCtx = document.getElementById('radarChart').getContext('2d');
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: {!! json_encode($labelsPekerjaan) !!},
                datasets: [{
                    label: 'Jumlah Responden',
                    data: {!! json_encode($dataPekerjaan) !!},
                    backgroundColor: 'rgba(59,130,246,0.2)',
                    borderColor: 'rgba(59,130,246,1)'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                elements: {
                    line: {
                        borderWidth: 2
                    }
                },
                scales: {
                    r: {
                        angleLines: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                }
            }
        });

        // polar kota by provinsi
        let kotaPolarAreaChart;

        // Fungsi untuk merender atau mengupdate chart
        function renderOrUpdateChart(labels, values) {
            const ctx = document.getElementById('kotaPolarAreaChart').getContext('2d');

            // Data dan konfigurasi untuk polar area chart
            const data = {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Responden',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ]
                }]
            };

            // Jika chart belum ada, buat baru.
            if (!kotaPolarAreaChart) {
                kotaPolarAreaChart = new Chart(ctx, {
                    type: 'polarArea',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            title: {
                                display: false,
                                text: 'Distribusi Responden per Kota'
                            }
                        }
                    }
                });
            } else {
                // Jika chart sudah ada, cukup update datanya.
                kotaPolarAreaChart.data.labels = labels;
                kotaPolarAreaChart.data.datasets[0].data = values;
                kotaPolarAreaChart.update();
            }
        }

        // CHART USIA
        const sparkCtxUsia = document.getElementById('sparklineBarUsia').getContext('2d');
        // array untuk warna tiap bar 
        const barColors = [
            '#f43f5e',
            '#eab308',
            '#22c55e',
            '#0ea5e9',
            '#6366f1',
            '#a855f7',
            '#b0e0e6',
            '#dbdb02',
            '#191970',
            '#c68f33',
            '#018234',
            '#9da77e',
            '#452530',
            '#f7f7f7',
            '#b0122d',
            '#aab9c0',
            '#ff1e00',
            '#123524',
            '#191970',
            '#004953',
            '#aed8e6',
            '#d9b06c',
            '#018234',
            '#9bb7fb',
            '#2d3987',
            '#7db0c2',
        ];

        new Chart(sparkCtxUsia, {
            type: 'bar',
            data: {
                labels: @json($labelsUmur),
                datasets: [{
                    label: 'Jumlah Responden',
                    data: @json($valuesUmur),
                    backgroundColor: barColors,
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'x',
                responsive: true,
                maintainAspectRatio: false, // supaya nggak keluar div
                scales: {
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Kelompok Usia', // keterangan sumbu X
                            font: {
                                size: 10,
                                weight: 'bold'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Total Data', // keterangan sumbu Y
                            font: {
                                size: 10,
                                weight: 'bold'
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // CHART JENIS KELAMIN
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Laki-Laki', 'Perempuan'],
                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: [{{ $laki }}, {{ $perempuan }}], // data dari controller
                    backgroundColor: [
                        'rgba(79, 70, 229, 0.9)',
                        'rgba(236, 72, 153, 0.9)'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0 // biar tidak ada angka desimal
                        }
                    }
                }
            }
        });

        const allChartsData = @json($chartsData);
        const chartInstances = {};

        function createOrUpdateChart(chartConfig) {
            const chartId = chartConfig.id;
            // Ambil ID pertanyaan yang dipilih dari dropdown
            const selectedQuestionId = document.getElementById(`questionSelect-${chartId}`).value;
            const ctx = document.getElementById(`chartCanvas-${chartId}`).getContext('2d');

            // Ambil data chart yang sudah matang dari controller
            const dataForChart = chartConfig.chartData[selectedQuestionId];

            if (chartInstances[chartId]) {
                chartInstances[chartId].destroy();
            }

            chartInstances[chartId] = new Chart(ctx, {
                type: 'line', // atau 'bar', 'pie', dll.
                data: {
                    // Langsung gunakan data dari controller
                    labels: dataForChart.labels,
                    datasets: [{
                        label: `Frekuensi Jawaban`,
                        // Langsung gunakan data dari controller
                        data: dataForChart.values,
                        borderColor: 'rgba(59, 130, 246, 1)',
                        backgroundColor: 'rgba(59, 130, 246, 0.3)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    // Opsi chart Anda (scales, plugins, dll. tetap sama)
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // Inisialisasi semua chart saat halaman dimuat
        allChartsData.forEach(chartConfig => {
            // Tampilkan chart pertama kali
            createOrUpdateChart(chartConfig);

            // Tambahkan event listener untuk setiap dropdown
            document.getElementById(`questionSelect-${chartConfig.id}`).addEventListener('change', function() {
                createOrUpdateChart(chartConfig);
            });
        });

        // CHART PENDIDIKAN
        const sparkCtx = document.getElementById('sparklineBar').getContext('2d');
        new Chart(sparkCtx, {
            type: 'bar',
            data: {
                labels: @json($labelsPendidikan),
                datasets: [{
                    label: 'Jumlah Responden',
                    data: @json($dataPendidikan),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'x',
                responsive: true,
                maintainAspectRatio: false, // supaya nggak keluar div
                scales: {
                    x: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Event listener saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil data awal dari controller untuk render pertama kali
            console.log('Halaman selesai dimuat, data awal siap dirender.'); // <-- LOG 1
            const initialData = @json($initialChartData);
            renderOrUpdateChart(initialData.labels, initialData.values);

            // Event listener untuk dropdown provinsi
            const provinsiSelector = document.getElementById('provinsiSelector');
            provinsiSelector.addEventListener('change', function() {
                const provinsiId = this.value;

                console.log(`Dropdown berubah! ID Provinsi dipilih: ${provinsiId}`);

                if (!provinsiId) {
                    renderOrUpdateChart([], []); // Kosongkan chart jika tidak ada provinsi dipilih
                    return;
                }

                const apiUrl = `/chart/kota/${provinsiId}`;
                console.log(`Melakukan fetch ke: ${apiUrl}`);

                // Ambil data baru dari API menggunakan fetch
                fetch(`/api/kota-data/${provinsiId}`)
                    .then(response => response.json())
                    .then(newData => {
                        // Update chart dengan data yang baru
                        console.log('Data berhasil diterima dari server:', newData);
                        renderOrUpdateChart(newData.labels, newData.values);
                    })
                    .catch(error => {
                        console.error('Error saat fetch data:', error);
                    });
            });
        });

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
