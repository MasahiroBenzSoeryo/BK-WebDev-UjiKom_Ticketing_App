<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasis = [
            ['nama_lokasi' => 'Taman Kota'],
            ['nama_lokasi' => 'Aula Kampus'],
            ['nama_lokasi' => 'Panggung Outdoor'],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create(['nama_lokasi' => $lokasi['nama_lokasi']]);
        }
    }
}
