<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Kasir Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .transaction-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
        }
        .transaction-detail {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .item-row {
            border-bottom: 1px solid #f8f9fa;
            transition: background-color 0.2s ease;
        }
        .item-row:hover {
            background-color: #f8f9fa;
        }
        .item-row:last-child {
            border-bottom: none;
        }
        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-top: 2px solid #dee2e6;
        }
        .payment-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
        }
        .btn-action {
            transition: transform 0.2s ease;
        }
        .btn-action:hover {
            transform: translateY(-2px);
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .transaction-detail {
                box-shadow: none;
                border: 1px solid #000;
            }
            .transaction-header {
                background: #000 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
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
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="no-print">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('kasir.riwayat-transaksi.index') }}">Riwayat Transaksi</a>
                        </li>
                        <li class="breadcrumb-item active">Detail Transaksi</li>
                    </ol>
                </nav>

                <!-- Transaction Detail -->
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="transaction-detail">
                            <!-- Header -->
                            <div class="transaction-header">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h2 class="mb-1">
                                            <i class="fas fa-receipt"></i> {{ $riwayat_transaksi->nomor_transaksi }}
                                        </h2>
                                        <p class="mb-0 opacity-75">Detail Transaksi</p>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <div class="text-white">
                                            <small>Status</small><br>
                                            <span class="badge badge-success payment-badge">
                                                <i class="fas fa-check-circle"></i> Selesai
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Transaction Info -->
                            <div class="p-4">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6 class="text-muted mb-2">Informasi Transaksi</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="120"><strong>Tanggal:</strong></td>
                                                <td>{{ $riwayat_transaksi->created_at->format('d/m/Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jam:</strong></td>
                                                <td>{{ $riwayat_transaksi->created_at->format('H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kasir:</strong></td>
                                                <td>{{ $riwayat_transaksi->user?->name ?? 'Tidak diketahui' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Metode:</strong></td>
                                                <td>
                                                    @switch($riwayat_transaksi->metode_bayar)
                                                        @case('tunai')
                                                            <span class="badge badge-success">Tunai</span>
                                                            @break
                                                        @case('qris')
                                                            <span class="badge badge-primary">QRIS</span>
                                                            @break
                                                        @case('transfer')
                                                            <span class="badge badge-info">Transfer</span>
                                                            @break
                                                        @default
                                                            <span class="badge badge-secondary">-</span>
                                                    @endswitch
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted mb-2">Ringkasan</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="120"><strong>Jumlah Item:</strong></td>
                                                <td>{{ $relatedTransactions->sum('jumlah_varian') }} item</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jenis Produk:</strong></td>
                                                <td>{{ $relatedTransactions->count() }} jenis</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total:</strong></td>
                                                <td class="text-success font-weight-bold">
                                                    Rp {{ number_format($relatedTransactions->sum('total_harga'), 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Items List -->
                                <h6 class="text-muted mb-3">Daftar Pembelian</h6>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="50">No</th>
                                                <th>Produk</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-right">Harga</th>
                                                <th class="text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($relatedTransactions as $index => $item)
                                                <tr class="item-row">
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <strong>{{ $item->varian?->produk?->nama ?? 'Produk tidak diketahui' }}</strong>
                                                        @if($item->varian?->ukuran || $item->varian?->satuan)
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ $item->varian?->ukuran ? $item->varian->ukuran . ' ' : '' }}{{ $item->varian?->satuan }}
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ $item->jumlah_varian }}</td>
                                                    <td class="text-right">
                                                        Rp {{ number_format($item->total_harga / $item->jumlah_varian, 0, ',', '.') }}
                                                    </td>
                                                    <td class="text-right font-weight-bold">
                                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-3">
                                                        <p class="text-muted">Tidak ada item dalam transaksi</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Total Section -->
                            <div class="total-section">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="text-muted">
                                            <small>
                                                <i class="fas fa-info-circle"></i> 
                                                Transaksi ini telah selesai dan tidak dapat diubah
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <h5 class="mb-2">Total Pembayaran</h5>
                                        <h3 class="text-success mb-0">
                                            Rp {{ number_format($relatedTransactions->sum('total_harga'), 0, ',', '.') }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-4 text-center no-print">
                            <a href="{{ route('kasir.riwayat-transaksi.struk', $riwayat_transaksi) }}" 
                               class="btn btn-success btn-lg btn-action" 
                               target="_blank">
                                <i class="fas fa-print"></i> Cetak Struk
                            </a>
                            <a href="{{ route('kasir.riwayat-transaksi.index') }}" 
                               class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-print functionality
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }
    
    if (getUrlParameter('print') === 'true') {
        setTimeout(function() {
            window.print();
        }, 500);
    }
    
    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl+P for print
        if (e.ctrlKey && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
        // ESC to go back
        if (e.key === 'Escape') {
            window.location.href = '{{ route('kasir.riwayat-transaksi.index') }}';
        }
    });
    
    // Print confirmation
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
