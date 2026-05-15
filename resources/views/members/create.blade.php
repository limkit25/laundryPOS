@extends('layouts.app')
@section('title', 'Daftar Member - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3">Daftar Member Baru</h1>
<div class="row"><div class="col-md-6"><div class="card"><div class="card-body">
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">No. Telepon</label><input type="text" name="phone" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Alamat</label><textarea name="address" class="form-control"></textarea></div>
    <button type="submit" class="btn btn-primary">Daftar Member</button>
</form>
</div></div></div></div>
@endsection
