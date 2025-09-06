<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PekerjaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pekerjaans = [
            'Pelajar/Mahasiswa',
            'PNS',
            'Pegawai Swasta',
            'Wiraswasta',
            'TNI/Polri',
            'Petani',
            'Nelayan',
            'Ibu Rumah Tangga',
            'Buruh',
            'Guru/Dosen',
            'Dokter',
            'Pengangguran',
            'Lainnya'
        ];

        foreach ($pekerjaans as $pekerjaan) {
            DB::table('pekerjaans')->insert([
                'nama' => $pekerjaan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
