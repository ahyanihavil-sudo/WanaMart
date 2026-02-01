<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Metode Pembayaran - Kasir Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .payment-card {
            transition: transform 0.2s ease;
            border-left: 4px solid;
        }
        .payment-card:hover {
            transform: translateY(-2px);
        }
        .payment-card.tunai {
            border-left-color: #28a745;
        }
        .payment-card.qris {
            border-left-color: #007bff;
        }
        .payment-card.transfer {
            border-left-color: #17a2b8;
        }
        .trend-up {
            color: #28a745;
        }
        .trend-down {
            color: #dc3545;
        }
        .trend-neutral {
            color: #6c757d;
        }
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .payment-table {
            font-size: 0.95rem;
        }
        .payment-table th {
            border-top: 2px solid #dee2e6;
        }
        .percentage-bar {
            height: 8px;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--color) 0%, var(--color) var(--percentage), #e9ecef var(--percentage), #e9ecef 100%);
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }
        .no-print {
            display: block !important;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .payment-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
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
                        <a href="{{ route('kasir.riwayat-transaksi.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Transaksi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.stok-menipis.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-exclamation-triangle"></i>
                            <p>Stok Menipis</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kasir.laporan-metode-pembayaran.index') }}" class="nav-link active">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Laporan Metode Pembayaran</p>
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
                            <i class="fas fa-chart-pie"></i> Laporan Metode Pembayaran
                        </h3>
                        <p class="text-muted">Analisis transaksi berdasarkan metode pembayaran</p>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section no-print">
                    <form method="GET" action="{{ route('kasir.laporan-metode-pembayaran.index') }}">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label for="tanggal">Tanggal Laporan</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       value="{{ $tanggal->format('Y-m-d') }}"
                                       max="{{ now()->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-8">
                                <div class="btn-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Tampilkan Laporan
                                    </button>
                                    <button type="button" class="btn btn-success" onclick="window.print()">
                                        <i class="fas fa-print"></i> Cetak Rekap
                                    </button>
                                    <a href="{{ route('kasir.laporan-metode-pembayaran.export', ['tanggal' => $tanggal->format('Y-m-d')]) }}" 
                                       class="btn btn-info" 
                                       target="_blank">
                                        <i class="fas fa-file-pdf"></i> Export PDF
                                    </a>
                                    <button type="button" class="btn btn-secondary" onclick="location.href='{{ route('kasir.laporan-metode-pembayaran.index') }}'">
                                        <i class="fas fa-redo"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Daily Summary -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card bg-primary">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5 class="text-white mb-1">Ringkasan Harian</h5>
                                        <p class="text-white mb-0">
                                            <strong>{{ $dailySummary['tanggal'] }}</strong>
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <h4 class="text-white mb-0">{{ $dailySummary['total_transaksi'] }}</h4>
                                        <p class="text-white mb-0">Total Transaksi</p>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <h4 class="text-white mb-0">Rp {{ number_format($dailySummary['total_nominal'], 0, ',', '.') }}</h4>
                                        <p class="text-white mb-0">Total Nominal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Cards -->
                <div class="row mb-4">
                    @foreach($paymentStats as $method => $stats)
                        <div class="col-md-4">
                            <div class="card payment-card {{ $method }}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="card-title mb-1">
                                                <i class="{{ $stats['icon'] }}"></i> {{ $stats['display_name'] }}
                                            </h5>
                                            <div class="row no-gutters">
                                                <div class="col-6">
                                                    <small class="text-muted">Transaksi</small>
                                                    <h4 class="mb-0">{{ $stats['jumlah_transaksi'] }}</h4>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <small class="text-muted">Nominal</small>
                                                    <h4 class="mb-0">Rp {{ number_format($stats['total_nominal'], 0, ',', '.') }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right ml-3">
                                            @if(isset($trends[$method]))
                                                <div class="mb-1">
                                                    <i class="{{ $trends[$method]['transaksi_icon'] }}"></i>
                                                    <small class="{{ $trends[$method]['transaksi_trend'] > 0 ? 'trend-up' : ($trends[$method]['transaksi_trend'] < 0 ? 'trend-down' : 'trend-neutral') }}">
                                                        {{ $trends[$method]['transaksi_trend'] > 0 ? '+' : '' }}{{ $trends[$method]['transaksi_trend'] }}%
                                                    </small>
                                                </div>
                                                <div>
                                                    <i class="{{ $trends[$method]['nominal_icon'] }}"></i>
                                                    <small class="{{ $trends[$method]['nominal_trend'] > 0 ? 'trend-up' : ($trends[$method]['nominal_trend'] < 0 ? 'trend-down' : 'trend-neutral') }}">
                                                        {{ $trends[$method]['nominal_trend'] > 0 ? '+' : '' }}{{ $trends[$method]['nominal_trend'] }}%
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Percentage Bar -->
                                    @if($dailySummary['total_nominal'] > 0)
                                        <?php $percentage = ($stats['total_nominal'] / $dailySummary['total_nominal']) * 100; ?>
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">Persentase</small>
                                                <small class="font-weight-bold">{{ number_format($percentage, 1) }}%</small>
                                            </div>
                                            <div class="percentage-bar" style="--percentage: {{ $percentage }}%; --color: {{ $stats['color'] === 'success' ? '#28a745' : ($stats['color'] === 'primary' ? '#007bff' : '#17a2b8') }};"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Detailed Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-table"></i> Detail Per Metode Pembayaran
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered payment-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="25%">Metode Pembayaran</th>
                                        <th width="15%" class="text-center">Jumlah Transaksi</th>
                                        <th width="20%" class="text-right">Total Nominal</th>
                                        <th width="15%" class="text-center">Persentase</th>
                                        <th width="15%" class="text-center">Rata-rata</th>
                                        <th width="10%" class="text-center">Trend</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paymentStats as $method => $stats)
                                        <tr>
                                            <td>
                                                <i class="{{ $stats['icon'] }}"></i> 
                                                <strong>{{ $stats['display_name'] }}</strong>
                                            </td>
                                            <td class="text-center">{{ $stats['jumlah_transaksi'] }}</td>
                                            <td class="text-right">Rp {{ number_format($stats['total_nominal'], 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                @if($dailySummary['total_nominal'] > 0)
                                                    {{ number_format(($stats['total_nominal'] / $dailySummary['total_nominal']) * 100, 1) }}%
                                                @else
                                                    0%
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($stats['jumlah_transaksi'] > 0)
                                                    Rp {{ number_format($stats['total_nominal'] / $stats['jumlah_transaksi'], 0, ',', '.') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(isset($trends[$method]))
                                                    <i class="{{ $trends[$method]['nominal_icon'] }}"></i>
                                                    <small class="{{ $trends[$method]['nominal_trend'] > 0 ? 'trend-up' : ($trends[$method]['nominal_trend'] < 0 ? 'trend-down' : 'trend-neutral') }}">
                                                        {{ $trends[$method]['nominal_trend'] > 0 ? '+' : '' }}{{ $trends[$method]['nominal_trend'] }}%
                                                    </small>
                                                @else
                                                    <i class="fas fa-minus text-muted"></i>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr class="font-weight-bold">
                                        <td>Total Keseluruhan</td>
                                        <td class="text-center">{{ $dailySummary['total_transaksi'] }}</td>
                                        <td class="text-right">Rp {{ number_format($dailySummary['total_nominal'], 0, ',', '.') }}</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">
                                            @if($dailySummary['total_transaksi'] > 0)
                                                Rp {{ number_format($dailySummary['total_nominal'] / $dailySummary['total_transaksi'], 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">-</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>Keterangan:</strong> Laporan menunjukkan data transaksi untuk tanggal {{ $tanggal->format('d F Y') }}
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> Trend dibandingkan dengan hari sebelumnya
                                        </small>
                                    </div>
                                </div>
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
        <h4>Memproses laporan...</h4>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-submit on date change
    $('#tanggal').on('change', function() {
        $(this).closest('form').submit();
    });
    
    // Set today as default if empty
    if (!$('#tanggal').val()) {
        $('#tanggal').val(new Date().toISOString().split('T')[0]);
    }
    
    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl+P for print
        if (e.ctrlKey && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
        // Ctrl+E for export
        if (e.ctrlKey && e.key === 'e') {
            e.preventDefault();
            window.open($('a[href*="export"]').attr('href'), '_blank');
        }
    });
    
    // Print preview
    window.onbeforeprint = function() {
        $('.no-print').hide();
    };
    
    window.onafterprint = function() {
        $('.no-print').show();
    };
    
    // Auto-refresh every 5 minutes when on today's report
    var today = new Date().toISOString().split('T')[0];
    var selectedDate = $('#tanggal').val();
    
    if (selectedDate === today) {
        setInterval(function() {
            location.reload();
        }, 300000); // 5 minutes
    }
    
    // Show loading for export
    $('a[href*="export"]').on('click', function() {
        $('#loadingOverlay').addClass('show');
        setTimeout(function() {
            $('#loadingOverlay').removeClass('show');
        }, 2000);
    });
});
</script>
</body>
</html>
