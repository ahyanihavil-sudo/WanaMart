<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Menipis - Kasir Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .stats-card {
            transition: transform 0.2s ease;
            border-left: 4px solid;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .stats-card.aman {
            border-left-color: #28a745;
        }
        .stats-card.menipis {
            border-left-color: #ffc107;
        }
        .stats-card.habis {
            border-left-color: #dc3545;
        }
        .stats-card.total {
            border-left-color: #007bff;
        }
        .stock-row {
            transition: background-color 0.2s ease;
        }
        .stock-row:hover {
            background-color: #f8f9fa;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
        }
        .status-aman {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-menipis {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status-habis {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .stock-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .indicator-aman {
            background-color: #28a745;
        }
        .indicator-menipis {
            background-color: #ffc107;
        }
        .indicator-habis {
            background-color: #dc3545;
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
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .varian-list {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .varian-item {
            margin: 2px 0;
            padding: 2px 6px;
            background: #f8f9fa;
            border-radius: 3px;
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
                        <a href="{{ route('kasir.riwayat-transaksi.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Transaksi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.stok-menipis.index') }}" class="nav-link active">
                            <i class="nav-icon fas fa-exclamation-triangle"></i>
                            <p>Stok Menipis</p>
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
                            <i class="fas fa-exclamation-triangle"></i> Stok Menipis
                        </h3>
                        <p class="text-muted">Pantau ketersediaan stok produk secara real-time</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card total">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['total_produk'] }}</h4>
                                        <p class="mb-0">Total Produk</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-box fa-2x text-primary opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card aman">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['stok_aman'] }}</h4>
                                        <p class="mb-0">Stok Aman</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-check-circle fa-2x text-success opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card menipis">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['stok_menipis'] }}</h4>
                                        <p class="mb-0">Stok Menipis</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-exclamation-triangle fa-2x text-warning opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card habis">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="mb-0">{{ $stats['stok_habis'] }}</h4>
                                        <p class="mb-0">Stok Habis</p>
                                    </div>
                                    <div class="text-right">
                                        <i class="fas fa-times-circle fa-2x text-danger opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" action="{{ route('kasir.stok-menipis.index') }}">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label for="status_filter">Status Stok</label>
                                <select class="form-control" id="status_filter" name="status_filter">
                                    <option value="">Semua Status</option>
                                    <option value="aman" {{ request('status_filter') == 'aman' ? 'selected' : '' }}>Stok Aman</option>
                                    <option value="menipis" {{ request('status_filter') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                                    <option value="habis" {{ request('status_filter') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="kategori_id">Kategori</label>
                                <select class="form-control" id="kategori_id" name="kategori_id">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="search">Cari Produk</label>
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
                                           placeholder="Nama produk..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="btn-group w-100">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <button type="button" class="btn btn-success" id="refreshBtn">
                                        <i class="fas fa-sync"></i> Refresh
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Stock Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list"></i> Daftar Stok Produk
                        </h5>
                        <div class="card-tools">
                            <span class="text-muted">
                                Menampilkan {{ count($produkData) }} dari {{ $produks->total() }} produk
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Produk</th>
                                        <th width="100" class="text-center">Stok Tersedia</th>
                                        <th width="120" class="text-center">Status Stok</th>
                                        <th width="120">Kategori</th>
                                        <th width="100">Satuan</th>
                                        <th width="80">Info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($produkData as $index => $item)
                                        <tr class="stock-row">
                                            <td>{{ $produks->firstItem() + $index }}</td>
                                            <td>
                                                <strong>{{ $item['produk']->nama }}</strong>
                                                <div class="varian-list">
                                                    @foreach($item['varians'] as $varian)
                                                        <div class="varian-item">
                                                            <span class="stock-indicator indicator-{{ $varian['status']['color'] }}"></span>
                                                            {{ $varian['ukuran'] ? $varian['ukuran'] . ' ' : '' }}{{ $varian['satuan'] }}: {{ $varian['stok'] }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <strong>{{ $item['total_stok'] }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <span class="status-badge status-{{ $item['status']['color'] }}">
                                                    <i class="{{ $item['status']['icon'] }}"></i>
                                                    {{ $item['status']['label'] }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $item['produk']->kategori->nama ?? 'Tidak ada kategori' }}
                                            </td>
                                            <td>
                                                @if(count($item['varians']) > 0)
                                                    {{ $item['varians'][0]['satuan'] }}
                                                    @if(count($item['varians']) > 1)
                                                        <small class="text-muted">(+{{ count($item['varians']) - 1 }})</small>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                @if($item['status']['label'] === 'Menipis')
                                                    <span class="text-warning" title="Stok menipis, segera lakukan pengisian ulang">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                    </span>
                                                @elseif($item['status']['label'] === 'Habis')
                                                    <span class="text-danger" title="Stok habis, tidak dapat melakukan penjualan">
                                                        <i class="fas fa-times-circle"></i>
                                                    </span>
                                                @else
                                                    <span class="text-success" title="Stok aman">
                                                        <i class="fas fa-check-circle"></i>
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Tidak ada produk ditemukan</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        {{ $produks->links() }}
                    </div>
                </div>

                <!-- Legend -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <small class="text-muted">
                                    <strong>Legenda Status:</strong>
                                    <span class="stock-indicator indicator-aman"></span> Aman (>10) | 
                                    <span class="stock-indicator indicator-menipis"></span> Menipis (1-10) | 
                                    <span class="stock-indicator indicator-habis"></span> Habis (0)
                                </small>
                            </div>
                        </div>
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
        <h4>Memperbarui data stok...</h4>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-submit filter on change
    $('#status_filter, #kategori_id').on('change', function() {
        $(this).closest('form').submit();
    });
    
    // Refresh button
    $('#refreshBtn').on('click', function() {
        refreshStockData();
    });
    
    // Auto-refresh every 60 seconds
    setInterval(function() {
        refreshStockData(false);
    }, 60000);
    
    // Highlight critical stocks
    highlightCriticalStocks();
    
    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl+R for refresh
        if (e.ctrlKey && e.key === 'r') {
            e.preventDefault();
            refreshStockData();
        }
        // Ctrl+F for search focus
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            $('#search').focus();
        }
    });
    
    function refreshStockData(showLoading = true) {
        if (showLoading) {
            $('#loadingOverlay').addClass('show');
        }
        
        $.ajax({
            url: '/kasir/stok-menipis/refresh',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    // Update statistics
                    updateStatistics(response.stats);
                    
                    // Show notification
                    showNotification('success', response.message);
                    
                    // Reload page after 1 second to get fresh data
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                }
            },
            error: function() {
                showNotification('error', 'Gagal memperbarui data stok');
            },
            complete: function() {
                if (showLoading) {
                    $('#loadingOverlay').removeClass('show');
                }
            }
        });
    }
    
    function updateStatistics(stats) {
        // Update statistics cards with animation
        $('.stats-card').each(function(index) {
            $(this).addClass('pulse');
            setTimeout(function() {
                $(this).removeClass('pulse');
            }, 1000);
        });
    }
    
    function highlightCriticalStocks() {
        // Add pulse animation to critical stocks
        $('.status-habis').closest('tr').addClass('table-danger');
        $('.status-menipis').closest('tr').addClass('table-warning');
    }
    
    function showNotification(type, message) {
        let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let alert = $(`<div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">
            ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>`);
        $('body').append(alert);
        setTimeout(() => alert.alert('close'), 3000);
    }
    
    // Auto-refresh when page becomes visible again
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            refreshStockData(false);
        }
    });
});
</script>
</body>
</html>
