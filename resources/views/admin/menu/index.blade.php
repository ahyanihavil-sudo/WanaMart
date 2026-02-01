@extends('layouts.admin')

@section('title','Kelola Menu')
@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Kelola Menu</h1>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">Tambah</a>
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
              <th>Title</th>
              <th>URL</th>
              <th>Parent</th>
              <th>Lokasi</th>
              <th>Urutan</th>
              <th>Aktif</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($menus as $m)
              <tr>
                <td>{{ $m->title }}</td>
                <td>{{ $m->url }}</td>
                <td>{{ $m->parent?->title ?? '-' }}</td>
                <td><span class="badge badge-info">{{ $m->location }}</span></td>
                <td>{{ $m->order_no }}</td>
                <td>
                  @if($m->is_active)
                    <span class="badge badge-success">Aktif</span>
                  @else
                    <span class="badge badge-secondary">Nonaktif</span>
                  @endif
                </td>
                <td class="text-end">
                  <a href="{{ route('admin.menus.edit',$m) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('admin.menus.destroy',$m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center py-4">Belum ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">
      {{ $menus->links('pagination::bootstrap-4') }}
    </div>
  </div>
</div>
@endsection
