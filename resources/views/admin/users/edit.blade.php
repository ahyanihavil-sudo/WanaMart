@extends('layouts.admin')

@section('title', 'Edit User')
@section('content')
<div class="container-fluid" style="max-width: 720px;">
    <h1 class="h4 mb-3">Edit User</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ old('role', $user->role)==='admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role', $user->role)==='kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="salesadm" {{ old('role', $user->role)==='salesadm' ? 'selected' : '' }}>SalesAdm</option>
                    <option value="user" {{ old('role', $user->role)==='user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
        </div>
        <div class="card-footer d-flex">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
