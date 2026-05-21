<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();
        $totalBobot = $kriteria->sum('bobot');
        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function create()
    {
        $nextKode = 'C' . (Kriteria::count() + 1);
        return view('kriteria.create', compact('nextKode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'  => 'required|string|max:10|unique:kriteria,kode',
            'nama'  => 'required|string|max:100',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:100',
        ]);

        Kriteria::create($request->only('kode', 'nama', 'jenis', 'bobot'));

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteri)
    {
        return view('kriteria.edit', ['kriteria' => $kriteri]);
    }

    public function update(Request $request, Kriteria $kriteri)
    {
        $request->validate([
            'kode'  => 'required|string|max:10|unique:kriteria,kode,' . $kriteri->id,
            'nama'  => 'required|string|max:100',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:100',
        ]);

        $kriteri->update($request->only('kode', 'nama', 'jenis', 'bobot'));

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteri)
    {
        $kriteri->delete();
        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}
