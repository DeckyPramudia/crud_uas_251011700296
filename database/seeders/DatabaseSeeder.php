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
            ['SR-001', 'Gedung Perpustakaan', 'Gedung', 'Baik', 'Lantai 1, Gedung A'],
            ['SR-002', 'Laboratorium Komputer', 'Ruang', 'Baik', 'Gedung R, Ruang 201'],
            ['SR-003', 'Lapangan Olahraga', 'Lapangan', 'Rusak Ringan', 'Area Barat Gedung'],
            ['SR-004', 'Ruang Kelas A101', 'Ruang', 'Baik', 'Gedung A, Lantai 1'],
            ['SR-005', 'Kendaraan Operasional', 'Kendaraan', 'Rusak Ringan', 'Parkir Utama'],
        ];

        foreach ($sarana as [$idSarana, $nama, $jenis, $kondisi, $lokasi]) {
            $item = DataSaranaPrasarana::firstOrCreate(
                ['id_sarana' => $idSarana],
                [
                    'gambar' => 'sarana/placeholder.svg',
                    'nama_sarana' => $nama,
                    'jenis' => $jenis,
                    'kondisi' => $kondisi,
                    'lokasi' => $lokasi,
                ]
            );

            $item->update([
                'nama_sarana' => $nama,
                'jenis' => $jenis,
                'kondisi' => $kondisi,
                'lokasi' => $lokasi,
            ]);
        }

        $this->call(SaranaGambarSeeder::class);
    }
}
