@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit me-2"></i> Edit Customer</h3>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Nama Customer *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $customer->nama) }}" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $customer->telepon) }}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat Lengkap *</label>
            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $customer->alamat) }}</textarea>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.00000001" name="latitude" class="form-control" value="{{ old('latitude', $customer->latitude) }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.00000001" name="longitude" class="form-control" value="{{ old('longitude', $customer->longitude) }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
    </form>
</div>
@endsection
