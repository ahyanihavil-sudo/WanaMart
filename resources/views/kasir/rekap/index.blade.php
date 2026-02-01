<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Rekapitulasi Penjualan</title>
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
          <li class="nav-item"><a href="{{ route('kasir.persediaan.index') }}" class="nav-link"><i class="nav-icon fas fa-boxes"></i><p>Persediaan</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.rekap.index') }}" class="nav-link active"><i class="nav-icon fas fa-receipt"></i><p>Rekap</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Rekapitulasi Penjualan</h3>
      </div>
      <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="{{ route('kasir.rekap.index') }}">
          <div class="col-md-4">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $start }}" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $end }}" class="form-control">
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary mr-2">Filter</button>
            <a href="{{ route('kasir.rekap.index') }}" class="btn btn-secondary">Reset</a>
          </div>
        </form>

        <div class="row mb-3">
          <div class="col-md-6">
            <div class="info-box">
              <span class="info-box-icon bg-info"><i class="fas fa-receipt"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Jumlah Transaksi</span>
                <span class="info-box-number">{{ $summary['jumlah_transaksi'] ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box">
              <span class="info-box-icon bg-success"><i class="fas fa-cubes"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Item Terjual</span>
                <span class="info-box-number">{{ $summary['total_item'] ?? 0 }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Produk</th>
                <th>Varian</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($transaksis as $i => $trx)
                <tr>
                  <td>{{ $transaksis->firstItem() + $i }}</td>
                  <td>{{ optional(optional($trx->varian)->produk)->nama }}</td>
                  <td>{{ optional($trx->varian)->ukuran }} {{ optional($trx->varian)->satuan }}</td>
                  <td>{{ $trx->jumlah_varian }}</td>
                  <td>{{ $trx->created_at }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if (method_exists($transaksis, 'links'))
      <div class="card-footer">{{ $transaksis->appends(request()->query())->links() }}</div>
      @endif
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
