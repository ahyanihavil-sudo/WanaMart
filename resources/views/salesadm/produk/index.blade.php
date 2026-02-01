<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Produk</title>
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
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link active"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-item"><a href="/kasir" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Kasir</p></a></li>
          <li class="nav-item"><a href="/admin" class="nav-link"><i class="nav-icon fas fa-tools"></i><p>Admin</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Produk</h3>
        <a class="btn btn-primary btn-sm" href="{{ route('salesadm.produk.create') }}"><i class="fas fa-plus"></i> Tambah</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga Ecer</th>
                <th>Harga Grosir</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($produks as $i => $p)
              <tr>
                <td>{{ $produks->firstItem() + $i }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ optional($p->kategori)->nama }}</td>
                <td>{{ number_format((float)$p->harga_jual_ecer, 0, ',', '.') }}</td>
                <td>{{ number_format((float)$p->harga_jual_grosir, 0, ',', '.') }}</td>
                <td>
                  <a href="{{ route('salesadm.produk.edit', $p->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                </td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center">Belum ada produk</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if(method_exists($produks, 'links'))
      <div class="card-footer">{{ $produks->links() }}</div>
      @endif
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
