@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Kelola Kategori</h1>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">Tambah</a>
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
                            <th>#</th>
                            <th>Nama</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategoris as $i => $k)
                            <tr>
                                <td>{{ $kategoris->firstItem() + $i }}</td>
                                <td>{{ $k->nama }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.produk.index', ['kategori_id' => $k->id]) }}" class="btn btn-sm btn-primary mr-1">Jenis Produk</a>
                                    <a href="{{ route('admin.kategori.edit', $k) }}" class="btn btn-sm btn-warning mr-1">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">Belum ada kategori</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $kategoris->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
