<?php

namespace Database\Seeders;

use App\Models\Sarana;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Sarana::query()->delete();

        Sarana::insert([
            [
                'nama' => 'Gedung Perpustakaan',
                'kategori' => 'Gedung',
                'lokasi' => 'Blok A',
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'keterangan' => 'Gedung perpustakaan utama kampus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Laboratorium Komputer',
                'kategori' => 'Laboratorium',
                'lokasi' => 'Gedung B - Lantai 2',
                'jumlah' => 30,
                'kondisi' => 'Baik',
                'keterangan' => 'Laboratorium untuk praktikum pemrograman dan jaringan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Lapangan Olahraga',
                'kategori' => 'Lapangan',
                'lokasi' => 'Area Tengah Kampus',
                'jumlah' => 2,
                'kondisi' => 'Rusak Ringan',
                'keterangan' => 'Lapangan multifungsi untuk kegiatan olahraga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
