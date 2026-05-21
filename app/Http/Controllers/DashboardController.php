<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Services\SAWService;

class DashboardController extends Controller
{
    public function index(SAWService $saw)
    {
        $data = $saw->hitung();
        $totalKaryawan = Karyawan::count();
        $totalKriteria = Kriteria::count();
        $totalBobot    = Kriteria::sum('bobot');

        $pemenang = null;
        if (!empty($data['ranking']) && $data['ranking']->isNotEmpty()) {
            $pemenang = $data['ranking']->first();
        }

        return view('dashboard', compact(
            'totalKaryawan', 'totalKriteria', 'totalBobot', 'pemenang', 'data'
        ));
    }
}
