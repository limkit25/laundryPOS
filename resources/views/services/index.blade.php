@extends('layouts.app')

@section('title', 'Daftar Layanan & Harga - SYSDOS DRY')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><strong>Daftar</strong> Layanan & Harga</h1>
    <a href="{{ route('services.create') }}" class="btn btn-primary">Tambah Layanan Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover my-0">
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Outlet</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td><strong>{{ $service->name }}</strong></td>
                    <td>
                        @foreach($service->outlets as $outlet)
                            <span class="badge bg-secondary mb-1">{{ $outlet->name }}</span>
                        @endforeach
                    </td>
                    <td>{{ $service->category }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                    <td>/{{ $service->unit }}</td>
                    <td class="text-end">
                        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($services->isEmpty())
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data layanan.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
