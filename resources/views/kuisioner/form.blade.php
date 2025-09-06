<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kuisioner Museum Geologi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto p-6 bg-white shadow-lg mt-10 rounded-lg-lg">

        <!-- Logo ESDM dan MG -->
        <!-- Logo kiri - Judul - Logo kanan -->
        <div class="flex items-center justify-between mb-6 flex-wrap">
            <!-- Logo ESDM -->
            <img src="{{ asset('img/logo-esdm.png') }}" alt="Logo ESDM" class="h-12">

            <!-- Judul -->
            <h1 class="text-base font-bold text-center text-blue-700 flex-1 mx-3 leading-tight">
                SURVEI KEPUASAN MASYARAKAT DAN INDEKS PERSEPSI KORUPSI MUSEUM GEOLOGI
            </h1>

            <!-- Logo Museum Geologi -->
            <img src="{{ asset('img/logo-mg.png') }}" alt="Logo Museum Geologi" class="h-12">
        </div>

        <!-- Deskripsi -->
        <p class="text-sm text-gray-600 mt-1 mb-4">
            Survei ini bertujuan untuk mengukur tingkat kepuasan dan memetakan persepsi pengguna layanan Museum Geologi
            terkait usaha pencegahan dan penanganan korupsi. Kami berharap Bapak/Ibu dapat mengisi kuisioner berikut
            berdasarkan pengalaman Bapak/Ibu dalam menerima layanan di Museum Geologi.
        </p>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- <form action="{{ route('kuisioner.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <!-- ========= A. SURVEI KEPUASAN MASYARAKAT ========= -->
                <h2 class="text-lg font-semibold mt-10 text-blue-700">A. Survei Kepuasan Masyarakat (SKM)</h2>
                <div>
                    <label class="mt-5 block font-medium">1. Bagaimana pendapat Saudara tentang kesesuaian persyaratan
                        pelayanan dengan jenis pelayanannya?</label>
                    <select name="A1" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat Sesuai">Sangat sesuai</option>
                        <option value="Sesuai">Sesuai</option>
                        <option value="Kurang Sesuai">Kurang Sesuai</option>
                        <option value="Tidak Sesuai">Tidak Sesuai</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">2. Seberapa pentingkah adanya persyaratan untuk sebuah
                        layanan?</label>
                    <select name="A2" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">3. Bagaimana pendapat Saudara tentang kemudahan prosedur
                        pelayanan di unit ini?</label>
                    <select name="A3" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat mudah">Sangat mudah</option>
                        <option value="Mudah">Mudah</option>
                        <option value="Kurang mudah">Kurang mudah</option>
                        <option value="Tidak mudah">Tidak mudah</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">4. Seberapa pentingkah kemudahan prosedur pelayanan untuk
                        sebuah layanan?</label>
                    <select name="A4" class="w-full border rounded-lg p-2" required>
                        <option value="" class="text-gray-500" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">5. Bagaimana pendapat Saudara tentang kecepatan waktu dalam
                        memberikan pelayanan?</label>
                    <select name="A5" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat cepat">Sangat cepat</option>
                        <option value="Cepat">Cepat</option>
                        <option value="Kurang Cepat">Kurang Cepat</option>
                        <option value="Lambat">Lambat</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">6. Seberapa pentingkah kecepatan waktu dalam memberikan
                        sebuah layanan?</label>
                    <select name="A6" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">7. Bagaimana pendapat Saudara tentang kewajaran biaya/tarif
                        dalam pelayanan?</label>
                    <select name="A7" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Gratis">Gratis</option>
                        <option value="Murah">Murah</option>
                        <option value="Cukup mahal">Cukup mahal</option>
                        <option value="Sangat mahal">Sangat mahal</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">8. Seberapa pentingkah kewajaran biaya/tarif dalam sebuah
                        layanan?</label>
                    <select name="A8" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">9. Bagaimana pendapat Saudara tentang kesesuaian produk
                        layanan antara yang tercantum dalam standar pelayanan dengan hasil yang diberikan?</label>
                    <select name="A9" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat sesuai">Sangat sesuai</option>
                        <option value="Sesuai">Sesuai</option>
                        <option value="Kurang sesuai">Kurang sesuai</option>
                        <option value="Tidak sesuai">Tidak sesuai</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">10. Seberapa pentingkah kesesuaian produk layanan yang
                        tertera pada standar pelayanan dengan hasil yang diberikan?</label>
                    <select name="A10" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">11. Bagaimana pendapat Saudara tentang kompetensi/kemampuan
                        petugas dalam memberikan pelayanan?</label>
                    <select name="A11" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat baik">Sangat baik</option>
                        <option value="Baik">Baik</option>
                        <option value="Cukup">Cukup</option>
                        <option value="Buruk">Buruk</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">12. Seberapa pentingkah kompetensi/kemampuan petugas dalam
                        sebuah layanan?</label>
                    <select name="A12" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">13. Bagaimana pendapat saudara tentang perilaku petugas dalam
                        pelayanan terkait kesopanan dan keramahan?</label>
                    <select name="A13" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat sopan">Sangat sopan</option>
                        <option value="Sopan">sopan</option>
                        <option value="Kurang sopan">Kurang sopan</option>
                        <option value="Tidak sopan">Tidak sopan</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">14. Seberapa pentingkah perilaku petugas terkait kesopanan
                        dan keramahan dalam memberikan sebuah layanan?</label>
                    <select name="A14" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">15. Bagaimana pendapat saudara terkait kemudahan dan
                        kejelasan informasi fitur sistem online yang mendukung jenis layanan?</label>
                    <select name="A15" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat jelas">Sangat jelas</option>
                        <option value="Jelas">Jelas</option>
                        <option value="Kurang jelas">Kurang jelas</option>
                        <option value="Tidak jelas">Tidak jelas</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">16. Seberapa penting kemudahan dan kejelasan informasi fitur
                        sistem online yang mendukung jenis layanan?</label>
                    <select name="A16" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">17. Bagaimana pendapat Saudara tentang kualitas sarana dan
                        prasarana yang mendukung jenis layanan?</label>
                    <select name="A17" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat baik">Sangat baik</option>
                        <option value="Baik">Baik</option>
                        <option value="Cukup">Cukup</option>
                        <option value="Buruk">Buruk</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">18. Seberapa penting kualitas sarana dan prasarana untuk
                        mendukung sebuah layanan?</label>
                    <select name="A18" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">19. Bagaimana pendapat Saudara tentang penanganan pengaduan
                        pengguna layanan?</label>
                    <select name="A19" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Dikelola dengan baik">Dikelola dengan baik</option>
                        <option value="Kurang maksimal">Kurang maksimal</option>
                        <option value="Tidak berfungsi">Tidak berfungsi</option>
                        <option value="Tidak ada">Tidak ada</option>
                    </select>
                </div>
                <div>
                    <label class="mt-5 block font-medium">20. Seberapa penting penanganan pengaduan dalam sebuah
                        layanan?</label>
                    <select name="A20" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat penting">Sangat penting</option>
                        <option value="Penting">Penting</option>
                        <option value="Tidak penting">Tidak penting</option>
                        <option value="Sangat tidak penting">Sangat tidak penting</option>
                    </select>
                </div>

                <!-- ========= B. SURVEI INDEKS PERSEPSI KORUPSI ========= -->
                <h2 class="text-lg font-semibold mt-10 text-blue-700">B. Survei Indeks Persepsi Korupsi (IPK)</h2>
                <p class="text-sm text-gray-600 mt-1 mb-4">
                    Dalam rangka meningkatkan pembangunan Zona Integritas Menuju Wilayah Bebas Korupsi dan Wilayah
                    Birokrasi Bersih Melayani, kami mohon kiranya kesediaan Bapak/Ibu untuk menjawab pertanyaan di bawah
                    ini sesuai dengan keadaan sebenarnya.
                </p>

                <div>
                    <label class="mt-5 block font-medium">1. Pelayanan tidak berpotensi KKN</label>
                    <select name="B1" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">2. Jenis layanan sesuai dengan daftar yang tersedia</label>
                    <select name="B2" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">3. Tarif layanan sudah sesuai dengan daftar tarif</label>
                    <select name="B3" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">4. Tidak terdapat pengutan liar didalam layanan</label>
                    <select name="B4" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">5. Petugas memberikan pelayanan sesuai prosedur</label>
                    <select name="B5" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">6. Tidak terdapat praktek pencaloan</label>
                    <select name="B6" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">7. Petugas layanan tidak diskriminatif</label>
                    <select name="B7" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">8. Petugas layanan tidak meminta atau menuntut imbalan
                        terkait pelayanan</label>
                    <select name="B8" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">9. Petugas layanan menolak imbalan terkait pelayanan</label>
                    <select name="B9" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jawaban</option>
                        <option value="Sangat setuju">Sangat setuju</option>
                        <option value="Setuju">Setuju</option>
                        <option value="Kurang setuju">Kurang setuju</option>
                        <option value="Tidak setuju">Tidak setuju</option>
                    </select>
                </div>

                <div>
                    <label class="mt-5 block font-medium">Saran / Masukan</label>
                    <textarea name="saran" rows="4" class="w-full border rounded-lg p-2" required>{{ old('saran') }}</textarea>
                    @error('saran')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5 text-center">
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Kirim</button>
                </div>
        </form> --}}

        <form action="{{ route('kuisioner.store') }}" method="POST">
            @csrf
            {{-- ===== Data Pribadi ===== --}}
            <div class="mb-5">
                <label class="block font-medium">Nama Pengunjung</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border rounded-lg p-2"
                    required>
                @error('nama')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg p-2"
                    required>
                @error('email')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block font-medium">No HP</label>
                <input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" class="w-full border rounded-lg p-2"
                    required>
                @error('nomor_hp')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block font-medium">Umur</label>
                    <select name="umur" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Umur</option>
                        @for ($i = 15; $i <= 99; $i++)
                            <option value="{{ $i }}" {{ old('umur') == $i ? 'selected' : '' }}>
                                {{ $i }}</option>
                        @endfor
                    </select>
                    @error('umur')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="block font-medium">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat') }}" class="w-full border rounded-lg p-2">
                @error('alamat')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block font-medium">Instansi</label>
                <input type="text" name="instansi" value="{{ old('instansi') }}"
                    class="w-full border rounded-lg p-2">
                @error('instansi')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block font-medium">Provinsi</label>
                    <select name="provinsi_id" id="provinsiEdit" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Provinsi</option>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                        @endforeach
                    </select>
                    @error('provinsi_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block font-medium">Kota/Daerah</label>
                    <select name="kota_id" id="kotaEdit" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Kota/Daerah</option>
                    </select>
                    @error('kota_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block font-medium">Pendidikan</label>
                    <select name="pendidikan_id" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Pendidikan</option>
                        @foreach ($pendidikans as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @error('pendidikan_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block font-medium">Pekerjaan</label>
                    <select name="pekerjaan_id" class="w-full border rounded-lg p-2" required>
                        <option value="" disabled selected>Pilih Pekerjaan</option>
                        @foreach ($pekerjaans as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @error('pekerjaan_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="block font-medium">Layanan</label>
                <select name="layanan_id" class="w-full border rounded-lg p-2" required>
                    <option value="" disabled selected>Pilih Layanan</option>
                    @foreach ($layanans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_layanan }}</option>
                    @endforeach
                </select>
                @error('layanan_id')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
                {{-- <label class="block font-medium">Jenis Layanan</label>
                <select name="jenis_layanan" class="w-full border rounded-lg p-2" required>
                    <option value="" disabled selected>Pilih Layanan</option>
                    @foreach (['Pameran Temporer', 'Virtual Tour', 'Collections Talk', 'Sarasehan Geologi Populer', 'Sosialisasi Bidang Museum', 'Pojok Kolaborasi', 'Merdeka Belajar', 'Kunjungan Langsung', 'Kunjungan Khusus', 'Side Museum'] as $jenis)
                        <option value="{{ $jenis }}">{{ $jenis }}</option>
                    @endforeach
                </select>
                @error('jenis_layanan')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror --}}
            </div>

            <hr class="my-6">

            @foreach ($jenisPertanyaans as $jenis)
                <div class="">
                    <!-- Header Jenis Pertanyaan -->
                    <h2 class="text-lg font-bold">
                        {{ $jenis->jenis_pertanyaan }}
                    </h2>
                    <p class="text-gray-600 mb-4">
                        {{ $jenis->desk }}
                    </p>

                    <!-- Pertanyaan -->
                    @foreach ($jenis->questions as $question)
                        <div class="mb-5">
                            <label class="block font-medium">
                                {{ $loop->iteration }}. {{ $question->question_text }}
                            </label>

                            {{-- Cek tipe pertanyaan --}}

                            {{-- JIKA TIPE DROPDOWN --}}
                            @if ($question->type == 'dropdown')
                                <select name="answers[{{ $question->id }}]" class="w-full border rounded-lg p-2"
                                    class="w-full border rounded-lg p-2 mt-2" required>
                                    <option value="" disabled selected>Pilih Jawaban</option>
                                    @foreach ($question->options as $option)
                                        <option value="{{ $option->id }}">
                                            {{ $option->option_text }}
                                        </option>
                                    @endforeach
                                </select>

                                {{-- JIKA TIPE TEXT (INPUT SINGLE-LINE) --}}
                            @elseif ($question->type == 'textarea')
                                <input type="text" name="answers[{{ $question->id }}][text_answer]"
                                    class="w-full border rounded-lg p-2 mt-2" placeholder="Tulis jawaban Anda di sini"
                                    required>

                                {{-- JIKA TIPE TEXTAREA (INPUT MULTI-LINE) --}}
                            @elseif ($question->type == 'textarea')
                                <textarea name="answers[{{ $question->id }}][text_answer]" rows="4" class="w-full border rounded-lg p-2 mt-2"
                                    placeholder="Tulis jawaban Anda di sini" required></textarea>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endforeach

            <div>
                <label class="mt-5 block font-medium">Saran / Masukan</label>
                <textarea name="saran" rows="4" class="w-full border rounded-lg p-2" required>{{ old('saran') }}</textarea>
                @error('saran')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>


            <div class="mt-6 text-center">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Kirim Kuisioner
                </button>
            </div>
        </form>

    </div>

    <script>
        document.getElementById('provinsiEdit').addEventListener('change', function() {
            let provinsiId = this.value;
            let kotaSelect = document.getElementById('kotaEdit');
            kotaSelect.innerHTML = '<option value="">Loading...</option>';

            axios.get(`/kota/${provinsiId}`).then(res => {
                let options = '<option value="" disabled selected>Pilih Kota</option>';
                res.data.forEach(kota => {
                    options += `<option value="${kota.id}">${kota.nama}</option>`;
                });
                kotaSelect.innerHTML = options;
            });
        });
    </script>
</body>

</html>
