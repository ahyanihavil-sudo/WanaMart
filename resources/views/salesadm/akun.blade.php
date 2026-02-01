<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Akun Sales</title>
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
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-header">Akun</li>
          <li class="nav-item"><a href="/salesadm/akun" class="nav-link active"><i class="nav-icon fas fa-user"></i><p>Akun Sales</p></a></li>
          <li class="nav-header">Plan Beats</li>
          <li class="nav-item"><a href="/salesadm/planbeats" class="nav-link"><i class="nav-icon fas fa-clipboard-list"></i><p>Rencana Kerja</p></a></li>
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
    <div class="container" style="max-width:840px;">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user"></i> Akun Sales
          </h3>
        </div>
        <form method="POST" action="{{ route('salesadm.akun.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="card-body">
            @if ($errors->any())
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

            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', auth()->user()->name) }}" required>
            </div>

            <div class="form-group">
              <label>Email Aktif (untuk login)</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
              <small class="form-text text-muted">Email ini digunakan untuk login ke sistem</small>
            </div>

            <div class="form-group">
              <label>Nomor HP / WhatsApp</label>
              <input type="tel" name="no_hp" class="form-control" value="{{ old('no_hp', auth()->user()->no_hp ?? '') }}" placeholder="08xx-xxxx-xxxx">
              <small class="form-text text-muted">Nomor HP aktif untuk komunikasi</small>
            </div>

            <div class="form-group">
              <label>Foto Profil</label>
              <input type="file" name="foto_profil" class="form-control" accept="image/*" id="foto_profil">
              <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal: 2MB</small>
              
              @if(auth()->user()->foto_profil)
                <div class="mt-2">
                  <label>Foto Saat Ini:</label><br>
                  <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto Profil" style="max-width:150px; max-height:150px; border:1px solid #ddd; border-radius:4px;">
                </div>
              @endif
              
              <div id="preview_foto" class="mt-2" style="display:none;">
                <label>Preview:</label><br>
                <img id="img_preview" src="#" alt="Preview" style="max-width:150px; max-height:150px; border:1px solid #ddd; border-radius:4px;">
              </div>
            </div>
          </div>
          <div class="card-footer d-flex">
            <a href="/salesadm" class="btn btn-secondary mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
  // Preview foto profil
  document.getElementById('foto_profil').addEventListener('change', function(e) {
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
</script>
</body>
</html>
