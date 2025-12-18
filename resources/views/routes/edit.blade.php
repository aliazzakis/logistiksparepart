@extends('layouts.app')

@section('title', 'Edit Rute')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit me-2"></i> Edit Rute</h3>
        <a href="{{ route('routes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('routes.update', $route) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Lokasi Asal *</label>
                    <select name="origin_id" class="form-control @error('origin_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('origin_id', $route->origin_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->nama }} ({{ $location->tipe }})
                            </option>
                        @endforeach
                    </select>
                    @error('origin_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Lokasi Tujuan *</label>
                    <select name="destination_id" class="form-control @error('destination_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('destination_id', $route->destination_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->nama }} ({{ $location->tipe }})
                            </option>
                        @endforeach
                    </select>
                    @error('destination_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Jarak (km) *</label>
                    <input type="number" step="0.01" name="jarak_km" class="form-control @error('jarak_km') is-invalid @enderror" 
                           value="{{ old('jarak_km', $route->jarak_km) }}" min="0" required>
                    @error('jarak_km')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Waktu Tempuh (menit) *</label>
                    <input type="number" name="waktu_tempuh_menit" class="form-control @error('waktu_tempuh_menit') is-invalid @enderror" 
                           value="{{ old('waktu_tempuh_menit', $route->waktu_tempuh_menit) }}" min="0" required>
                    @error('waktu_tempuh_menit')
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
