<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder Kriteria
        $kriteriaData = [
            ['kode' => 'C1', 'nama' => 'Kinerja',       'jenis' => 'benefit', 'bobot' => 30],
            ['kode' => 'C2', 'nama' => 'Kedisiplinan',  'jenis' => 'benefit', 'bobot' => 25],
            ['kode' => 'C3', 'nama' => 'Kerjasama Tim', 'jenis' => 'benefit', 'bobot' => 20],
            ['kode' => 'C4', 'nama' => 'Inovasi',       'jenis' => 'benefit', 'bobot' => 15],
            ['kode' => 'C5', 'nama' => 'Kehadiran',     'jenis' => 'benefit', 'bobot' => 10],
        ];

        foreach ($kriteriaData as $k) {
            Kriteria::create($k);
        }

        // Seeder Karyawan + Nilai
        $karyawanData = [
            ['nama' => 'Budi Santoso',  'departemen' => 'IT',      'jabatan' => 'Staff Senior',  'nilai' => [85, 90, 80, 70, 95]],
            ['nama' => 'Siti Rahayu',   'departemen' => 'HRD',     'jabatan' => 'Supervisor',    'nilai' => [90, 85, 95, 80, 88]],
            ['nama' => 'Andi Wijaya',   'departemen' => 'Sales',   'jabatan' => 'Staff',         'nilai' => [75, 80, 85, 90, 80]],
            ['nama' => 'Dewi Lestari',  'departemen' => 'Finance', 'jabatan' => 'Staff',         'nilai' => [88, 92, 78, 85, 90]],
            ['nama' => 'Rizki Pratama', 'departemen' => 'IT',      'jabatan' => 'Senior Dev',    'nilai' => [95, 88, 90, 92, 85]],
        ];

        $kriteriaIds = Kriteria::pluck('id')->toArray();

        foreach ($karyawanData as $data) {
            $karyawan = Karyawan::create([
                'nama'        => $data['nama'],
                'departemen'  => $data['departemen'],
                'jabatan'     => $data['jabatan'],
            ]);

            foreach ($data['nilai'] as $index => $nilai) {
                Penilaian::create([
                    'karyawan_id' => $karyawan->id,
                    'kriteria_id' => $kriteriaIds[$index],
                    'nilai'       => $nilai,
                ]);
            }
        }
    }
}
