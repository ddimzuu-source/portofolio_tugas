<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_data_pribadi')->insert([
            'nama' => 'Dimas Darmawan',
            'email' => 'dimas.darmawan@students.paramadina.ac.id',
            'github' => 'ddimzuu-source',
            'instagram' => 'drmwnmass',
            'kampus' => 'MIT - Computer Science',
            'angkatan' => 2025,
        ]);

        DB::table('tbl_pendidikan')->insert([
            ['nama_sekolah' => 'SMP LabSchool Jakarta', 'tahun_masuk' => 2019, 'tahun_keluar' => 2022],
            ['nama_sekolah' => 'SMA BSJ', 'tahun_masuk' => 2022, 'tahun_keluar' => 2025],
            ['nama_sekolah' => 'MIT - Computer Science', 'tahun_masuk' => 2025, 'tahun_keluar' => null],
        ]);

        DB::table('tbl_skill')->insert([
            ['nama_skill' => 'HTML'],
            ['nama_skill' => 'CSS'],
            ['nama_skill' => 'PHP'],
            ['nama_skill' => 'Python'],
            ['nama_skill' => 'Laravel'],
        ]);
    }
}