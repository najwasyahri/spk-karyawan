@extends('layouts.app')
@section('title', 'Hasil Ranking')
@section('page-title', 'Hasil Ranking Karyawan Terbaik')

@push('styles')
<style>
.podium { display: flex; align-items: flex-end; justify-content: center; gap: 12px; margin: 1.5rem 0; }
.podium-item { text-align: center; }
.podium-block {
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; font-weight: 700; color: white;
    border-radius: 8px 8px 0 0;
}
.p1 { background: #eab308; width: 110px; height: 90px; }
.p2 { background: #94a3b8; width: 90px;  height: 70px; }
.p3 { background: #f97316; width: 90px;  height: 55px; }
.podium-name { font-size: .75rem; font-weight: 600; margin-top: 6px; }
.podium-score { font-size: .7rem; color: #6b7280; }
</style>
@endpush

@section('content')
@if($ranking->isEmpty())
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Belum ada data. Tambahkan <a href="{{ route('karyawan.index') }}">karyawan</a> dan <a href="{{ route('kriteria.index') }}">kriteria</a> terlebih dahulu.
</div>
@else

{{-- Pemenang --}}
@php $top = $ranking->first(); @endphp
<div class="winner-card mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="winner-avatar fs-3">
            {{ strtoupper(substr($top['karyawan']->nama, 0, 1)) }}{{ strtoupper(substr(strstr($top['karyawan']->nama, ' '), 1, 1)) }}
        </div>
        <div class="flex-grow-1">
            <div style="font-size:.7rem;opacity:.8;margin-bottom:2px;">🏆 KARYAWAN TERBAIK PERIODE INI</div>
            <div class="fs-4 fw-bold">{{ $top['karyawan']->nama }}</div>
            <div style="font-size:.85rem;opacity:.8;">{{ $top['karyawan']->departemen }} • {{ $top['karyawan']->jabatan }}</div>
        </div>
        <div class="text-end">
            <div style="font-size:.75rem;opacity:.8;">Nilai SAW</div>
            <div class="fw-bold" style="font-size:2.5rem;line-height:1;">{{ number_format($top['skor'] * 100, 2) }}</div>
            <div style="font-size:.7rem;opacity:.7;">dari 100</div>
        </div>
    </div>
</div>

{{-- Podium Top 3 --}}
@if($ranking->count() >= 3)
<div class="card mb-4">
    <div class="card-header text-center"><i class="bi bi-trophy-fill me-2" style="color:#eab308;"></i>Podium Top 3</div>
    <div class="card-body">
        <div class="podium">
            {{-- Rank 2 --}}
            @php $r2 = $ranking->get(1); @endphp
            <div class="podium-item">
                <div class="podium-block p2">2</div>
                <div class="podium-name">{{ explode(' ', $r2['karyawan']->nama)[0] }}</div>
                <div class="podium-score">{{ number_format($r2['skor'] * 100, 2) }}</div>
            </div>
            {{-- Rank 1 --}}
            <div class="podium-item">
                <div class="podium-block p1">🥇</div>
                <div class="podium-name">{{ explode(' ', $top['karyawan']->nama)[0] }}</div>
                <div class="podium-score">{{ number_format($top['skor'] * 100, 2) }}</div>
            </div>
            {{-- Rank 3 --}}
            @php $r3 = $ranking->get(2); @endphp
            <div class="podium-item">
                <div class="podium-block p3">3</div>
                <div class="podium-name">{{ explode(' ', $r3['karyawan']->nama)[0] }}</div>
                <div class="podium-score">{{ number_format($r3['skor'] * 100, 2) }}</div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Tabel Ranking Lengkap --}}
<div class="card">
    <div class="card-header">
        <i class="bi bi-bar-chart-fill me-2" style="color:#4f46e5;"></i>Tabel Ranking Lengkap
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    @foreach($kriteria as $k)
                    <th class="text-center">{{ $k->kode }}</th>
                    @endforeach
                    <th class="text-center">Nilai SAW</th>
                    <th>Skor Visual</th>
                </tr>
            </thead>
            <tbody>
            @foreach($ranking as $item)
            @php
                $rank = $item['rank'];
                $badgeClass = $rank == 1 ? 'rank-badge-1' : ($rank == 2 ? 'rank-badge-2' : ($rank == 3 ? 'rank-badge-3' : 'bg-light text-secondary'));
                $maxSkor = $ranking->first()['skor'];
                $pct = $maxSkor > 0 ? ($item['skor'] / $maxSkor * 100) : 0;
            @endphp
            <tr @if($rank==1) style="background:#fffbeb;" @endif>
                <td>
                    <span class="badge {{ $badgeClass }} rounded-pill px-3">
                        @if($rank==1) 🥇 @elseif($rank==2) 🥈 @elseif($rank==3) 🥉 @else #{{ $rank }} @endif
                    </span>
                </td>
                <td class="fw-semibold">{{ $item['karyawan']->nama }}</td>
                <td>{{ $item['karyawan']->departemen }}</td>
                <td>{{ $item['karyawan']->jabatan }}</td>
                @foreach($kriteria as $k)
                <td class="text-center" style="font-size:.85rem;">
                    {{ $matriks[$item['karyawan']->id][$k->id] ?? '-' }}
                </td>
                @endforeach
                <td class="text-center">
                    <strong style="color:#4f46e5;font-size:1rem;">{{ number_format($item['skor'] * 100, 2) }}</strong>
                </td>
                <td style="min-width:130px;">
                    <div class="score-bar">
                        <div class="score-fill" style="width:{{ $pct }}%;"></div>
                    </div>
                    <div class="text-muted" style="font-size:.7rem;">{{ number_format($pct, 1) }}%</div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end mt-3">
    <a href="{{ route('hasil.proses') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-calculator me-1"></i>Lihat Proses SAW
    </a>
    <a href="{{ route('karyawan.create') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Tambah Karyawan
    </a>
</div>
@endif
@endsection
