@extends('layouts.app')
@section('title', 'Tambah Kriteria')
@section('page-title', 'Tambah Kriteria')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle-fill me-2" style="color:#16a34a;"></i>Form Tambah Kriteria</div>
            <div class="card-body">
                <form action="{{ route('kriteria.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Kode Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                               value="{{ old('kode', $nextKode ?? '') }}" placeholder="cth: C1, C2, C3..." maxlength="10">
                        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="cth: Kinerja, Kedisiplinan...">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Jenis Kriteria <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select">
                            <option value="benefit" {{ old('jenis') === 'benefit' ? 'selected' : '' }}>Benefit (semakin besar semakin baik)</option>
                            <option value="cost"    {{ old('jenis') === 'cost'    ? 'selected' : '' }}>Cost (semakin kecil semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Bobot (%) <span class="text-danger">*</span></label>
                        <input type="number" name="bobot" class="form-control @error('bobot') is-invalid @enderror"
                               value="{{ old('bobot') }}" min="0" max="100" step="0.01" placeholder="0 - 100">
                        <div class="form-text">Total bobot semua kriteria harus = 100%</div>
                        @error('bobot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                        <a href="{{ route('kriteria.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
