@extends('layouts.app')
@section('title', 'Kriteria & Bobot')
@section('page-title', 'Kriteria & Bobot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Kriteria Penilaian</h5>
        <small class="text-muted">
            Total bobot: <strong>{{ number_format($totalBobot, 2) }}%</strong>
            @if(abs($totalBobot - 100) < 0.01)
                <span class="badge bg-success ms-1">Valid</span>
            @else
                <span class="badge bg-warning text-dark ms-1">Harus = 100%</span>
            @endif
        </small>
    </div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kriteria
    </a>
</div>

@if(abs($totalBobot - 100) > 0.01 && $kriteria->count() > 0)
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Total bobot saat ini <strong>{{ number_format($totalBobot, 2) }}%</strong>. Pastikan total bobot = 100% agar perhitungan SAW valid.
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Jenis</th>
                    <th>Bobot (%)</th>
                    <th>Visual Bobot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kriteria as $k)
            <tr>
                <td><code>{{ $k->kode }}</code></td>
                <td class="fw-semibold">{{ $k->nama }}</td>
                <td>
                    <span class="badge-{{ $k->jenis }}">{{ ucfirst($k->jenis) }}</span>
                    <div class="text-muted" style="font-size:.7rem;">
                        {{ $k->jenis === 'benefit' ? 'Semakin besar semakin baik' : 'Semakin kecil semakin baik' }}
                    </div>
                </td>
                <td><strong>{{ $k->bobot }}%</strong></td>
                <td style="min-width:120px;">
                    <div class="score-bar">
                        <div class="score-fill" style="width:{{ $k->bobot }}%;"></div>
                    </div>
                    <div class="text-muted" style="font-size:.7rem;">{{ $k->bobot }}% dari 100%</div>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('kriteria.edit', $k) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('kriteria.destroy', $k) }}" method="POST"
                              onsubmit="return confirm('Hapus kriteria {{ $k->nama }}? Data penilaian terkait juga akan terhapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Belum ada kriteria. <a href="{{ route('kriteria.create') }}">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
