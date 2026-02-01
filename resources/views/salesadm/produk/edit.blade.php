<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Edit Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a href="{{ route('salesadm.produk.index') }}" class="nav-link">Daftar Produk</a></li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/salesadm" class="brand-link text-center">
      <img src="/storage/SLI_Logo.jpg" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9; width:32px; height:32px; object-fit:cover; margin-top:-4px;">
      <span class="brand-text font-weight-light ml-1">SalesAdm</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="/salesadm" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Beranda</p></a></li>
          <li class="nav-header">Produk</li>
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link active"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-header">Koordinasi &amp; Revisi</li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-comments"></i>
              <p>
                Koordinasi &amp; Revisi
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('salesadm.koordinasi.feedbackAdmin') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Feedback Admin</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="container" style="max-width:840px;">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Edit Produk</h3></div>
        <form method="POST" action="{{ route('salesadm.produk.update', $produk->id) }}">
          @csrf
          @method('PUT')
          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $produk->nama) }}" required>
              </div>
              <div class="form-group col-md-6">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control">
                  <option value="">-- Pilih Kategori --</option>
                  @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ (string)old('kategori_id', $produk->kategori_id)===(string)$k->id?'selected':'' }}>{{ $k->nama }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Pabrikan</label>
                <input type="text" name="pabrikan" class="form-control" value="{{ old('pabrikan', $produk->pabrikan) }}">
              </div>
              <div class="form-group col-md-4">
                <label>Ukuran</label>
                <input type="text" name="ukuran" class="form-control" value="{{ old('ukuran', $produk->ukuran) }}">
              </div>
              <div class="form-group col-md-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $produk->satuan) }}">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Harga Beli</label>
                <input type="number" step="0.01" min="0" name="harga_beli" class="form-control" value="{{ old('harga_beli', $produk->harga_beli) }}">
              </div>
              <div class="form-group col-md-4">
                <label>Harga Jual Ecer</label>
                <input type="number" step="0.01" min="0" name="harga_jual_ecer" class="form-control" value="{{ old('harga_jual_ecer', $produk->harga_jual_ecer) }}">
              </div>
              <div class="form-group col-md-4">
                <label>Harga Jual Grosir</label>
                <input type="number" step="0.01" min="0" name="harga_jual_grosir" class="form-control" value="{{ old('harga_jual_grosir', $produk->harga_jual_grosir) }}">
              </div>
            </div>
          </div>
          <div class="card-footer d-flex">
            <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
