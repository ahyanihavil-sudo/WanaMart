@extends('layouts.admin')

@section('title', 'Tambah User')
@section('content')
<div class="container-fluid" style="max-width: 720px;">
    <h1 class="h4 mb-3">Tambah User</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="card">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role')==='kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="salesadm" {{ old('role')==='salesadm' ? 'selected' : '' }}>SalesAdm</option>
                    <option value="user" {{ old('role','user')==='user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
        </div>
        <div class="card-footer d-flex">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
