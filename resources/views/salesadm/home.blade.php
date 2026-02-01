<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Beranda</title>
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

  <div class="content-wrapper p-3">
    <div class="content-header">
      <div class="container-fluid">
        <h1 class="m-0">Beranda</h1>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <!-- Akun Sales Card -->
        <div class="row">
          <div class="col-lg-4">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-user"></i> Akun Sales
                </h3>
              </div>
              <div class="card-body">
                <p class="card-text">
                  Kelola informasi akun sales Anda termasuk data profil dan kontak.
                </p>
                <ul class="list-unstyled">
                  <li><i class="fas fa-check text-success"></i> Nama Lengkap</li>
                  <li><i class="fas fa-check text-success"></i> Email Aktif (untuk login)</li>
                  <li><i class="fas fa-check text-success"></i> Nomor HP / WhatsApp</li>
                  <li><i class="fas fa-check text-success"></i> Foto Profil</li>
                </ul>
                <a href="{{ route('salesadm.akun') }}" class="btn btn-primary">
                  <i class="fas fa-user-edit"></i> Kelola Akun
                </a>
              </div>
            </div>
          </div>
          
          <!-- Plan Beats Card -->
          <div class="col-lg-4">
            <div class="card card-info card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-clipboard-list"></i> Plan Beats
                </h3>
              </div>
              <div class="card-body">
                <p class="card-text">
                  Rencana kerja sales untuk perencanaan, target, dan evaluasi performa.
                </p>
                <ul class="list-unstyled">
                  <li><i class="fas fa-check text-success"></i> Perencanaan Harian/Mingguan/Bulanan</li>
                  <li><i class="fas fa-check text-success"></i> Target Aktivitas & Hasil</li>
                  <li><i class="fas fa-check text-success"></i> Follow-up Customer</li>
                  <li><i class="fas fa-check text-success"></i> Evaluasi Target vs Realisasi</li>
                </ul>
                <a href="{{ route('salesadm.planbeats') }}" class="btn btn-info">
                  <i class="fas fa-chart-line"></i> Plan Beats
                </a>
              </div>
            </div>
          </div>
          
          <!-- Quick Actions -->
          <div class="col-lg-4">
            <div class="card card-success card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-bolt"></i> Aksi Cepat
                </h3>
              </div>
              <div class="card-body">
                <div class="d-grid gap-2">
                  <a href="{{ route('salesadm.produk.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list"></i> Daftar Produk
                  </a>
                  <a href="{{ route('salesadm.produk.create') }}" class="btn btn-outline-success">
                    <i class="fas fa-plus"></i> Tambah Produk
                  </a>
                  <a href="{{ route('salesadm.akun') }}" class="btn btn-outline-info">
                    <i class="fas fa-user"></i> Akun Sales
                  </a>
                  <a href="{{ route('salesadm.planbeats') }}" class="btn btn-outline-warning">
                    <i class="fas fa-clipboard-list"></i> Plan Beats
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- User Info Card -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card card-info card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-info-circle"></i> Informasi Login
                </h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 text-center">
                    @if(auth()->user()->foto_profil)
                      <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto Profil" class="img-circle" style="width:100px; height:100px; object-fit:cover; border:3px solid #007bff;">
                    @else
                      <div class="img-circle bg-light d-flex align-items-center justify-content-center" style="width:100px; height:100px; margin:0 auto;">
                        <i class="fas fa-user fa-2x text-muted"></i>
                      </div>
                    @endif
                  </div>
                  <div class="col-md-9">
                    <h5>{{ auth()->user()->name }}</h5>
                    <p class="text-muted mb-1">{{ auth()->user()->email }}</p>
                    <p class="text-muted mb-1">Role: {{ ucfirst(auth()->user()->role) }}</p>
                    @if(auth()->user()->no_hp)
                      <p class="text-muted mb-1">HP: {{ auth()->user()->no_hp }}</p>
                    @endif
                    <small class="text-success">
                      <i class="fas fa-circle"></i> Online
                    </small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
