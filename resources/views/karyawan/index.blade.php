@extends('layouts.app')
@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Daftar Karyawan</h5>
        <small class="text-muted">Total: {{ $karyawan->count() }} karyawan terdaftar</small>
    </div>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Karyawan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        @foreach($kriteria as $k)
                        <th title="{{ $k->nama }}">{{ $k->kode }}</th>
                        @endforeach
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($karyawan as $i => $kar)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                 style="width:34px;height:34px;background:#4f46e5;font-size:.75rem;flex-shrink:0;">
                                {{ strtoupper(substr($kar->nama, 0, 1)) }}{{ strtoupper(substr(strstr($kar->nama, ' '), 1, 1)) }}
                            </div>
                            <strong>{{ $kar->nama }}</strong>
                        </div>
                    </td>
                    <td>{{ $kar->departemen }}</td>
                    <td>{{ $kar->jabatan }}</td>
                    @foreach($kriteria as $k)
                    <td>
                        @php $nilai = $kar->getNilaiByKriteria($k->id); @endphp
                        <span class="badge" style="background:#eef2ff;color:#4f46e5;">{{ $nilai }}</span>
                    </td>
                    @endforeach
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('karyawan.edit', $kar) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $kar) }}" method="POST"
                                  onsubmit="return confirm('Hapus karyawan {{ $kar->nama }}?')">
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
                    <td colspan="{{ 4 + $kriteria->count() + 1 }}" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada data karyawan. <a href="{{ route('karyawan.create') }}">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
