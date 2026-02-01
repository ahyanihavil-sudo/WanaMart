<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Penjualan</title>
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
          <li class="nav-item"><a href="{{ route('kasir.penjualan.index') }}" class="nav-link active"><i class="nav-icon fas fa-cash-register"></i><p>Penjualan</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.persediaan.index') }}" class="nav-link"><i class="nav-icon fas fa-boxes"></i><p>Persediaan</p></a></li>
          <li class="nav-item"><a href="{{ route('kasir.rekap.index') }}" class="nav-link"><i class="nav-icon fas fa-receipt"></i><p>Rekap</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Transaksi Penjualan</h3>
        <div class="btn-group">
          <a href="{{ route('kasir.penjualan.cart') }}" class="btn btn-success btn-sm"><i class="fas fa-shopping-cart"></i> Mulai Transaksi</a>
          <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalPenjualan"><i class="fas fa-plus"></i> Tambah Penjualan</button>
        </div>
      </div>
      <div class="card-body p-0">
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
                <tr><td colspan="5" class="text-center">Belum ada transaksi</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if (method_exists($transaksis, 'links'))
      <div class="card-footer">{{ $transaksis->links() }}</div>
      @endif
    </div>
  </div>

  <!-- Modal Tambah Penjualan -->
  <div class="modal fade" id="modalPenjualan" tabindex="-1" role="dialog" aria-labelledby="modalPenjualanLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form method="POST" action="{{ route('kasir.penjualan.store') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="modalPenjualanLabel">Input Penjualan</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="form-group">
              <label>Produk/Varian</label>
              <select name="varian_id" class="form-control" required>
                <option value="">-- Pilih Varian --</option>
                @foreach($varians as $v)
                  <option value="{{ $v->id }}">{{ $v->produk->nama ?? '-' }} - {{ $v->ukuran }} {{ $v->satuan }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label>Jumlah</label>
              <input type="number" name="jumlah_varian" min="1" value="{{ old('jumlah_varian',1) }}" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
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
