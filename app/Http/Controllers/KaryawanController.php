<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('penilaian')->latest()->get();
        $kriteria = Kriteria::all();
        return view('karyawan.index', compact('karyawan', 'kriteria'));
    }

    public function create()
    {
        $kriteria = Kriteria::all();
        return view('karyawan.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'departemen'  => 'required|string|max:100',
            'jabatan'     => 'required|string|max:100',
            'nilai'       => 'required|array',
            'nilai.*'     => 'required|numeric|min:0|max:100',
        ]);

        $karyawan = Karyawan::create($request->only('nama', 'departemen', 'jabatan'));

        foreach ($request->nilai as $kriteriaId => $nilai) {
            Penilaian::create([
                'karyawan_id' => $karyawan->id,
                'kriteria_id' => $kriteriaId,
                'nilai'       => $nilai,
            ]);
        }

        return redirect()->route('karyawan.index')
            ->with('success', "Karyawan {$karyawan->nama} berhasil ditambahkan.");
    }

    public function edit(Karyawan $karyawan)
    {
        $kriteria = Kriteria::all();
        $karyawan->load('penilaian');
        return view('karyawan.edit', compact('karyawan', 'kriteria'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'departemen'  => 'required|string|max:100',
            'jabatan'     => 'required|string|max:100',
            'nilai'       => 'required|array',
            'nilai.*'     => 'required|numeric|min:0|max:100',
        ]);

        $karyawan->update($request->only('nama', 'departemen', 'jabatan'));

        foreach ($request->nilai as $kriteriaId => $nilai) {
            Penilaian::updateOrCreate(
                ['karyawan_id' => $karyawan->id, 'kriteria_id' => $kriteriaId],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('karyawan.index')
            ->with('success', "Data karyawan {$karyawan->nama} berhasil diperbarui.");
    }

    public function destroy(Karyawan $karyawan)
    {
        $nama = $karyawan->nama;
        $karyawan->delete();
        return redirect()->route('karyawan.index')
            ->with('success', "Karyawan {$nama} berhasil dihapus.");
    }
}
