@extends('layouts.app')

@section('title', 'Manajemen Outlet - SYSDOS DRY')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><strong>Daftar</strong> Outlet</h1>
    <a href="{{ route('outlets.create') }}" class="btn btn-primary">Tambah Outlet Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover my-0">
            <thead>
                <tr>
                    <th>Nama Outlet</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($outlets as $outlet)
                <tr>
                    <td><strong>{{ $outlet->name }}</strong></td>
                    <td>{{ $outlet->address }}</td>
                    <td>{{ $outlet->phone }}</td>
                    <td class="text-end">
                        <a href="{{ route('outlets.edit', $outlet->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('outlets.destroy', $outlet->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($outlets->isEmpty())
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data outlet.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
