@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="icon-box" style="background:#eef2ff;">
                    <i class="bi bi-people-fill" style="color:#4f46e5;"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem;">Total</span>
            </div>
            <div class="fs-3 fw-bold">{{ $totalKaryawan }}</div>
            <div class="text-muted" style="font-size:.8rem;">Karyawan</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="icon-box" style="background:#f0fdf4;">
                    <i class="bi bi-list-check" style="color:#16a34a;"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem;">Total</span>
            </div>
            <div class="fs-3 fw-bold">{{ $totalKriteria }}</div>
            <div class="text-muted" style="font-size:.8rem;">Kriteria</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="icon-box" style="background:#fefce8;">
                    <i class="bi bi-percent" style="color:#ca8a04;"></i>
                </div>
                @php $valid = abs($totalBobot - 100) < 0.01; @endphp
                <span class="badge {{ $valid ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:.7rem;">
                    {{ $valid ? 'Valid' : 'Cek Bobot' }}
                </span>
            </div>
            <div class="fs-3 fw-bold">{{ number_format($totalBobot, 1) }}%</div>
            <div class="text-muted" style="font-size:.8rem;">Total Bobot Kriteria</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="icon-box" style="background:#fdf4ff;">
                    <i class="bi bi-trophy-fill" style="color:#9333ea;"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem;">Terbaik</span>
            </div>
            @if($pemenang)
                <div class="fw-bold" style="font-size:1rem;">{{ $pemenang['karyawan']->nama }}</div>
                <div class="text-muted" style="font-size:.8rem;">Skor: {{ number_format($pemenang['skor'] * 100, 2) }}</div>
            @else
                <div class="text-muted" style="font-size:.85rem;">Belum ada data</div>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Pemenang --}}
    @if($pemenang)
    <div class="col-lg-4">
        <div class="winner-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="winner-avatar">
                    {{ strtoupper(substr($pemenang['karyawan']->nama, 0, 1)) }}{{ strtoupper(substr(strstr($pemenang['karyawan']->nama, ' '), 1, 1)) }}
                </div>
                <div>
                    <div style="font-size:.7rem;opacity:.8;">🏆 KARYAWAN TERBAIK</div>
                    <div class="fw-bold fs-5">{{ $pemenang['karyawan']->nama }}</div>
                    <div style="font-size:.8rem;opacity:.8;">{{ $pemenang['karyawan']->departemen }} • {{ $pemenang['karyawan']->jabatan }}</div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="font-size:.75rem;opacity:.8;">Nilai SAW</div>
                    <div class="fs-3 fw-bold">{{ number_format($pemenang['skor'] * 100, 2) }}</div>
                </div>
                <a href="{{ route('hasil.ranking') }}" class="btn btn-light btn-sm fw-bold" style="color:#4f46e5;">
                    Lihat Ranking <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- Ranking Top 5 --}}
    <div class="{{ $pemenang ? 'col-lg-8' : 'col-12' }}">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart-fill me-2" style="color:#4f46e5;"></i>Top Ranking Karyawan</span>
                <a href="{{ route('hasil.ranking') }}" class="btn btn-sm" style="background:#eef2ff;color:#4f46e5;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($data['ranking']->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data untuk dihitung
                    </div>
                @else
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th>Rank</th><th>Nama</th><th>Departemen</th><th>Nilai SAW</th><th>Skor</th>
                    </tr></thead>
                    <tbody>
                    @foreach($data['ranking']->take(5) as $item)
                    @php
                        $rankClass = $item['rank'] == 1 ? 'rank-badge-1' : ($item['rank'] == 2 ? 'rank-badge-2' : ($item['rank'] == 3 ? 'rank-badge-3' : ''));
                        $maxSkor = $data['ranking']->first()['skor'];
                        $pct = $maxSkor > 0 ? ($item['skor'] / $maxSkor * 100) : 0;
                    @endphp
                    <tr>
                        <td><span class="badge {{ $rankClass }} rounded-pill">#{{ $item['rank'] }}</span></td>
                        <td class="fw-semibold">{{ $item['karyawan']->nama }}</td>
                        <td><span class="text-muted">{{ $item['karyawan']->departemen }}</span></td>
                        <td><span class="fw-bold" style="color:#4f46e5;">{{ number_format($item['skor'] * 100, 2) }}</span></td>
                        <td style="min-width:100px;">
                            <div class="score-bar">
                                <div class="score-fill" style="width:{{ $pct }}%;"></div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Kriteria Info --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-check me-2" style="color:#16a34a;"></i>Kriteria Penilaian</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Bobot</th></tr></thead>
                    <tbody>
                    @forelse($data['kriteria'] as $k)
                    <tr>
                        <td><code>{{ $k->kode }}</code></td>
                        <td>{{ $k->nama }}</td>
                        <td><span class="badge-{{ $k->jenis }}">{{ ucfirst($k->jenis) }}</span></td>
                        <td><strong>{{ $k->bobot }}%</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kriteria</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Metode SAW Info --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-info-circle me-2" style="color:#4f46e5;"></i>Tentang Metode SAW</div>
            <div class="card-body">
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                         style="width:28px;height:28px;background:#4f46e5;font-size:.75rem;">1</div>
                    <div style="font-size:.85rem;"><strong>Input Matriks Keputusan</strong> — Nilai setiap karyawan untuk tiap kriteria.</div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                         style="width:28px;height:28px;background:#4f46e5;font-size:.75rem;">2</div>
                    <div style="font-size:.85rem;"><strong>Normalisasi</strong> — Benefit: r = x/max(x) &nbsp;|&nbsp; Cost: r = min(x)/x</div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                         style="width:28px;height:28px;background:#4f46e5;font-size:.75rem;">3</div>
                    <div style="font-size:.85rem;"><strong>Nilai Preferensi</strong> — V<sub>i</sub> = Σ (W<sub>j</sub> × R<sub>ij</sub>)</div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                         style="width:28px;height:28px;background:#4f46e5;font-size:.75rem;">4</div>
                    <div style="font-size:.85rem;"><strong>Ranking</strong> — Karyawan dengan nilai V tertinggi = terbaik.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
