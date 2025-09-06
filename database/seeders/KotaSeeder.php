<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kotas')->insert([
                // Kota di Aceh (provinsi_id = 1)
            ['nama' => 'Banda Aceh', 'provinsi_id' => 1],
            ['nama' => 'Langsa', 'provinsi_id' => 1],
            ['nama' => 'Lhokseumawe', 'provinsi_id' => 1],
            ['nama' => 'Sabang', 'provinsi_id' => 1],
            ['nama' => 'Subulussalam', 'provinsi_id' => 1],

                // Kabupaten di Aceh (provinsi_id = 1)
            ['nama' => 'Kabupaten Aceh Barat', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Barat Daya', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Besar', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Jaya', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Selatan', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Singkil', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Tamiang', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Tengah', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Tenggara', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Timur', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Aceh Utara', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Bener Meriah', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Bireuen', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Gayo Lues', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Nagan Raya', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Pidie', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Pidie Jaya', 'provinsi_id' => 1],
            ['nama' => 'Kabupaten Simeulue', 'provinsi_id' => 1],



// Kota di Sumatera Utara (provinsi_id = 2)
['nama' => 'Binjai', 'provinsi_id' => 2],
['nama' => 'Gunungsitoli', 'provinsi_id' => 2],
['nama' => 'Medan', 'provinsi_id' => 2],
['nama' => 'Padang Sidempuan', 'provinsi_id' => 2],
['nama' => 'Pematangsiantar', 'provinsi_id' => 2],
['nama' => 'Sibolga', 'provinsi_id' => 2],
['nama' => 'Tanjungbalai', 'provinsi_id' => 2],
['nama' => 'Tebing Tinggi', 'provinsi_id' => 2],

