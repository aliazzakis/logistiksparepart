@extends('layouts.app')

@section('title', 'Detail Lokasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-map-marker-alt me-2"></i> {{ $location->nama }}</h3>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <table class="table" style="max-width: 500px;">
        <tr>
            <th style="width: 120px;">Nama</th>
            <td>{{ $location->nama }}</td>
        </tr>
        <tr>
            <th>Tipe</th>
            <td>
                @if($location->tipe === 'depot')
                    <span class="badge badge-info">Depot</span>
                @else
                    <span class="badge badge-success">Customer</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $location->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <th>Koordinat</th>
            <td>
                @if($location->latitude && $location->longitude)
                    <code>{{ $location->latitude }}, {{ $location->longitude }}</code>
                @else
                    -
                @endif
            </td>
        </tr>
    </table>

    <a href="{{ route('locations.edit', $location) }}" class="btn btn-warning">
        <i class="fas fa-edit"></i> Edit
    </a>
</div>
@endsection
