<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir</title>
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
                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
                </form>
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
                    <li class="nav-item"><a href="{{ route('kasir.dashboard') }}" class="nav-link active"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.penjualan.index') }}" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Penjualan</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.persediaan.index') }}" class="nav-link"><i class="nav-icon fas fa-boxes"></i><p>Persediaan</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.rekap.index') }}" class="nav-link"><i class="nav-icon fas fa-receipt"></i><p>Rekap</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.transaksi.index') }}" class="nav-link"><i class="nav-icon fas fa-shopping-cart"></i><p>Transaksi</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.riwayat-transaksi.index') }}" class="nav-link"><i class="nav-icon fas fa-history"></i><p>Riwayat Transaksi</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.stok-menipis.index') }}" class="nav-link"><i class="nav-icon fas fa-exclamation-triangle"></i><p>Stok Menipis</p></a></li>
                    <li class="nav-item"><a href="{{ route('kasir.laporan-metode-pembayaran.index') }}" class="nav-link"><i class="nav-icon fas fa-chart-pie"></i><p>Laporan Metode Pembayaran</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper" style="min-height: calc(100vh - 57px);">
        <section class="content pt-4">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Dashboard Kasir</h3>
                            </div>
                            <div class="card-body">
                                <p>Selamat datang, {{ auth()->user()->name }} (Role: {{ auth()->user()->role }})</p>
                                <p>Halaman ini khusus untuk kasir.</p>
                                <div class="row mt-3">
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-primary btn-block"><i class="fas fa-cash-register mr-1"></i> Penjualan</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.persediaan.index') }}" class="btn btn-info btn-block"><i class="fas fa-boxes mr-1"></i> Persediaan</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.rekap.index') }}" class="btn btn-success btn-block"><i class="fas fa-receipt mr-1"></i> Rekap</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-warning btn-block"><i class="fas fa-shopping-cart mr-1"></i> Transaksi</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.riwayat-transaksi.index') }}" class="btn btn-secondary btn-block"><i class="fas fa-history mr-1"></i> Riwayat</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.stok-menipis.index') }}" class="btn btn-danger btn-block"><i class="fas fa-exclamation-triangle mr-1"></i> Stok</a>
                                    </div>
                                    <div class="col-lg-1-7 col-md-4 col-6 mb-2">
                                        <a href="{{ route('kasir.laporan-metode-pembayaran.index') }}" class="btn btn-info btn-block"><i class="fas fa-chart-pie mr-1"></i> Laporan</a>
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
