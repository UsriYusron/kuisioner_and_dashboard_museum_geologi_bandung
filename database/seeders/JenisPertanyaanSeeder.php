<?php

namespace Database\Seeders;

use App\Models\JenisPertanyaan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JenisPertanyaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            // Pastikan baris ini ada
            JenisPertanyaanSeeder::class,

            // Panggil seeder lain jika ada...
            // UserSeeder::class,
        ]);

        JenisPertanyaan::create([
            'jenis_pertanyaan' => 'Survei Kepuasan Masyarakat (SKM)',
            'desk' => 'Responden memilih salah satu dari beberapa pilihan.'
        ]);

        JenisPertanyaan::create([
            'jenis_pertanyaan' => 'Survei Indeks Persepsi Korupsi (IPK)',
            'desk' => 'Dalam rangka meningkatkan pembangunan Zona Integritas Menuju Wilayah Bebas Korupsi dan Wilayah
                    Birokrasi Bersih Melayani, kami mohon kiranya kesediaan Bapak/Ibu untuk menjawab pertanyaan di bawah
                    ini sesuai dengan keadaan sebenarnya.'
        ]);
    }
}
