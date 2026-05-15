@extends('layouts.app')

@section('title', 'Manajemen User - SYSDOS DRY')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><strong>Manajemen</strong> User & Role</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        Tambah User Baru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover my-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Outlet Assignment</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'superadmin')
                            <span class="badge bg-danger">Superadmin</span>
                        @elseif($user->role == 'manager')
                            <span class="badge bg-primary">Manager</span>
                        @else
                            <span class="badge bg-success">Kasir</span>
                        @endif
                    </td>
                    <td>
                        @if($user->role == 'superadmin')
                            <span class="text-muted">Semua Outlet</span>
                        @else
                            @foreach($user->outlets as $outlet)
                                <span class="badge bg-light text-dark border">{{ $outlet->name }}</span>
                            @endforeach
                            @if($user->outlets->isEmpty())
                                <span class="text-danger small">Belum ada outlet</span>
                            @endif
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-info">Edit</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
