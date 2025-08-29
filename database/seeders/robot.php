<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class robot extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('robots')->insert([
            [
                'nama' => 'Robot A',
                'type' => 'Android',
                'tahun_keluar' => "2023-02-02",
            ],
            [
                'nama' => 'Robot B',
                'type' => 'Cyborg',
                'tahun_keluar' => "2023-02-02",
            ],
            [
                'nama' => 'Robot C',
                'type' => 'Humanoid',
                'tahun_keluar' => "2023-02-02",
            ],
        ]);

    }
}
