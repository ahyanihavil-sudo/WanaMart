@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Kelola Produk</h1>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">Tambah</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.produk.index') }}" class="card mb-3">
        <div class="card-body">
            <div class="form-row align-items-end">
                <div class="form-group col-md-4">
                    <label>Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau pabrikan...">
                </div>
                <div class="form-group col-md-4">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}" {{ (string)request('kategori_id') === (string)$k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary ml-1">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Pabrikan</th>
                            <th>Dibuat</th>
                            <th>Diperbarui</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $i => $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->kategori?->nama }}</td>
                                <td>{{ $p->pabrikan }}</td>
                                <td>{{ $p->created_at?->format('Y-m-d') }}</td>
                                <td>{{ $p->updated_at?->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-info mr-1" data-toggle="modal" data-target="#varianModal-{{ $p->id }}">Varian</button>
                                    <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-sm btn-warning mr-1">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $produks->links('pagination::bootstrap-4') }}
        </div>
    </div>

    @foreach ($produks as $p)
        <div class="modal fade" id="varianModal-{{ $p->id }}" tabindex="-1" role="dialog" aria-labelledby="varianModalLabel-{{ $p->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="varianModalLabel-{{ $p->id }}">Varian Produk: {{ $p->nama }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if($p->varians && $p->varians->count())
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Ukuran</th>
                                            <th>Satuan</th>
                                            <th>Harga Beli</th>
                                            <th>Harga Ecer</th>
                                            <th>Harga Grosir</th>
                                            <th>Gambar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($p->varians as $v)
                                            <tr>
                                                <td>{{ $v->ukuran }}</td>
                                                <td>{{ $v->satuan }}</td>
                                                <td>{{ number_format($v->harga_beli, 2) }}</td>
                                                <td>{{ number_format($v->harga_jual_ecer, 2) }}</td>
                                                <td>{{ number_format($v->harga_jual_grosir, 2) }}</td>
                                                <td>
                                                    <div class="d-flex flex-wrap">
                                                        @foreach(($v->gambar ?? []) as $img)
                                                            <img src="{{ asset('storage/'.$img) }}" class="rounded border mr-1 mb-1" style="width:40px;height:40px;object-fit:cover;" alt="img">
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted">Belum ada varian untuk produk ini.</div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-primary">Kelola Varian</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
