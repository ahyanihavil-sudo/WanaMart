@extends('layouts.admin')

@section('title','Tambah Menu')
@section('content')
<div class="container-fluid" style="max-width: 720px;">
  <h1 class="h4 mb-3">Tambah Menu</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.menus.store') }}" method="POST" class="card">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
      </div>
      <div class="form-row">
        <div class="form-group col-md-8">
          <label>URL</label>
          <input type="text" name="url" value="{{ old('url') }}" class="form-control" placeholder="/path atau https://...">
        </div>
        <div class="form-group col-md-4">
          <label>Target</label>
          <select name="target" class="form-control">
            <option value="_self" {{ old('target')==='_self' ? 'selected' : '' }}>_self</option>
            <option value="_blank" {{ old('target')==='_blank' ? 'selected' : '' }}>_blank</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Parent</label>
          <select name="parent_id" class="form-control">
            <option value="">(Tanpa Parent)</option>
            @foreach($parents as $p)
              <option value="{{ $p->id }}" {{ old('parent_id')==$p->id ? 'selected' : '' }}>{{ $p->title }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>Lokasi</label>
          <select name="location" class="form-control" required>
            <option value="market" {{ old('location','market')==='market' ? 'selected' : '' }}>market</option>
            <option value="admin" {{ old('location')==='admin' ? 'selected' : '' }}>admin</option>
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>Urutan</label>
          <input type="number" name="order_no" value="{{ old('order_no',0) }}" class="form-control" min="0">
        </div>
      </div>
      <div class="form-group form-check">
        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" {{ old('is_active', true) ? 'checked' : '' }}>
        <label for="is_active" class="form-check-label">Aktif</label>
      </div>
    </div>
    <div class="card-footer d-flex">
      <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary mr-2">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
