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
                            @for ($y = date('Y'); $y >= date('Y') - 3; $y--)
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
