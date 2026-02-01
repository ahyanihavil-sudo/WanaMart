@extends('layouts.admin')

@section('title', 'Edit Program')
@section('content')
<div class="container-fluid" style="max-width: 720px;">
    <h1 class="h4 mb-3">Edit Program</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.program.update', $program) }}" method="POST" enctype="multipart/form-data" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Nama Program</label>
                <input type="text" name="nama_program" value="{{ old('nama_program', $program->nama_program) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Banner Saat Ini</label>
                <div>
                    @if($program->gambar_program)
                        <img src="{{ asset('storage/'.$program->gambar_program) }}" alt="banner" class="rounded border mb-2" style="width:160px;height:90px;object-fit:cover;" />
                    @else
                        <span class="text-muted">Belum ada</span>
                    @endif
                </div>
                <label>Ganti Banner (opsional)</label>
                <input type="file" name="gambar_program" accept="image/*" class="form-control">
                <small class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Maks 2MB.</small>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Mulai Program</label>
                    <input type="date" name="mulai_program" value="{{ old('mulai_program', $program->mulai_program) }}" class="form-control">
                </div>
                <div class="form-group col-md-6">
                    <label>Akhir Program</label>
                    <input type="date" name="akhir_program" value="{{ old('akhir_program', $program->akhir_program) }}" class="form-control">
                </div>
            </div>
        </div>
        <div class="card-footer d-flex">
            <a href="{{ route('admin.program.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
