<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kasir Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .product-card {
            transition: all 0.2s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            border-color: #007bff;
        }
        .product-card.selected {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        .cart-item {
            transition: all 0.2s ease;
        }
        .cart-item:hover {
            background-color: #f8f9fa;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .quantity-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .payment-method-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid #dee2e6;
        }
        .payment-method-card:hover {
            border-color: #007bff;
        }
        .payment-method-card.selected {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        .search-bar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: white;
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        .cart-section {
            position: sticky;
            top: 80px;
            height: calc(100vh - 120px);
            overflow-y: auto;
        }
        .product-grid {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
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
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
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
                        <a href="{{ route('kasir.transaksi.index') }}" class="nav-link active">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content">
            <!-- Search Bar -->
            <div class="search-bar">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" 
                                       class="form-control" 
                                       id="searchInput" 
                                       placeholder="Cari produk atau input barcode..."
                                       autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="kategoriFilter">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 text-right">
                            <button class="btn btn-warning" id="clearCartBtn">
                                <i class="fas fa-trash"></i> Kosongkan Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="container-fluid pt-3">
                <div class="row">
                    <!-- Product List (Left) -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-box"></i> Daftar Produk
                                </h5>
                            </div>
                            <div class="card-body p-3">
                                <div class="product-grid" id="productGrid">
                                    @foreach($produks as $produk)
                                        @if($produk->varians->count() > 0)
                                            <div class="product-card card mb-3 fade-in" data-product-id="{{ $produk->id }}">
                                                <div class="card-body">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-8">
                                                            <h6 class="mb-1">{{ $produk->nama }}</h6>
                                                            <small class="text-muted">{{ $produk->kategori->nama ?? 'Tidak ada kategori' }}</small>
                                                            <div class="mt-2">
                                                                @foreach($produk->varians->take(2) as $varian)
                                                                    <span class="badge badge-info mr-1">
                                                                        {{ $varian->ukuran ? $varian->ukuran . ' ' : '' }}{{ $varian->satuan }}
                                                                    </span>
                                                                @endforeach
                                                                @if($produk->varians->count() > 2)
                                                                    <span class="badge badge-secondary">+{{ $produk->varians->count() - 2 }} lagi</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 text-right">
                                                            <div class="text-success font-weight-bold">
                                                                Rp {{ number_format($produk->varians->first()->harga_jual_ecer ?? 0, 0, ',', '.') }}
                                                            </div>
                                                            <button class="btn btn-primary btn-sm mt-2 add-to-cart-btn" 
                                                                    data-product-id="{{ $produk->id }}"
                                                                    data-varian-id="{{ $produk->varians->first()->id }}">
                                                                <i class="fas fa-plus"></i> Tambah
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart (Right) -->
                    <div class="col-lg-4">
                        <div class="card cart-section">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-shopping-cart"></i> Keranjang Belanja
                                    <span class="badge badge-primary float-right" id="cartCount">{{ count($cart) }}</span>
                                </h5>
                            </div>
                            <div class="card-body p-3">
                                <!-- Cart Items -->
                                <div id="cartItems">
                                    @forelse($cart as $varianId => $item)
                                        <div class="cart-item card mb-2 fade-in" data-varian-id="{{ $varianId }}">
                                            <div class="card-body p-2">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">{{ $item['nama_produk'] }}</h6>
                                                        <small class="text-muted">
                                                            {{ $item['ukuran'] ? $item['ukuran'] . ' ' : '' }}{{ $item['satuan'] }}
                                                        </small>
                                                        <div class="text-success font-weight-bold">
                                                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="quantity-control mb-2">
                                                            <button class="btn btn-sm btn-outline-secondary quantity-btn minus-btn"
                                                                    data-varian-id="{{ $varianId }}">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="number" 
                                                                   class="form-control text-center quantity-input" 
                                                                   value="{{ $item['quantity'] }}" 
                                                                   min="1" 
                                                                   max="100"
                                                                   style="width: 60px;"
                                                                   data-varian-id="{{ $varianId }}">
                                                            <button class="btn btn-sm btn-outline-secondary quantity-btn plus-btn"
                                                                    data-varian-id="{{ $varianId }}">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                        <button class="btn btn-sm btn-danger remove-item-btn"
                                                                data-varian-id="{{ $varianId }}">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mt-2 text-right">
                                                    <strong>Subtotal: Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                            <p>Keranjang kosong</p>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Payment Section -->
                                @if(!empty($cart))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="mb-3">
                                            <h6>Metode Pembayaran</h6>
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="payment-method-card card text-center p-2" data-method="tunai">
                                                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                                        <small class="d-block">Tunai</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="payment-method-card card text-center p-2" data-method="qris">
                                                        <i class="fas fa-qrcode fa-2x text-primary"></i>
                                                        <small class="d-block">QRIS</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="payment-method-card card text-center p-2" data-method="transfer">
                                                        <i class="fas fa-exchange-alt fa-2x text-info"></i>
                                                        <small class="d-block">Transfer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="tunaiSection" style="display: none;">
                                            <div class="form-group">
                                                <label>Uang Diterima:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp</span>
                                                    </div>
                                                    <input type="number" 
                                                           class="form-control" 
                                                           id="amountReceived" 
                                                           placeholder="0"
                                                           min="0"
                                                           step="1000">
                                                </div>
                                            </div>
                                            <div class="alert alert-info" id="changeInfo" style="display: none;">
                                                <strong>Kembalian: Rp <span id="changeAmount">0</span></strong>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5>Total:</h5>
                                                <h5 class="text-success">Rp <span id="totalAmount">{{ number_format($total, 0, ',', '.') }}</span></h5>
                                            </div>
                                            
                                            <button class="btn btn-success btn-lg btn-block pulse" id="payBtn" disabled>
                                                <i class="fas fa-check"></i> Bayar & Simpan Transaksi
                                            </button>
                                            
                                            <button class="btn btn-secondary btn-block mt-2" id="cancelBtn">
                                                <i class="fas fa-times"></i> Batal Transaksi
                                            </button>
                                        </div>
                                    </div>
                                @endif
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
        <h4>Memproses transaksi...</h4>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Transaksi Berhasil
                </h5>
            </div>
            <div class="modal-body" id="successModalBody">
                <!-- Content will be filled by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="printBtn">
                    <i class="fas fa-print"></i> Print Struk
                </button>
                <button type="button" class="btn btn-success" id="newTransactionBtn">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    let selectedPaymentMethod = null;
    let cartData = @json($cart);
    
    // Search functionality
    $('#searchInput').on('input', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('.product-card').each(function() {
            let productName = $(this).find('h6').text().toLowerCase();
            let isVisible = productName.includes(searchTerm);
            $(this).toggle(isVisible);
        });
    });
    
    // Category filter
    $('#kategoriFilter').on('change', function() {
        let kategoriId = $(this).val();
        if (kategoriId === '') {
            $('.product-card').show();
        } else {
            // This would need to be implemented with AJAX call
            window.location.href = `{{ route('kasir.transaksi.index') }}?kategori_id=${kategoriId}`;
        }
    });
    
    // Add to cart
    $('.add-to-cart-btn').on('click', function() {
        let varianId = $(this).data('varian-id');
        addToCart(varianId, 1);
    });
    
    // Quantity controls
    $(document).on('click', '.plus-btn', function() {
        let varianId = $(this).data('varian-id');
        let input = $(`.quantity-input[data-varian-id="${varianId}"]`);
        let currentQty = parseInt(input.val());
        updateCart(varianId, currentQty + 1);
    });
    
    $(document).on('click', '.minus-btn', function() {
        let varianId = $(this).data('varian-id');
        let input = $(`.quantity-input[data-varian-id="${varianId}"]`);
        let currentQty = parseInt(input.val());
        if (currentQty > 1) {
            updateCart(varianId, currentQty - 1);
        }
    });
    
    $(document).on('change', '.quantity-input', function() {
        let varianId = $(this).data('varian-id');
        let quantity = parseInt($(this).val());
        if (quantity >= 1 && quantity <= 100) {
            updateCart(varianId, quantity);
        } else {
            $(this).val(cartData[varianId]?.quantity || 1);
        }
    });
    
    // Remove item
    $(document).on('click', '.remove-item-btn', function() {
        let varianId = $(this).data('varian-id');
        if (confirm('Hapus item ini dari keranjang?')) {
            removeFromCart(varianId);
        }
    });
    
    // Clear cart
    $('#clearCartBtn').on('click', function() {
        if (confirm('Kosongkan seluruh keranjang?')) {
            clearCart();
        }
    });
    
    // Payment method selection
    $('.payment-method-card').on('click', function() {
        $('.payment-method-card').removeClass('selected');
        $(this).addClass('selected');
        selectedPaymentMethod = $(this).data('method');
        
        if (selectedPaymentMethod === 'tunai') {
            $('#tunaiSection').show();
            $('#amountReceived').focus();
        } else {
            $('#tunaiSection').hide();
        }
        checkPayButton();
    });
    
    // Amount received calculation
    $('#amountReceived').on('input', function() {
        let amount = parseFloat($(this).val()) || 0;
        let total = parseFloat('{{ $total }}');
        let change = amount - total;
        
        if (change >= 0) {
            $('#changeAmount').text(number_format(change, 0, ',', '.'));
            $('#changeInfo').show();
        } else {
            $('#changeInfo').hide();
        }
        checkPayButton();
    });
    
    // Pay button
    $('#payBtn').on('click', function() {
        processPayment();
    });
    
    // Cancel button
    $('#cancelBtn').on('click', function() {
        if (confirm('Batalkan transaksi ini?')) {
            clearCart();
        }
    });
    
    // New transaction button
    $('#newTransactionBtn').on('click', function() {
        $('#successModal').modal('hide');
        location.reload();
    });
    
    // Functions
    function addToCart(varianId, quantity) {
        $.ajax({
            url: `{{ route('kasir.transaksi.add') }}`,
            method: 'POST',
            data: {
                varian_id: varianId,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.message);
                    updateCartDisplay(response.cart_count, response.cart_total);
                    setTimeout(() => location.reload(), 500);
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                showNotification('error', message);
            }
        });
    }
    
    function updateCart(varianId, quantity) {
        $.ajax({
            url: `{{ route('kasir.transaksi.update') }}`,
            method: 'POST',
            data: {
                varian_id: varianId,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    updateCartDisplay(response.cart_count, response.cart_total);
                    updateCartItems(response.cart_items);
                } else {
                    showNotification('error', response.message);
                    location.reload();
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                showNotification('error', message);
                location.reload();
            }
        });
    }
    
    function removeFromCart(varianId) {
        $.ajax({
            url: `/kasir/transaksi/remove/${varianId}`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.message);
                    updateCartDisplay(response.cart_count, response.cart_total);
                    $(`.cart-item[data-varian-id="${varianId}"]`).fadeOut();
                    setTimeout(() => location.reload(), 300);
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                showNotification('error', message);
            }
        });
    }
    
    function clearCart() {
        $.ajax({
            url: `{{ route('kasir.transaksi.clear') }}`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.message);
                    location.reload();
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                showNotification('error', message);
            }
        });
    }
    
    function processPayment() {
        let amountReceived = selectedPaymentMethod === 'tunai' ? 
            parseFloat($('#amountReceived').val()) || 0 : 
            parseFloat('{{ $total }}');
        
        $('#loadingOverlay').addClass('show');
        
        $.ajax({
            url: `{{ route('kasir.transaksi.pay') }}`,
            method: 'POST',
            data: {
                payment_method: selectedPaymentMethod,
                amount_received: amountReceived,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#loadingOverlay').removeClass('show');
                if (response.success) {
                    showSuccessModal(response.transaction_data);
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function(xhr) {
                $('#loadingOverlay').removeClass('show');
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                showNotification('error', message);
            }
        });
    }
    
    function checkPayButton() {
        let canPay = selectedPaymentMethod !== null;
        if (selectedPaymentMethod === 'tunai') {
            let amount = parseFloat($('#amountReceived').val()) || 0;
            let total = parseFloat('{{ $total }}');
            canPay = canPay && amount >= total;
        }
        $('#payBtn').prop('disabled', !canPay);
    }
    
    function updateCartDisplay(count, total) {
        $('#cartCount').text(count);
        $('#totalAmount').text(number_format(total, 0, ',', '.'));
    }
    
    function updateCartItems(items) {
        // This would update the cart items dynamically
        // For simplicity, we're reloading the page
    }
    
    function showSuccessModal(transactionData) {
        let content = `
            <div class="text-center">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h5>Transaksi Berhasil!</h5>
                <p class="mb-2"><strong>Total: Rp ${number_format(transactionData.total, 0, ',', '.')}</strong></p>
                <p class="mb-2"><strong>Metode: ${transactionData.payment_method.toUpperCase()}</strong></p>
                ${transactionData.payment_method === 'tunai' ? 
                    `<p class="mb-2">Bayar: Rp ${number_format(transactionData.amount_received, 0, ',', '.')}</p>
                     <p class="mb-2">Kembalian: Rp ${number_format(transactionData.change, 0, ',', '.')}</p>` : ''}
                <p class="text-muted small">${transactionData.transaction_time}</p>
            </div>
        `;
        $('#successModalBody').html(content);
        $('#successModal').modal('show');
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
    
    function number_format(number, decimals, dec_point, thousands_sep) {
        // Simple number format function
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
    }
});
</script>
</body>
</html>
