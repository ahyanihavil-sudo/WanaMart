<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Feedback Admin</title>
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
      <li class="nav-item">
        <a class="nav-link" href="#" title="Notifikasi"><i class="far fa-bell"></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#"><i class="far fa-user"></i> {{ auth()->user()->name ?? 'User' }}</a>
      </li>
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
          <li class="nav-item">
            <a href="/salesadm" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Beranda</p>
            </a>
          </li>
          <li class="nav-header">Produk</li>
          <li class="nav-item">
            <a href="/salesadm/produk" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Daftar Produk</p>
            </a>
          </li>
          <li class="nav-header">Koordinasi &amp; Revisi</li>
          <li class="nav-item has-treeview menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-comments"></i>
              <p>
                Koordinasi &amp; Revisi
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('salesadm.koordinasi.feedbackAdmin') }}" class="nav-link active">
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

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Koordinasi &amp; Revisi</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/salesadm">Home</a></li>
              <li class="breadcrumb-item">Koordinasi &amp; Revisi</li>
              <li class="breadcrumb-item active">Feedback Admin</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <ul class="nav nav-tabs mb-3">
          <li class="nav-item">
            <a class="nav-link active" href="{{ route('salesadm.koordinasi.feedbackAdmin') }}">Feedback Admin</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('salesadm.koordinasi.revisiProduk') }}">Revisi Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('salesadm.koordinasi.notifikasiFollowUp') }}">Notifikasi &amp; Follow-Up</a>
          </li>
        </ul>

        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Feedback Admin</h3>
              </div>
              <div class="card-body">
                <div class="form-row align-items-end">
                  <div class="form-group col-md-4">
                    <label>Status</label>
                    <select class="form-control" disabled>
                      <option>Semua</option>
                      <option>Perlu Revisi</option>
                      <option>Menunggu Revisi</option>
                      <option>Ditolak</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label>Sales</label>
                    <select class="form-control" disabled>
                      <option>Semua Sales</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4 text-right">
                    <button class="btn btn-primary" type="button" disabled>Filter</button>
                  </div>
                </div>

                <div class="card mb-3">
                  <div class="card-header">
                    <strong>EcoGlow Skincare</strong>
                    <span class="badge badge-warning ml-2">Perlu Revisi</span>
                    <div class="text-muted" style="font-size:0.9em;">Customer: Agus Wijaya</div>
                  </div>
                  <div class="card-body">
                    <div class="font-weight-bold mb-2">Catatan Admin:</div>
                    <ul class="mb-0">
                      <li>Foto produk kurang menarik, mohon dibuat lebih profesional.</li>
                      <li>Detail manfaat produk perlu diperjelas.</li>
                      <li>Deskripsi belum sesuai standar copywriting.</li>
                    </ul>
                    <div class="mt-3">
                      <button class="btn btn-sm btn-primary" type="button" disabled>Lihat Revisi</button>
                      <button class="btn btn-sm btn-primary ml-1" type="button" disabled>Kirim Pesan</button>
                    </div>
                  </div>
                </div>

                <div class="card mb-0">
                  <div class="card-header">
                    <strong>Kopi Nusantara Blend</strong>
                    <span class="badge badge-warning ml-2">Revisi Diperlukan</span>
                    <div class="text-muted" style="font-size:0.9em;">Customer: Rina Santoso</div>
                  </div>
                  <div class="card-body">
                    <div class="font-weight-bold mb-2">Catatan Admin:</div>
                    <ul class="mb-0">
                      <li>Logo brand kurang modern.</li>
                      <li>Perlu sertifikat halal yang valid.</li>
                      <li>Tambahkan pricing strategy yang lebih jelas.</li>
                    </ul>
                    <div class="mt-3">
                      <button class="btn btn-sm btn-primary" type="button" disabled>Lihat Revisi</button>
                      <button class="btn btn-sm btn-primary ml-1" type="button" disabled>Diskusi Produk</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Notifikasi Cepat</h3>
              </div>
              <div class="card-body">
                <div class="d-flex mb-3">
                  <div class="mr-2"><span class="badge badge-warning" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center;"><i class="fas fa-exclamation"></i></span></div>
                  <div>
                    <div><strong>Revisi "EcoGlow Skincare"</strong> perlu dikirim</div>
                    <small class="text-muted">10 menit lalu</small>
                  </div>
                </div>
                <div class="d-flex mb-3">
                  <div class="mr-2"><span class="badge badge-info" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center;"><i class="fas fa-envelope"></i></span></div>
                  <div>
                    <div><strong>Pesan baru</strong> dari Admin</div>
                    <small class="text-muted">30 menit lalu</small>
                  </div>
                </div>
                <div class="d-flex mb-0">
                  <div class="mr-2"><span class="badge badge-primary" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center;"><i class="fas fa-comments"></i></span></div>
                  <div>
                    <div><strong>Diskusi:</strong> Kopi Nusantara Blend</div>
                    <small class="text-muted">1 jam lalu</small>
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
