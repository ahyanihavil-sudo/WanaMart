<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Input Barang Customer</title>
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
      <li class="nav-item"><a href="/salesadm" class="nav-link">Beranda</a></li>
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
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-plus"></i> Input Produk
        </h3>
      </div>
      <div class="card-body">
        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('salesadm.customer.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required>
                <small class="form-text text-muted">Masukkan nama barang customer</small>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="jumlah_barang">Jumlah Barang <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="jumlah_barang" name="jumlah_barang" value="{{ old('jumlah_barang') }}" min="1" required>
                <small class="form-text text-muted">Masukkan jumlah barang</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga">Harga <span class="text-danger">*</span></label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required>
                </div>
                <small class="form-text text-muted">Masukkan harga barang</small>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="foto_barang">Foto Barang <span class="text-danger">*</span></label>
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="foto_barang" name="foto_barang" accept="image/*" required>
                  <label class="custom-file-label" for="foto_barang">Pilih file foto...</label>
                </div>
                <small class="form-text text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                
                @if(old('foto_barang'))
                  <div class="mt-2">
                    <small class="text-info">File yang dipilih: {{ old('foto_barang') }}</small>
                  </div>
                @endif
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="form-group">
                <div id="imagePreview" class="text-center" style="display: none;">
                  <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px;">
                  <br>
                  <small class="text-muted">Preview foto barang</small>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="form-group">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Simpan Data
                </button>
                <a href="{{ route('salesadm.customer.index') }}" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Batal
                </a>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
  // Image preview functionality
  $('#foto_barang').change(function() {
    var file = this.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#previewImg').attr('src', e.target.result);
        $('#imagePreview').show();
        $('.custom-file-label').text(file.name);
      }
      reader.readAsDataURL(file);
    } else {
      $('#imagePreview').hide();
      $('.custom-file-label').text('Pilih file foto...');
    }
  });
});
</script>
</body>
</html>
