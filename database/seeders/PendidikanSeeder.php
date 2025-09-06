<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendidikanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pendidikans = [
            'Tidak Sekolah',
            'SD',
            'SMP',
            'SMA/SMK',
            'D1',
            'D2',
            'D3',
            'S1',
            'S2',
            'S3'
        ];

        foreach ($pendidikans as $pendidikan) {
            DB::table('pendidikans')->insert([
                'nama' => $pendidikan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
