<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Persediaan</title>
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
        <form method="POST" action="{{ route('logout') }}" class="mb-0">@csrf <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button></form>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center">
      <span class="brand-text font-weight-light">Kasir Panel</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="{{ route('kasir.dashboard') }}" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.penjualan.index') }}" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Penjualan</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.persediaan.index') }}" class="nav-link active"><i class="nav-icon fas fa-boxes"></i><p>Persediaan</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.rekap.index') }}" class="nav-link"><i class="nav-icon fas fa-receipt"></i><p>Rekap</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Persediaan Varian Produk</h3>
        <a class="btn btn-primary btn-sm" href="{{ route('kasir.persediaan.create') }}"><i class="fas fa-plus"></i> Tambah Persediaan</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Produk</th>
                <th>Varian</th>
                <th>Stok</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($persediaans as $i => $p)
                <tr>
                  <td>{{ $persediaans->firstItem() + $i }}</td>
                  <td>{{ optional(optional($p->varian)->produk)->nama }}</td>
                  <td>{{ optional($p->varian)->ukuran }} {{ optional($p->varian)->satuan }}</td>
                  <td>{{ $p->jumlah_persediaan }}</td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center">Belum ada data persediaan</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if (method_exists($persediaans, 'links'))
      <div class="card-footer">{{ $persediaans->links() }}</div>
      @endif
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
