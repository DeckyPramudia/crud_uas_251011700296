<?php

namespace Database\Seeders;

use App\Models\DataSaranaPrasarana;
use App\Models\User;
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
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => 'admin123',
            ]
        );
        User::updateOrCreate(
            ['username' => 'decky'],
            [
                'name' => 'Decky',
                'email' => 'decky@example.com',
                'password' => 'decky123',
            ]
        );

        $sarana = [
            ['SR-001', 'Gedung Perpustakaan', 'Gedung', 'Baik', 'Lantai 7, Gedung Utama', 'sarana/gedung-perpustakaan.webp'],
            ['SR-002', 'Laboratorium Komputer', 'Ruang', 'Baik', 'Gedung R, Ruang 201', 'sarana/laboratorium-komputer.jpg'],
            ['SR-003', 'Lapangan Olahraga', 'Lapangan', 'Rusak Ringan', 'Area Barat Gedung', 'sarana/lapangan-olahraga.webp'],
            ['SR-004', 'Ruang Kelas 03SIFE003', 'Ruang', 'Baik', 'Gedung B, Lantai 9', 'sarana/ruang-kelas-a101.jpg'],
            ['SR-005', 'Kendaraan Operasional', 'Kendaraan', 'Rusak Ringan', 'Parkir Utama', 'sarana/kendaraan-operasional.webp'],
        ];

        foreach ($sarana as [$idSarana, $nama, $jenis, $kondisi, $lokasi, $gambar]) {
            $item = DataSaranaPrasarana::firstOrCreate(
                ['id_sarana' => $idSarana],
                [
                    'gambar' => $gambar,
                    'nama_sarana' => $nama,
                    'jenis' => $jenis,
                    'kondisi' => $kondisi,
                    'lokasi' => $lokasi,
                ]
            );

            $item->update([
                'gambar' => $gambar,
                'nama_sarana' => $nama,
                'jenis' => $jenis,
                'kondisi' => $kondisi,
                'lokasi' => $lokasi,
            ]);
        }

        $this->call(SaranaGambarSeeder::class);
    }
}
