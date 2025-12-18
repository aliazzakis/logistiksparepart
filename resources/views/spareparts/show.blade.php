@extends('layouts.app')

@section('title', 'Detail Sparepart')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cog me-2"></i> {{ $sparepart->nama }}</h3>
        <a href="{{ route('spareparts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table">
                <tr>
                    <th style="width: 150px;">Kode</th>
                    <td><code>{{ $sparepart->kode }}</code></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $sparepart->nama }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><span class="badge badge-info">{{ $sparepart->kategori ?? '-' }}</span></td>
                </tr>
                <tr>
                    <th>Supplier</th>
                    <td>{{ $sparepart->supplier->nama ?? '-' }}</td>
                </tr>
            </table>
        </div>
        <div class="col-6">
            <table class="table">
                <tr>
                    <th style="width: 150px;">Stok</th>
                    <td>
                        <span class="badge {{ $sparepart->stok < 10 ? 'badge-danger' : 'badge-success' }}">
                            {{ $sparepart->stok }} unit
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td><strong>Rp {{ number_format($sparepart->harga, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $sparepart->deskripsi ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2 mt-2">
        <a href="{{ route('spareparts.edit', $sparepart) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>
@endsection
