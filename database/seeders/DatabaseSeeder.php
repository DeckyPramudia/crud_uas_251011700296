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
                'id_sarana' => 'SR-001',
                'nama' => 'Gedung Perpustakaan',
                'kategori' => 'Gedung',
                'gambar' => 'sarana/gedung-perpustakaan.webp',
                'lokasi' => 'Lantai 7, Gedung Utama',
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'keterangan' => 'Gedung perpustakaan utama kampus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sarana' => 'SR-002',
                'nama' => 'Laboratorium Komputer',
                'kategori' => 'Ruang',
                'gambar' => 'sarana/laboratorium-komputer.jpg',
                'lokasi' => 'Gedung R, Ruang 201',
                'jumlah' => 30,
                'kondisi' => 'Baik',
                'keterangan' => 'Laboratorium untuk praktikum pemrograman dan jaringan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sarana' => 'SR-003',
                'nama' => 'Lapangan Olahraga',
                'kategori' => 'Lapangan',
                'gambar' => 'sarana/lapangan-olahraga.webp',
                'lokasi' => 'Area Barat Gedung',
                'jumlah' => 2,
                'kondisi' => 'Rusak Ringan',
                'keterangan' => 'Lapangan multifungsi untuk kegiatan olahraga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sarana' => 'SR-004',
                'nama' => 'Ruang Kelas 03SIFE003',
                'kategori' => 'Ruang',
                'gambar' => 'sarana/ruang-kelas-a101.jpg',
                'lokasi' => 'Gedung B, Lantai 9',
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'keterangan' => 'Ruang kelas 03SIFE003.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_sarana' => 'SR-005',
                'nama' => 'Kendaraan Operasional',
                'kategori' => 'Kendaraan',
                'gambar' => 'sarana/kendaraan-operasional.webp',
                'lokasi' => 'Parkir Utama',
                'jumlah' => 1,
                'kondisi' => 'Rusak Ringan',
                'keterangan' => 'Kendaraan operasional kampus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
