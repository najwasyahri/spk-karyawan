@extends('layouts.app')
@section('title', 'Proses SAW')
@section('page-title', 'Proses Perhitungan SAW')

@section('content')
@if($karyawan->isEmpty() || $kriteria->isEmpty())
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Data belum lengkap. Pastikan sudah menambahkan
    <a href="{{ route('karyawan.index') }}">karyawan</a> dan
    <a href="{{ route('kriteria.index') }}">kriteria</a>.
</div>
@else

{{-- Langkah 1: Matriks Keputusan --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="badge bg-primary me-2">Langkah 1</span>
        Matriks Keputusan (X)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        @foreach($kriteria as $k)
                        <th class="text-center">
                            {{ $k->kode }}<br>
                            <small class="fw-normal text-muted">{{ $k->nama }}</small><br>
                            <span class="badge-{{ $k->jenis }}" style="font-size:.65rem;">{{ ucfirst($k->jenis) }}</span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($karyawan as $kar)
                <tr>
                    <td class="fw-semibold">{{ $kar->nama }}</td>
                    @foreach($kriteria as $k)
                    <td class="text-center">{{ $matriks[$kar->id][$k->id] }}</td>
                    @endforeach
                </tr>
                @endforeach
                <tr class="table-light">
                    <td class="fw-bold">Max</td>
                    @foreach($kriteria as $k)
                    <td class="text-center fw-bold text-success">{{ $maxMin[$k->id]['max'] }}</td>
                    @endforeach
                </tr>
                <tr class="table-light">
                    <td class="fw-bold">Min</td>
                    @foreach($kriteria as $k)
                    <td class="text-center fw-bold text-danger">{{ $maxMin[$k->id]['min'] }}</td>
                    @endforeach
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Langkah 2: Normalisasi --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="badge bg-primary me-2">Langkah 2</span>
        Matriks Ternormalisasi (R)
        <small class="fw-normal ms-2 text-muted">Benefit: r = x/max(x) &nbsp;|&nbsp; Cost: r = min(x)/x</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        @foreach($kriteria as $k)
                        <th class="text-center">{{ $k->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($karyawan as $kar)
                <tr>
                    <td class="fw-semibold">{{ $kar->nama }}</td>
                    @foreach($kriteria as $k)
                    @php
                        $r = $normalisasi[$kar->id][$k->id];
                        $color = $r == 1 ? 'text-success fw-bold' : ($r >= 0.8 ? 'text-primary' : '');
                    @endphp
                    <td class="text-center {{ $color }}">{{ number_format($r, 4) }}</td>
                    @endforeach
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Langkah 3: Nilai Preferensi --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="badge bg-primary me-2">Langkah 3</span>
        Nilai Preferensi — V<sub>i</sub> = Σ (W<sub>j</sub> × R<sub>ij</sub>)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        @foreach($kriteria as $k)
                        <th class="text-center">
                            W×R ({{ $k->kode }})<br>
                            <small class="fw-normal text-muted">W={{ $k->bobot }}%</small>
                        </th>
                        @endforeach
                        <th class="text-center">V (Total)</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($karyawan as $kar)
                @php $w = $totalBobot > 0 ? $kriteria->mapWithKeys(fn($k) => [$k->id => $k->bobot / $totalBobot]) : collect(); @endphp
                <tr>
                    <td class="fw-semibold">{{ $kar->nama }}</td>
                    @foreach($kriteria as $k)
                    <td class="text-center text-muted" style="font-size:.8rem;">
                        {{ number_format($normalisasi[$kar->id][$k->id] * ($w[$k->id] ?? 0), 4) }}
                    </td>
                    @endforeach
                    <td class="text-center fw-bold" style="color:#4f46e5;">
                        {{ number_format($preferensi[$kar->id], 4) }}
                    </td>
                </tr>
                @endforeach
                <tr class="table-light">
                    <td class="fw-bold">Bobot (W)</td>
                    @foreach($kriteria as $k)
                    <td class="text-center fw-bold">{{ $k->bobot }}%</td>
                    @endforeach
                    <td class="text-center text-muted" style="font-size:.75rem;">Total Bobot: {{ $totalBobot }}%</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="text-end">
    <a href="{{ route('hasil.ranking') }}" class="btn btn-primary">
        Lihat Hasil Ranking <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
@endif
@endsection
