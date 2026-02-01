<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Kasir Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .stats-card {
            transition: transform 0.2s ease;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .transaction-row {
            transition: background-color 0.2s ease;
        }
        .transaction-row:hover {
            background-color: #f8f9fa;
        }
        .badge-payment {
            font-size: 0.75rem;
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .loading-overlay.show {
            display: flex;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Header -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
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

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">Kasir Panel</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('kasir.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.penjualan.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>Penjualan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.persediaan.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-boxes"></i>
                            <p>Persediaan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.rekap.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Rekap</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.transaksi.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.riwayat-transaksi.index') }}" class="nav-link active">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Transaksi</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-4">
                <!-- Header -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h3 class="mb-0">
                            <i class="fas fa-history"></i> Riwayat Transaksi
                        </h3>
                        <p class="text-muted">Lihat dan kelola riwayat transaksi yang telah terjadi</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stats-card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['total_transaksi'] }}</h4>
                                        <p class="mb-0">Total Transaksi</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-shopping-cart fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</h4>
                                        <p class="mb-0">Total Pendapatan</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-money-bill-wave fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['transaksi_hari_ini'] }}</h4>
                                        <p class="mb-0">Transaksi Hari Ini</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-calendar-day fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" action="{{ route('kasir.riwayat-transaksi.index') }}">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label for="tanggal_awal">Tanggal Awal</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal_awal" 
                                       name="tanggal_awal" 
                                       value="{{ request('tanggal_awal') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal_akhir">Tanggal Akhir</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal_akhir" 
                                       name="tanggal_akhir" 
                                       value="{{ request('tanggal_akhir') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="search">Cari Transaksi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="search" 
                                           name="search" 
                                           placeholder="No. transaksi atau nama kasir"
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="btn-group w-100">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('kasir.riwayat-transaksi.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-redo"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Transactions Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list"></i> Daftar Transaksi
                        </h5>
                        <div class="card-tools">
                            <span class="text-muted">
                                Menampilkan {{ $transaksis->count() }} dari {{ $transaksis->total() }} transaksi
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>No. Transaksi</th>
                                        <th>Tanggal & Jam</th>
                                        <th>Kasir</th>
                                        <th>Metode Pembayaran</th>
                                        <th class="text-right">Total Pembayaran</th>
                                        <th width="120" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $index => $transaksi)
                                        <tr class="transaction-row">
                                            <td>{{ $transaksis->firstItem() + $index }}</td>
                                            <td>
                                                <strong>{{ $transaksi->nomor_transaksi }}</strong>
                                            </td>
                                            <td>
                                                <small>{{ $transaksi->created_at->format('d/m/Y') }}</small><br>
                                                <small class="text-muted">{{ $transaksi->created_at->format('H:i:s') }}</small>
                                            </td>
                                            <td>
                                                {{ $transaksi->user?->name ?? 'Tidak diketahui' }}
                                            </td>
                                            <td>
                                                @switch($transaksi->metode_bayar)
                                                    @case('tunai')
                                                        <span class="badge badge-success badge-payment">Tunai</span>
                                                        @break
                                                    @case('qris')
                                                        <span class="badge badge-primary badge-payment">QRIS</span>
                                                        @break
                                                    @case('transfer')
                                                        <span class="badge badge-info badge-payment">Transfer</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-secondary badge-payment">-</span>
                                                @endswitch
                                            </td>
                                            <td class="text-right">
                                                <strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="{{ route('kasir.riwayat-transaksi.show', $transaksi) }}" 
                                                       class="btn btn-sm btn-info btn-action" 
                                                       title="Detail Transaksi">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('kasir.riwayat-transaksi.struk', $transaksi) }}" 
                                                       class="btn btn-sm btn-success btn-action" 
                                                       title="Cetak Struk"
                                                       target="_blank">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Tidak ada transaksi ditemukan</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        {{ $transaksis->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="text-center text-white">
        <i class="fas fa-spinner fa-spin fa-3x mb-3"></i>
        <h4>Memproses...</h4>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-submit filter on date change
    $('#tanggal_awal, #tanggal_akhir').on('change', function() {
        $(this).closest('form').submit();
    });
    
    // Show loading for print buttons
    $('.btn-action').on('click', function() {
        if ($(this).hasClass('btn-success')) {
            $('#loadingOverlay').addClass('show');
            setTimeout(() => {
                $('#loadingOverlay').removeClass('show');
            }, 2000);
        }
    });
    
    // Auto-refresh every 30 seconds
    setInterval(function() {
        // Only refresh if not currently filtering
        if (!window.location.search) {
            location.reload();
        }
    }, 30000);
    
    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl+F for search focus
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            $('#search').focus();
        }
        // Ctrl+R for reset filter
        if (e.ctrlKey && e.key === 'r') {
            e.preventDefault();
            window.location.href = '{{ route('kasir.riwayat-transaksi.index') }}';
        }
    });
    
    // Print preview
    $('.btn-success').on('click', function(e) {
        if (confirm('Cetak struk transaksi ini?')) {
            // Let the link work normally
        } else {
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>
