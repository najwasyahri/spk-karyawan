@extends('layouts.app')
@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-plus-fill me-2" style="color:#4f46e5;"></i>Form Tambah Karyawan
            </div>
            <div class="card-body">
                <form action="{{ route('karyawan.store') }}" method="POST">
                    @csrf

                    <h6 class="fw-bold mb-3 text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;">
                        Data Umum
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" placeholder="cth: Budi Santoso">
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Departemen <span class="text-danger">*</span></label>
                            <input type="text" name="departemen" class="form-control @error('departemen') is-invalid @enderror"
                                   value="{{ old('departemen') }}" placeholder="cth: IT, HRD">
                            @error('departemen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                                   value="{{ old('jabatan') }}" placeholder="cth: Staff, Senior">
                            @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;">
                        Nilai Kriteria (Skala 0 - 100)
                    </h6>
                    <div class="row g-3 mb-4">
                        @foreach($kriteria as $k)
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">
                                {{ $k->nama }}
                                <code class="ms-1" style="font-size:.7rem;">{{ $k->kode }}</code>
                                <span class="badge-{{ $k->jenis }} ms-1">{{ ucfirst($k->jenis) }}</span>
                            </label>
                            <input type="number" name="nilai[{{ $k->id }}]"
                                   class="form-control @error('nilai.'.$k->id) is-invalid @enderror"
                                   min="0" max="100" step="0.01"
                                   value="{{ old('nilai.'.$k->id, 80) }}"
                                   placeholder="0 - 100">
                            @error('nilai.'.$k->id)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Simpan Karyawan
                        </button>
                        <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
