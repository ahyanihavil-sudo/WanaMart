<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SalesAdm</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .hero {
      background: linear-gradient(135deg,#111827,#1f2937);
      color: #fff;
      padding: 64px 0;
    }
    .hero .lead { color: #d1d5db; }
    .logo-box {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: .5rem;
      padding: 16px;
      text-align: center;
    }
    .feature-icon { font-size: 28px; width: 56px; height: 56px; display: inline-flex; align-items:center; justify-content:center; border-radius: .5rem; }
    .footer { color:#9ca3af; }
  </style>
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a href="/" class="nav-link">Market</a></li>
      @auth
      <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-link nav-link" style="display:inline;">Logout</button>
        </form>
      </li>
      @else
      <li class="nav-item"><a href="/login" class="nav-link">Login</a></li>
      @endauth
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/salesadm" class="brand-link text-center">
      <img src="/storage/SLI_Logo.jpg" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9; width:32px; height:32px; object-fit:cover; margin-top:-4px;">
      <span class="brand-text font-weight-light ml-1">SalesAdm</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="/salesadm" class="nav-link active"><i class="nav-icon fas fa-home"></i><p>Beranda</p></a></li>
          <li class="nav-header">Produk</li>
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-header">Akun</li>
          <li class="nav-item"><a href="/salesadm/akun" class="nav-link"><i class="nav-icon fas fa-user"></i><p>Akun Sales</p></a></li>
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

  <div class="content-wrapper">
    <!-- Hero -->
    <section class="content">
      <div class="hero">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
              <h1 class="mb-3">Kelola Penjualan & Persediaan Lebih Cepat</h1>
              <p class="lead">Portal operasional untuk kasir dan admin. Proses transaksi, atur stok, dan rekap penjualan harian dalam satu tempat.</p>
              <div class="mt-4">
                <a href="/kasir" class="btn btn-primary mr-2"><i class="fas fa-cash-register mr-1"></i> Masuk Kasir</a>
                <a href="/admin" class="btn btn-outline-light"><i class="fas fa-tools mr-1"></i> Admin Panel</a>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="logo-box">
                <img src="/storage/SLI_Logo.jpg" alt="Logo" class="img-fluid" style="max-height:200px; object-fit:contain;">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="content py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-primary feature-icon"><i class="fas fa-cash-register"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Penjualan Cepat</span>
                <span class="info-box-number text-muted">Input transaksi dengan stok otomatis berkurang dan cetak struk.</span>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-info feature-icon"><i class="fas fa-boxes"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Manajemen Stok</span>
                <span class="info-box-number text-muted">Tambah persediaan per varian dan pantau ketersediaan.</span>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-success feature-icon"><i class="fas fa-receipt"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Rekap & Ekspor</span>
                <span class="info-box-number text-muted">Filter rentang tanggal dan ekspor CSV untuk pelaporan.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3">
          <a href="/login" class="btn btn-outline-secondary mr-2">Login</a>
          <a href="/register" class="btn btn-outline-secondary">Register</a>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="py-4" style="background:#111827;">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center footer">
        <small>© {{ date('Y') }} SalesAdm</small>
        <small><a href="/" class="text-gray">Kembali ke Market</a></small>
      </div>
    </div>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