// Kabupaten di Sumatera Utara (provinsi_id = 2)
['nama' => 'Kabupaten Asahan', 'provinsi_id' => 2],
['nama' => 'Kabupaten Batu Bara', 'provinsi_id' => 2],
['nama' => 'Kabupaten Dairi', 'provinsi_id' => 2],
['nama' => 'Kabupaten Deli Serdang', 'provinsi_id' => 2],
['nama' => 'Kabupaten Humbang Hasundutan', 'provinsi_id' => 2],
['nama' => 'Kabupaten Karo', 'provinsi_id' => 2],
['nama' => 'Kabupaten Labuhanbatu', 'provinsi_id' => 2],
['nama' => 'Kabupaten Labuhanbatu Selatan', 'provinsi_id' => 2],
['nama' => 'Kabupaten Labuhanbatu Utara', 'provinsi_id' => 2],
['nama' => 'Kabupaten Langkat', 'provinsi_id' => 2],
['nama' => 'Kabupaten Mandailing Natal', 'provinsi_id' => 2],
['nama' => 'Kabupaten Nias', 'provinsi_id' => 2],
['nama' => 'Kabupaten Nias Barat', 'provinsi_id' => 2],
['nama' => 'Kabupaten Nias Selatan', 'provinsi_id' => 2],
['nama' => 'Kabupaten Nias Utara', 'provinsi_id' => 2],
['nama' => 'Kabupaten Padang Lawas', 'provinsi_id' => 2],
['nama' => 'Kabupaten Padang Lawas Utara', 'provinsi_id' => 2],
['nama' => 'Kabupaten Pakpak Bharat', 'provinsi_id' => 2],
['nama' => 'Kabupaten Samosir', 'provinsi_id' => 2],
['nama' => 'Kabupaten Serdang Bedagai', 'provinsi_id' => 2],
['nama' => 'Kabupaten Simalungun', 'provinsi_id' => 2],
['nama' => 'Kabupaten Tapanuli Selatan', 'provinsi_id' => 2],
['nama' => 'Kabupaten Tapanuli Tengah', 'provinsi_id' => 2],
['nama' => 'Kabupaten Tapanuli Utara', 'provinsi_id' => 2],
['nama' => 'Kabupaten Toba', 'provinsi_id' => 2],

                // Kota di Sumatera Barat (provinsi_id = 3)
            ['nama' => 'Bukittinggi', 'provinsi_id' => 3],
            ['nama' => 'Padang', 'provinsi_id' => 3],
            ['nama' => 'Padang Panjang', 'provinsi_id' => 3],
            ['nama' => 'Pariaman', 'provinsi_id' => 3],
            ['nama' => 'Payakumbuh', 'provinsi_id' => 3],
            ['nama' => 'Sawahlunto', 'provinsi_id' => 3],
            ['nama' => 'Solok', 'provinsi_id' => 3],

                // Kabupaten di Sumatera Barat (provinsi_id = 3)
            ['nama' => 'Kabupaten Agam', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Dharmasraya', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Kepulauan Mentawai', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Lima Puluh Kota', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Padang Pariaman', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Pasaman', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Pasaman Barat', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Pesisir Selatan', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Sijunjung', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Solok', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Solok Selatan', 'provinsi_id' => 3],
            ['nama' => 'Kabupaten Tanah Datar', 'provinsi_id' => 3],

                // Kota di Riau (provinsi_id = 4)
            ['nama' => 'Pekanbaru', 'provinsi_id' => 4],
            ['nama' => 'Dumai', 'provinsi_id' => 4],

                // Kabupaten di Riau (provinsi_id = 4)
            ['nama' => 'Kabupaten Bengkalis', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Indragiri Hilir', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Indragiri Hulu', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Kampar', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Kepulauan Meranti', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Kuantan Singingi', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Pelalawan', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Rokan Hilir', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Rokan Hulu', 'provinsi_id' => 4],
            ['nama' => 'Kabupaten Siak', 'provinsi_id' => 4],

                // Kota di Kepulauan Riau (provinsi_id = 5)
            ['nama' => 'Batam', 'provinsi_id' => 5],
            ['nama' => 'Tanjungpinang', 'provinsi_id' => 5],

                // Kabupaten di Kepulauan Riau (provinsi_id = 5)
            ['nama' => 'Kabupaten Bintan', 'provinsi_id' => 5],
            ['nama' => 'Kabupaten Karimun', 'provinsi_id' => 5],
            ['nama' => 'Kabupaten Kepulauan Anambas', 'provinsi_id' => 5],
            ['nama' => 'Kabupaten Lingga', 'provinsi_id' => 5],
            ['nama' => 'Kabupaten Natuna', 'provinsi_id' => 5],
                // Kota di Jambi (provinsi_id = 6)
            ['nama' => 'Jambi', 'provinsi_id' => 6],
            ['nama' => 'Sungai Penuh', 'provinsi_id' => 6],

                // Kabupaten di Jambi (provinsi_id = 6)
            ['nama' => 'Kabupaten Batanghari', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Bungo', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Kerinci', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Merangin', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Muaro Jambi', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Sarolangun', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Tanjung Jabung Barat', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Tanjung Jabung Timur', 'provinsi_id' => 6],
            ['nama' => 'Kabupaten Tebo', 'provinsi_id' => 6],

                // Kota di Bengkulu (provinsi_id = 7)
            ['nama' => 'Bengkulu', 'provinsi_id' => 7],

                // Kabupaten di Bengkulu (provinsi_id = 7)
            ['nama' => 'Kabupaten Bengkulu Selatan', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Bengkulu Tengah', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Bengkulu Utara', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Kaur', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Kepahiang', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Lebong', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Mukomuko', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Rejang Lebong', 'provinsi_id' => 7],
            ['nama' => 'Kabupaten Seluma', 'provinsi_id' => 7],

                // Kota di Sumatera Selatan (provinsi_id = 8)
            ['nama' => 'Palembang', 'provinsi_id' => 8],
            ['nama' => 'Lubuklinggau', 'provinsi_id' => 8],
            ['nama' => 'Pagar Alam', 'provinsi_id' => 8],
            ['nama' => 'Prabumulih', 'provinsi_id' => 8],

                // Kabupaten di Sumatera Selatan (provinsi_id = 8)
            ['nama' => 'Kabupaten Banyuasin', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Empat Lawang', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Lahat', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Muara Enim', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Musi Banyuasin', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Musi Rawas', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Musi Rawas Utara', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Ogan Ilir', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Ogan Komering Ilir', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Ogan Komering Ulu', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Ogan Komering Ulu Selatan', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Ogan Komering Ulu Timur', 'provinsi_id' => 8],
            ['nama' => 'Kabupaten Penukal Abab Lematang Ilir', 'provinsi_id' => 8],

                // Kota di Lampung (provinsi_id = 9)
            ['nama' => 'Bandar Lampung', 'provinsi_id' => 9],
            ['nama' => 'Metro', 'provinsi_id' => 9],

                // Kabupaten di Lampung (provinsi_id = 9)
            ['nama' => 'Kabupaten Lampung Barat', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Lampung Selatan', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Lampung Tengah', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Lampung Timur', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Lampung Utara', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Mesuji', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Pesawaran', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Pesisir Barat', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Pringsewu', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Tanggamus', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Tulang Bawang', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Tulang Bawang Barat', 'provinsi_id' => 9],
            ['nama' => 'Kabupaten Way Kanan', 'provinsi_id' => 9],

                // Kota di Bangka Belitung (provinsi_id = 10)
            ['nama' => 'Pangkalpinang', 'provinsi_id' => 10],

                // Kabupaten di Bangka Belitung (provinsi_id = 10)
            ['nama' => 'Kabupaten Bangka', 'provinsi_id' => 10],
            ['nama' => 'Kabupaten Bangka Barat', 'provinsi_id' => 10],
            ['nama' => 'Kabupaten Bangka Selatan', 'provinsi_id' => 10],
            ['nama' => 'Kabupaten Bangka Tengah', 'provinsi_id' => 10],
            ['nama' => 'Kabupaten Belitung', 'provinsi_id' => 10],
            ['nama' => 'Kabupaten Belitung Timur', 'provinsi_id' => 10],
                // Kota di DKI Jakarta (provinsi_id = 11)
            ['nama' => 'Jakarta Barat', 'provinsi_id' => 11],
            ['nama' => 'Jakarta Pusat', 'provinsi_id' => 11],
            ['nama' => 'Jakarta Selatan', 'provinsi_id' => 11],
            ['nama' => 'Jakarta Timur', 'provinsi_id' => 11],
            ['nama' => 'Jakarta Utara', 'provinsi_id' => 11],

                // Kota di Jawa Barat (provinsi_id = 12)
            ['nama' => 'Bandung', 'provinsi_id' => 12],
            ['nama' => 'Banjar', 'provinsi_id' => 12],
            ['nama' => 'Bekasi', 'provinsi_id' => 12],
            ['nama' => 'Bogor', 'provinsi_id' => 12],
            ['nama' => 'Cimahi', 'provinsi_id' => 12],
            ['nama' => 'Cirebon', 'provinsi_id' => 12],
            ['nama' => 'Depok', 'provinsi_id' => 12],
            ['nama' => 'Sukabumi', 'provinsi_id' => 12],
            ['nama' => 'Tasikmalaya', 'provinsi_id' => 12],

                // Kabupaten di Jawa Barat (provinsi_id = 12)
            ['nama' => 'Kabupaten Bandung', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Bandung Barat', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Bekasi', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Bogor', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Ciamis', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Cianjur', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Cirebon', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Garut', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Indramayu', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Karawang', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Kuningan', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Majalengka', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Pangandaran', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Purwakarta', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Subang', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Sukabumi', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Sumedang', 'provinsi_id' => 12],
            ['nama' => 'Kabupaten Tasikmalaya', 'provinsi_id' => 12],

                // Kota di Banten (provinsi_id = 13)
            ['nama' => 'Cilegon', 'provinsi_id' => 13],
            ['nama' => 'Serang', 'provinsi_id' => 13],
            ['nama' => 'Tangerang', 'provinsi_id' => 13],
            ['nama' => 'Tangerang Selatan', 'provinsi_id' => 13],

                // Kabupaten di Banten (provinsi_id = 13)
            ['nama' => 'Kabupaten Lebak', 'provinsi_id' => 13],
            ['nama' => 'Kabupaten Pandeglang', 'provinsi_id' => 13],
            ['nama' => 'Kabupaten Serang', 'provinsi_id' => 13],
            ['nama' => 'Kabupaten Tangerang', 'provinsi_id' => 13],

                // Kota di Jawa Tengah (provinsi_id = 14)
            ['nama' => 'Magelang', 'provinsi_id' => 14],
            ['nama' => 'Pekalongan', 'provinsi_id' => 14],
            ['nama' => 'Salatiga', 'provinsi_id' => 14],
            ['nama' => 'Semarang', 'provinsi_id' => 14],
            ['nama' => 'Surakarta (Solo)', 'provinsi_id' => 14],
            ['nama' => 'Tegal', 'provinsi_id' => 14],

                // Kabupaten di Jawa Tengah (provinsi_id = 14)
            ['nama' => 'Kabupaten Banjarnegara', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Banyumas', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Batang', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Blora', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Boyolali', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Brebes', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Cilacap', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Demak', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Grobogan', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Jepara', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Karanganyar', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Kebumen', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Kendal', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Klaten', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Kudus', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Magelang', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Pati', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Pekalongan', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Pemalang', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Purbalingga', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Purworejo', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Rembang', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Semarang', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Sragen', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Sukoharjo', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Tegal', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Temanggung', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Wonogiri', 'provinsi_id' => 14],
            ['nama' => 'Kabupaten Wonosobo', 'provinsi_id' => 14],
                // Kota di DI Yogyakarta (provinsi_id = 15)
            ['nama' => 'Yogyakarta', 'provinsi_id' => 15],

                // Kabupaten di DI Yogyakarta (provinsi_id = 15)
            ['nama' => 'Kabupaten Bantul', 'provinsi_id' => 15],
            ['nama' => 'Kabupaten Gunungkidul', 'provinsi_id' => 15],
            ['nama' => 'Kabupaten Kulon Progo', 'provinsi_id' => 15],
            ['nama' => 'Kabupaten Sleman', 'provinsi_id' => 15],

                // Kota di Jawa Timur (provinsi_id = 16)
            ['nama' => 'Batu', 'provinsi_id' => 16],
            ['nama' => 'Blitar', 'provinsi_id' => 16],
            ['nama' => 'Kediri', 'provinsi_id' => 16],
            ['nama' => 'Madiun', 'provinsi_id' => 16],
            ['nama' => 'Malang', 'provinsi_id' => 16],
            ['nama' => 'Pasuruan', 'provinsi_id' => 16],
            ['nama' => 'Probolinggo', 'provinsi_id' => 16],

                // Kabupaten di Jawa Timur (provinsi_id = 16)
            ['nama' => 'Kabupaten Bangkalan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Banyuwangi', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Blitar', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Bojonegoro', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Bondowoso', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Gresik', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Jember', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Jombang', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Kediri', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Lamongan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Lumajang', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Magetan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Malang', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Mojokerto', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Nganjuk', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Ngawi', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Pacitan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Pamekasan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Pasuruan', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Ponorogo', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Probolinggo', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Sampang', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Sidoarjo', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Situbondo', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Sumenep', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Trenggalek', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Tuban', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Tulungagung', 'provinsi_id' => 16],
            ['nama' => 'Kabupaten Jombang', 'provinsi_id' => 16],
                // Kota di Bali (provinsi_id = 17)
            ['nama' => 'Denpasar', 'provinsi_id' => 17],

                // Kabupaten di Bali (provinsi_id = 17)
            ['nama' => 'Kabupaten Badung', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Bangli', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Buleleng', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Gianyar', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Jembrana', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Karangasem', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Klungkung', 'provinsi_id' => 17],
            ['nama' => 'Kabupaten Tabanan', 'provinsi_id' => 17],
                // Kota di Nusa Tenggara Barat (provinsi_id = 18)
            ['nama' => 'Mataram', 'provinsi_id' => 18],
            ['nama' => 'Bima', 'provinsi_id' => 18],

                // Kabupaten di Nusa Tenggara Barat (provinsi_id = 18)
            ['nama' => 'Kabupaten Bima', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Dompu', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Lombok Barat', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Lombok Tengah', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Lombok Timur', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Lombok Utara', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Sumbawa', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Sumbawa Barat', 'provinsi_id' => 18],
            ['nama' => 'Kabupaten Dompu', 'provinsi_id' => 18],

                // Kota di Nusa Tenggara Timur (provinsi_id = 19)
            ['nama' => 'Kupang', 'provinsi_id' => 19],

                // Kabupaten di Nusa Tenggara Timur (provinsi_id = 19)
            ['nama' => 'Kabupaten Alor', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Belu', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Ende', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Flores Timur', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Lembata', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Malaka', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Manggarai', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Manggarai Barat', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Manggarai Timur', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Nagekeo', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Ngada', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Rote Ndao', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Sabu Raijua', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Sikka', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Timor Tengah Selatan', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Timor Tengah Utara', 'provinsi_id' => 19],
            ['nama' => 'Kabupaten Belu', 'provinsi_id' => 19],

                // Kota di Kalimantan Barat (provinsi_id = 20)
            ['nama' => 'Pontianak', 'provinsi_id' => 20],
            ['nama' => 'Singkawang', 'provinsi_id' => 20],

                // Kabupaten di Kalimantan Barat (provinsi_id = 20)
            ['nama' => 'Kabupaten Bengkayang', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Kapuas Hulu', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Kayong Utara', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Ketapang', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Kubu Raya', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Landak', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Melawi', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Mempawah', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Sambas', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Sanggau', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Sekadau', 'provinsi_id' => 20],
            ['nama' => 'Kabupaten Sintang', 'provinsi_id' => 20],

                // Kota di Kalimantan Tengah (provinsi_id = 21)
            ['nama' => 'Palangka Raya', 'provinsi_id' => 21],

                // Kabupaten di Kalimantan Tengah (provinsi_id = 21)
            ['nama' => 'Kabupaten Barito Selatan', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Barito Timur', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Barito Utara', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Gunung Mas', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Kapuas', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Katingan', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Kotawaringin Barat', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Kotawaringin Timur', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Lamandau', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Murung Raya', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Pulang Pisau', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Seruyan', 'provinsi_id' => 21],
            ['nama' => 'Kabupaten Sukamara', 'provinsi_id' => 21],
                // Kota di Kalimantan Selatan (provinsi_id = 22)
            ['nama' => 'Banjarbaru', 'provinsi_id' => 22],
            ['nama' => 'Banjarmasin', 'provinsi_id' => 22],

                // Kabupaten di Kalimantan Selatan (provinsi_id = 22)
            ['nama' => 'Kabupaten Balangan', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Banjar', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Barito Kuala', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Hulu Sungai Selatan', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Hulu Sungai Tengah', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Hulu Sungai Utara', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Kotabaru', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Tabalong', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Tanah Bumbu', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Tanah Laut', 'provinsi_id' => 22],
            ['nama' => 'Kabupaten Tapin', 'provinsi_id' => 22],
                // Kota di Kalimantan Timur (provinsi_id = 23)
            ['nama' => 'Balikpapan', 'provinsi_id' => 23],
            ['nama' => 'Bontang', 'provinsi_id' => 23],
            ['nama' => 'Samarinda', 'provinsi_id' => 23],

                // Kabupaten di Kalimantan Timur (provinsi_id = 23)
            ['nama' => 'Kabupaten Berau', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Kutai Barat', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Kutai Kartanegara', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Kutai Timur', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Mahakam Ulu', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Paser', 'provinsi_id' => 23],
            ['nama' => 'Kabupaten Penajam Paser Utara', 'provinsi_id' => 23],
                // Kota di Kalimantan Utara (provinsi_id = 24)
            ['nama' => 'Tarakan', 'provinsi_id' => 24],

                // Kabupaten di Kalimantan Utara (provinsi_id = 24)
            ['nama' => 'Kabupaten Bulungan', 'provinsi_id' => 24],
            ['nama' => 'Kabupaten Malinau', 'provinsi_id' => 24],
            ['nama' => 'Kabupaten Nunukan', 'provinsi_id' => 24],
            ['nama' => 'Kabupaten Tana Tidung', 'provinsi_id' => 24],
                // Kota di Sulawesi Utara (provinsi_id = 25)
            ['nama' => 'Bitung', 'provinsi_id' => 25],
            ['nama' => 'Kotamobagu', 'provinsi_id' => 25],
            ['nama' => 'Manado', 'provinsi_id' => 25],
            ['nama' => 'Tomohon', 'provinsi_id' => 25],

                // Kabupaten di Sulawesi Utara (provinsi_id = 25)
            ['nama' => 'Kabupaten Bolaang Mongondow', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Bolaang Mongondow Selatan', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Bolaang Mongondow Timur', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Bolaang Mongondow Utara', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Kepulauan Sangihe', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Kepulauan Siau Tagulandang Biaro', 'provinsi_id' => 25], // disingkat SITARO
            ['nama' => 'Kabupaten Kepulauan Talaud', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Minahasa', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Minahasa Selatan', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Minahasa Tenggara', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Minahasa Utara', 'provinsi_id' => 25],
            ['nama' => 'Kabupaten Siau Tagulandang Biaro', 'provinsi_id' => 25],


        ]);
    }
}
