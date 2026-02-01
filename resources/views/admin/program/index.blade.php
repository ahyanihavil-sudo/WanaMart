@extends('layouts.admin')

@section('title', 'Kelola Program')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Kelola Program</h1>
        <a href="{{ route('admin.program.create') }}" class="btn btn-primary">Tambah</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Program</th>
                            <th>Banner</th>
                            <th>Mulai</th>
                            <th>Akhir</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($programs as $p)
                            <tr>
                                <td>{{ $p->id_program }}</td>
                                <td>{{ $p->nama_program }}</td>
                                <td>
                                    @if($p->gambar_program)
                                        <img src="{{ asset('storage/'.$p->gambar_program) }}" alt="banner" class="rounded border" style="width:72px;height:40px;object-fit:cover;" />
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $p->mulai_program }}</td>
                                <td>{{ $p->akhir_program }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.program.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.program.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $programs->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
