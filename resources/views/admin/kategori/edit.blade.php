@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="max-width: 720px;">
    <h1 class="h4 mb-3">Edit Kategori</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-control" required>
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
