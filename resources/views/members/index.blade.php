@extends('layouts.app')
@section('title', 'Data Member - SYSDOS DRY')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><strong>Daftar</strong> Member Pelanggan</h1>
    <a href="{{ route('members.create') }}" class="btn btn-primary">Daftar Member Baru</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Member</th>
                    <th>No. Telepon</th>
                    <th>Saldo Kiloan</th>
                    <th>Saldo Satuan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                <tr>
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->balance_kiloan }} kg</td>
                    <td>{{ $member->balance_satuan }} pcs</td>
                    <td class="text-end">
                        <a href="{{ route('members.subscribe', $member->id) }}" class="btn btn-sm btn-success">Beli Paket</a>
                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline">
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
