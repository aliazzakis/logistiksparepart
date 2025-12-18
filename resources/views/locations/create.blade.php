@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus me-2"></i> Tambah Lokasi Baru</h3>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Nama Lokasi *</label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                           value="{{ old('nama') }}" placeholder="Gudang Pusat / Bengkel ABC" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Tipe *</label>
                    <select name="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                        <option value="depot" {{ old('tipe') == 'depot' ? 'selected' : '' }}>Depot (Gudang)</option>
                        <option value="customer" {{ old('tipe') == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap...">{{ old('alamat') }}</textarea>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.00000001" name="latitude" class="form-control @error('latitude') is-invalid @enderror" 
                           value="{{ old('latitude') }}" placeholder="-6.9147">
                    @error('latitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.00000001" name="longitude" class="form-control @error('longitude') is-invalid @enderror" 
                           value="{{ old('longitude') }}" placeholder="107.6098">
                    @error('longitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
        </button>
    </form>
</div>
@endsection
