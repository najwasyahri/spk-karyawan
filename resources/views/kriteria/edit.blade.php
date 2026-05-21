@extends('layouts.app')
@section('title', 'Edit Kriteria')
@section('page-title', 'Edit Kriteria')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-fill me-2" style="color:#4f46e5;"></i>Edit Kriteria: {{ $kriteria->nama }}</div>
            <div class="card-body">
                <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Kode</label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode', $kriteria->kode) }}" maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Nama Kriteria</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $kriteria->nama) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Jenis</label>
                        <select name="jenis" class="form-select">
                            <option value="benefit" {{ $kriteria->jenis === 'benefit' ? 'selected' : '' }}>Benefit</option>
                            <option value="cost"    {{ $kriteria->jenis === 'cost'    ? 'selected' : '' }}>Cost</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Bobot (%)</label>
                        <input type="number" name="bobot" class="form-control" value="{{ old('bobot', $kriteria->bobot) }}" min="0" max="100" step="0.01">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update</button>
                        <a href="{{ route('kriteria.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
