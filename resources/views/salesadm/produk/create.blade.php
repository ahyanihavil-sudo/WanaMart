<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Tambah Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .gradient-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 2rem;
      border-radius: 15px;
      margin-bottom: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .form-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .form-section {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      border-left: 4px solid #007bff;
    }
    .form-section h5 {
      color: #007bff;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    }
    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 25px;
      padding: 10px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102,126,234,0.4);
    }
    .preview-container {
      border: 2px dashed #007bff;
      border-radius: 10px;
      padding: 1rem;
      text-align: center;
      background: #f8f9ff;
    }
    .checkbox-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 0.5rem;
    }
    .form-check {
      background: white;
      padding: 0.75rem;
      border-radius: 8px;
      border: 1px solid #e9ecef;
      transition: all 0.3s ease;
    }
    .form-check:hover {
      border-color: #007bff;
      background: #f8f9ff;
    }
    .form-check-input:checked + .form-check-label {
      color: #007bff;
      font-weight: 600;
    }
  </style>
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
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link active"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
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
          <li class="nav-header">Akun</li>
          <li class="nav-item"><a href="/salesadm/akun" class="nav-link"><i class="nav-icon fas fa-user"></i><p>Akun Sales</p></a></li>
          @guest
          <li class="nav-item"><a href="/login" class="nav-link"><i class="nav-icon fas fa-sign-in-alt"></i><p>Login</p></a></li>
          <li class="nav-item"><a href="/register" class="nav-link"><i class="nav-icon fas fa-user-plus"></i><p>Register</p></a></li>
          @else
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="nav-link btn btn-link p-0" style="color:#c2c7d0; text-align:left;">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p style="display:inline; margin-left:.5rem;">Logout</p>
              </button>
            </form>
          </li>
          @endguest
          <li class="nav-item"><a href="/" class="nav-link"><i class="nav-icon fas fa-store"></i><p>Market</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="gradient-header">
      <h1 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>Tambah Produk Baru</h1>
      <p class="mb-0 opacity-75">Lengkapi informasi produk untuk ditambahkan ke katalog</p>
    </div>

    <form method="POST" action="{{ route('salesadm.produk.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="card form-card">
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <h5><i class="fas fa-exclamation-triangle mr-2"></i>Terjadi Kesalahan!</h5>
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <!-- Informasi Dasar -->
          <div class="form-section">
            <h5><i class="fas fa-info-circle mr-2"></i>Informasi Dasar</h5>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="font-weight-bold"><i class="fas fa-tag mr-1"></i>Nama Produk</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required placeholder="Masukkan nama produk">
              </div>
              <div class="form-group col-md-6">
                <label class="font-weight-bold"><i class="fas fa-layer-group mr-1"></i>Kategori</label>
                <select name="kategori_id" class="form-control">
                  <option value="">-- Pilih Kategori --</option>
                  @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id')==$k->id?'selected':'' }}>{{ $k->nama }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="font-weight-bold"><i class="fas fa-align-left mr-1"></i>Deskripsi Produk</label>
              <textarea name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan keunggulan dan fitur produk...">{{ old('deskripsi') }}</textarea>
            </div>
          </div>

          <!-- Foto Produk -->
          <div class="form-section">
            <h5><i class="fas fa-camera mr-2"></i>Foto Produk</h5>
            <div class="form-group">
              <label class="font-weight-bold">Upload Foto</label>
              <div class="custom-file">
                <input type="file" name="foto_produk" class="custom-file-input" id="foto_produk" accept="image/*">
                <label class="custom-file-label" for="foto_produk">Pilih file foto...</label>
              </div>
              <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal: 2MB</small>
              <div id="preview_foto" class="preview-container mt-3" style="display:none;">
                <h6 class="text-primary">Preview:</h6>
                <img id="img_preview" src="#" alt="Preview" class="img-fluid" style="max-height:200px; border-radius:8px;">
              </div>
            </div>
          </div>

          <!-- Metode Promosi -->
          <div class="form-section">
            <h5><i class="fas fa-bullhorn mr-2"></i>Metode Promosi</h5>
            <div class="checkbox-grid">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Instagram" id="instagram">
                <label class="form-check-label" for="instagram"><i class="fab fa-instagram mr-1"></i>Instagram</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="TikTok" id="tiktok">
                <label class="form-check-label" for="tiktok"><i class="fab fa-tiktok mr-1"></i>TikTok</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Facebook" id="facebook">
                <label class="form-check-label" for="facebook"><i class="fab fa-facebook mr-1"></i>Facebook</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Meta Ads" id="meta_ads">
                <label class="form-check-label" for="meta_ads"><i class="fas fa-ad mr-1"></i>Meta Ads</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Google Ads" id="google_ads">
                <label class="form-check-label" for="google_ads"><i class="fab fa-google mr-1"></i>Google Ads</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Influencer / KOL" id="influencer">
                <label class="form-check-label" for="influencer"><i class="fas fa-star mr-1"></i>Influencer / KOL</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Marketplace Promotion" id="marketplace">
                <label class="form-check-label" for="marketplace"><i class="fas fa-shopping-cart mr-1"></i>Marketplace Promotion</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Website / Landing Page" id="website">
                <label class="form-check-label" for="website"><i class="fas fa-globe mr-1"></i>Website / Landing Page</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Email Marketing" id="email">
                <label class="form-check-label" for="email"><i class="fas fa-envelope mr-1"></i>Email Marketing</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Event / Pameran" id="event">
                <label class="form-check-label" for="event"><i class="fas fa-calendar mr-1"></i>Event / Pameran</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="metode_promosi[]" value="Partnership / Endorsement" id="partnership">
                <label class="form-check-label" for="partnership"><i class="fas fa-handshake mr-1"></i>Partnership / Endorsement</label>
              </div>
            </div>
          </div>

          <!-- Informasi Tambahan -->
          <div class="form-section">
            <h5><i class="fas fa-cogs mr-2"></i>Informasi Tambahan</h5>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="font-weight-bold"><i class="fas fa-handshake mr-1"></i>Mitra</label>
                <input type="text" name="mitra" class="form-control" value="{{ old('mitra') }}" placeholder="Nama mitra bisnis">
              </div>
              <div class="form-group col-md-6">
                <label class="font-weight-bold"><i class="fas fa-boxes mr-1"></i>Jumlah Produk</label>
                <input type="number" min="0" name="jumlah_produk" class="form-control" value="{{ old('jumlah_produk') }}" placeholder="0">
              </div>
            </div>
          </div>

          <!-- Harga -->
          <div class="form-section">
            <h5><i class="fas fa-money-bill-wave mr-2"></i>Informasi Harga</h5>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label class="font-weight-bold"><i class="fas fa-shopping-cart mr-1"></i>Harga Beli</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" step="0.01" min="0" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}" placeholder="0">
                </div>
              </div>
              <div class="form-group col-md-4">
                <label class="font-weight-bold"><i class="fas fa-user mr-1"></i>Harga Jual Ecer</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" step="0.01" min="0" name="harga_jual_ecer" class="form-control" value="{{ old('harga_jual_ecer') }}" placeholder="0">
                </div>
              </div>
              <div class="form-group col-md-4">
                <label class="font-weight-bold"><i class="fas fa-users mr-1"></i>Harga Jual Grosir</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" step="0.01" min="0" name="harga_jual_grosir" class="form-control" value="{{ old('harga_jual_grosir') }}" placeholder="0">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer bg-gradient-primary">
          <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('salesadm.produk.index') }}" class="btn btn-light btn-lg">
              <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-paper-plane mr-2"></i>Send to Admin
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
  // Preview foto produk
  document.getElementById('foto_produk').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('preview_foto');
    const img_preview = document.getElementById('img_preview');
    
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        img_preview.src = e.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    } else {
      preview.style.display = 'none';
    }
  });

  // Update custom file label
  document.getElementById('foto_produk').addEventListener('change', function() {
    const fileName = this.files[0]?.name || 'Pilih file foto...';
    this.nextElementSibling.textContent = fileName;
  });
</script>
</body>
</html>
