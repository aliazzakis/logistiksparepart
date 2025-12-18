@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit me-2"></i> Edit Lokasi</h3>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Nama Lokasi *</label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                           value="{{ old('nama', $location->nama) }}" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Tipe *</label>
                    <select name="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                        <option value="depot" {{ old('tipe', $location->tipe) == 'depot' ? 'selected' : '' }}>Depot (Gudang)</option>
                        <option value="customer" {{ old('tipe', $location->tipe) == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $location->alamat) }}</textarea>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.00000001" name="latitude" class="form-control @error('latitude') is-invalid @enderror" 
                           value="{{ old('latitude', $location->latitude) }}">
                    @error('latitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.00000001" name="longitude" class="form-control @error('longitude') is-invalid @enderror" 
                           value="{{ old('longitude', $location->longitude) }}">
                    @error('longitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update
        </button>
    </form>
</div>
@endsection
