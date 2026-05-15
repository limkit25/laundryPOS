@extends('layouts.app')
@section('title', 'Paket Membership - SYSDOS DRY')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><strong>Daftar</strong> Paket Membership</h1>
    <a href="{{ route('membership-packages.create') }}" class="btn btn-primary">Tambah Paket</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Outlet</th>
                    <th>Harga</th>
                    <th>Kuota</th>
                    <th>Kategori</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($packages as $package)
                <tr>
                    <td><strong>{{ $package->name }}</strong></td>
                    <td>
                        @foreach($package->outlets as $outlet)
                            <span class="badge bg-secondary mb-1">{{ $outlet->name }}</span>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                    <td>{{ $package->quota }}</td>
                    <td>{{ $package->category }}</td>
                    <td class="text-end">
                        <a href="{{ route('membership-packages.edit', $package->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('membership-packages.destroy', $package->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
