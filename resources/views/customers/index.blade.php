@extends('layouts.app')

@section('title', 'Customer')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users me-2"></i> Daftar Customer</h3>
        <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Customer</a>
    </div>

    <table class="table">
        <thead>
            <tr><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td><strong>{{ $customer->nama }}</strong></td>
                <td>{{ $customer->telepon ?? '-' }}</td>
                <td>{{ $customer->email ?? '-' }}</td>
                <td style="max-width: 250px;">{{ Str::limit($customer->alamat, 50) }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-muted text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $customers->links('pagination::simple-bootstrap-5') }}</div>
</div>
@endsection
