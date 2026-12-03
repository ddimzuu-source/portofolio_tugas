<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProyekSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_portofolio')->insert([
            [
                'judul' => 'Portfolio Website',
                'deskripsi' => 'Personal portfolio website built with HTML, Bootstrap, then migrated to Laravel with MySQL database.',
                'link' => 'https://github.com/ddimzuu-source',
                'teknologi' => 'Laravel, MySQL, Bootstrap',
            ],
            [
                'judul' => 'Ziggy',
                'deskripsi' => 'Local AI agent for CachyOS system administration.',
                'link' => 'https://github.com/ddimzuu-source/ziggy',
                'teknologi' => 'Python, AI/ML',
            ],
            [
                'judul' => 'Web Assignment',
                'deskripsi' => 'Various web programming assignments from college.',
                'link' => 'https://github.com/ddimzuu-source',
                'teknologi' => 'HTML, CSS, PHP',
            ],
        ]);
    }
}