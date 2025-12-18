@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-building me-2"></i> {{ $supplier->nama }}</h3>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <table class="table" style="max-width: 500px;">
        <tr>
            <th style="width: 120px;">Nama</th>
            <td>{{ $supplier->nama }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $supplier->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <th>Telepon</th>
            <td>{{ $supplier->telepon ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $supplier->email ?? '-' }}</td>
        </tr>
    </table>
</div>

@if($supplier->spareparts->count() > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cogs me-2"></i> Sparepart dari Supplier Ini</h3>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($supplier->spareparts as $sp)
            <tr>
                <td><code>{{ $sp->kode }}</code></td>
                <td>{{ $sp->nama }}</td>
                <td><span class="badge badge-info">{{ $sp->kategori ?? '-' }}</span></td>
                <td>{{ $sp->stok }}</td>
                <td>Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
