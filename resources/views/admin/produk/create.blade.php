@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('content')
<div class="container-fluid" style="max-width: 980px;">
    <h1 class="h4 mb-3">Tambah Produk</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data" class="card" id="produk-form">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(old('kategori_id', request('kategori_id'))==$k->id)>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Pabrikan</label>
                        <input type="text" name="pabrikan" value="{{ old('pabrikan') }}" class="form-control">
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="m-0">Varian Produk</h5>
                <button type="button" class="btn btn-sm btn-primary" id="add-variant">Tambah Varian</button>
            </div>

            <div id="variants-container">
                <!-- Initial one variant row -->
                <div class="card mb-3 variant-item">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label>Ukuran</label>
                                <input type="text" name="variants[0][ukuran]" value="{{ old('variants.0.ukuran') }}" class="form-control">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Satuan</label>
                                <input type="text" name="variants[0][satuan]" value="{{ old('variants.0.satuan') }}" class="form-control">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Harga Beli</label>
                                <input type="number" step="0.01" name="variants[0][harga_beli]" value="{{ old('variants.0.harga_beli', 0) }}" class="form-control" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Harga Ecer</label>
                                <input type="number" step="0.01" name="variants[0][harga_jual_ecer]" value="{{ old('variants.0.harga_jual_ecer', 0) }}" class="form-control" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Harga Grosir</label>
                                <input type="number" step="0.01" name="variants[0][harga_jual_grosir]" value="{{ old('variants.0.harga_jual_grosir', 0) }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Gambar (bisa pilih banyak)</label>
                            <input type="file" name="variants[0][gambar][]" accept="image/*" multiple class="form-control">
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Maks 2MB per gambar.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-variant">Hapus Varian</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex">
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
<template id="variant-template">
    <div class="card mb-3 variant-item">
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Ukuran</label>
                    <input type="text" name="__NAME_PREFIX__[ukuran]" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label>Satuan</label>
                    <input type="text" name="__NAME_PREFIX__[satuan]" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label>Harga Beli</label>
                    <input type="number" step="0.01" name="__NAME_PREFIX__[harga_beli]" value="0" class="form-control" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Harga Ecer</label>
                    <input type="number" step="0.01" name="__NAME_PREFIX__[harga_jual_ecer]" value="0" class="form-control" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Harga Grosir</label>
                    <input type="number" step="0.01" name="__NAME_PREFIX__[harga_jual_grosir]" value="0" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Gambar (bisa pilih banyak)</label>
                <input type="file" name="__NAME_PREFIX__[gambar][]" accept="image/*" multiple class="form-control">
                <small class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Maks 2MB per gambar.</small>
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-variant">Hapus Varian</button>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var container = document.getElementById('variants-container');
    var addBtn = document.getElementById('add-variant');
    var tmpl = document.getElementById('variant-template').innerHTML;
    var idx = 1; // 0 used by the initial block

    addBtn.addEventListener('click', function() {
        var html = tmpl.replace(/__NAME_PREFIX__/g, 'variants['+idx+']');
        var wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        container.appendChild(wrapper.firstChild);
        idx++;
    });

    container.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-variant')) {
            var item = e.target.closest('.variant-item');
            if (item && container.children.length > 1) {
                item.remove();
            }
        }
    });
});
</script>
@endsection
