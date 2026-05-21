<?php

namespace App\Services;

use App\Models\Karyawan;
use App\Models\Kriteria;

class SAWService
{
    /**
     * Menghitung seluruh proses metode SAW dan mengembalikan hasil lengkap.
     */
    public function hitung(): array
    {
        $karyawanList = Karyawan::with('penilaian')->get();
        $kriteriaList = Kriteria::all();

        if ($karyawanList->isEmpty() || $kriteriaList->isEmpty()) {
            return [
                'karyawan'   => $karyawanList,
                'kriteria'   => $kriteriaList,
                'matriks'    => [],
                'normalisasi' => [],
                'preferensi' => [],
                'ranking'    => [],
            ];
        }

        // 1. Bangun matriks keputusan
        $matriks = [];
        foreach ($karyawanList as $k) {
            $row = [];
            foreach ($kriteriaList as $kr) {
                $row[$kr->id] = (float) $k->getNilaiByKriteria($kr->id);
            }
            $matriks[$k->id] = $row;
        }

        // 2. Hitung nilai max/min per kriteria
        $maxMin = [];
        foreach ($kriteriaList as $kr) {
            $kolom = array_column($matriks, $kr->id);
            $maxMin[$kr->id] = [
                'max' => max($kolom),
                'min' => min($kolom),
            ];
        }

        // 3. Normalisasi matriks (R)
        $normalisasi = [];
        foreach ($karyawanList as $k) {
            $row = [];
            foreach ($kriteriaList as $kr) {
                $nilai = $matriks[$k->id][$kr->id];
                if ($kr->jenis === 'benefit') {
                    $maks = $maxMin[$kr->id]['max'];
                    $row[$kr->id] = $maks > 0 ? round($nilai / $maks, 4) : 0;
                } else {
                    // cost: semakin kecil semakin baik
                    $min = $maxMin[$kr->id]['min'];
                    $row[$kr->id] = $nilai > 0 ? round($min / $nilai, 4) : 0;
                }
            }
            $normalisasi[$k->id] = $row;
        }

        // 4. Hitung nilai preferensi (V)
        $totalBobot = $kriteriaList->sum('bobot');
        $preferensi = [];
        foreach ($karyawanList as $k) {
            $v = 0;
            foreach ($kriteriaList as $kr) {
                $bobotNormal = $totalBobot > 0 ? $kr->bobot / $totalBobot : 0;
                $v += $bobotNormal * $normalisasi[$k->id][$kr->id];
            }
            $preferensi[$k->id] = round($v, 4);
        }

        // 5. Buat ranking
        $ranking = $karyawanList->map(function ($k) use ($preferensi) {
            return [
                'karyawan' => $k,
                'skor'     => $preferensi[$k->id],
            ];
        })->sortByDesc('skor')->values()->map(function ($item, $index) {
            $item['rank'] = $index + 1;
            return $item;
        });

        return [
            'karyawan'    => $karyawanList,
            'kriteria'    => $kriteriaList,
            'matriks'     => $matriks,
            'maxMin'      => $maxMin,
            'normalisasi' => $normalisasi,
            'preferensi'  => $preferensi,
            'ranking'     => $ranking,
            'totalBobot'  => $totalBobot,
        ];
    }
}
