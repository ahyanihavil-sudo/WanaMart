<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Keranjang Transaksi</title>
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
          <li class="nav-item"><a href="{{ route('kasir.rekap.index') }}" class="nav-link"><i class="nav-icon fas fa-receipt"></i><p>Rekap</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="row">
      <div class="col-md-5">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Tambah Item</h3></div>
          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form method="POST" action="{{ route('kasir.penjualan.cart.add') }}">
              @csrf
              <div class="form-group">
                <label>Produk/Varian</label>
                <select name="varian_id" class="form-control" required>
                  <option value="">-- Pilih Varian --</option>
                  @foreach($varians as $v)
                    <option value="{{ $v->id }}">{{ $v->produk->nama ?? '-' }} - {{ $v->ukuran }} {{ $v->satuan }} (Rp {{ number_format($v->harga_jual_ecer ?? 0,0,',','.') }})</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah_varian" min="1" value="1" class="form-control" required>
              </div>
              <div class="d-flex justify-content-between">
                <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Keranjang</h3>
            <form method="POST" action="{{ route('kasir.penjualan.cart.clear') }}" class="mb-0">
              @csrf
              <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i> Bersihkan</button>
            </form>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <thead>
                <tr>
                  <th>Produk</th>
                  <th>Varian</th>
                  <th class="text-right">Harga</th>
                  <th class="text-center">Qty</th>
                  <th class="text-right">Subtotal</th>
                  <th></th>
                </tr>
                </thead>
                <tbody>
                @php($grand = 0)
                @forelse($cart as $row)
                  @php($sub = ($row['harga'] ?? 0) * ($row['jumlah_varian'] ?? 0))
                  @php($grand += $sub)
                  <tr>
                    <td>{{ $row['nama_produk'] }}</td>
                    <td>{{ $row['ukuran'] }} {{ $row['satuan'] }}</td>
                    <td class="text-right">Rp {{ number_format($row['harga'] ?? 0,0,',','.') }}</td>
                    <td class="text-center">{{ $row['jumlah_varian'] }}</td>
                    <td class="text-right">Rp {{ number_format($sub,0,',','.') }}</td>
                    <td class="text-right">
                      <form method="POST" action="{{ route('kasir.penjualan.cart.remove', $row['varian_id']) }}" class="mb-0 d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center">Keranjang kosong</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                <tr>
                  <th colspan="4" class="text-right">Total</th>
                  <th class="text-right">Rp {{ number_format($grand,0,',','.') }}</th>
                  <th></th>
                </tr>
                </tfoot>
              </table>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('kasir.penjualan.cart.checkout') }}" class="btn btn-success"><i class="fas fa-money-bill"></i> Lanjut Pembayaran</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
