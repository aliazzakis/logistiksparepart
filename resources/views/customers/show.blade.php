@extends('layouts.app')

@section('title', 'Detail Customer')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user me-2"></i> {{ $customer->nama }}</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <table class="table" style="max-width: 600px;">
        <tr><th style="width: 120px;">Nama</th><td>{{ $customer->nama }}</td></tr>
        <tr><th>Telepon</th><td>{{ $customer->telepon ?? '-' }}</td></tr>
        <tr><th>Email</th><td>{{ $customer->email ?? '-' }}</td></tr>
        <tr><th>Alamat</th><td>{{ $customer->alamat }}</td></tr>
        @if($customer->latitude && $customer->longitude)
        <tr><th>Koordinat</th><td><code>{{ $customer->latitude }}, {{ $customer->longitude }}</code></td></tr>
        @endif
    </table>

    @if($customer->latitude && $customer->longitude)
    <div id="map" style="height: 300px; border-radius: 0.5rem; margin-top: 1rem;"></div>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([{{ $customer->latitude }}, {{ $customer->longitude }}], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([{{ $customer->latitude }}, {{ $customer->longitude }}]).addTo(map).bindPopup('<b>{{ $customer->nama }}</b><br>{{ $customer->alamat }}').openPopup();
    </script>
    @endif
</div>
@endsection
