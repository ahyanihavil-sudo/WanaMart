<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Keranjang Transaksi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .tab-content {
      padding-top: 20px;
    }
    .barcode-input {
      font-family: 'Courier New', monospace;
      font-size: 18px;
      letter-spacing: 2px;
    }
    .product-result {
      cursor: pointer;
      transition: background-color 0.2s;
    }
    .product-result:hover {
      background-color: #f8f9fa;
    }
    .scan-animation {
      border: 2px solid #007bff;
      animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(0,123,255,0.7); }
      70% { box-shadow: 0 0 0 10px rgba(0,123,255,0); }
      100% { box-shadow: 0 0 0 0 rgba(0,123,255,0); }
    }
    .quick-add-btn {
      transition: all 0.3s ease;
    }
    .quick-add-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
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
    <!-- Tambah Item Section - Full Width Top -->
    <div class="row mb-3">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-plus-circle"></i> Tambah Item ke Keranjang
            </h3>
            <div class="card-tools">
              <span class="badge badge-primary">Mode: Multi-Input</span>
            </div>
          </div>
          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @if(session('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Tab Navigation -->
            <ul class="nav nav-tabs" id="addItemTabs" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="scan-tab" data-toggle="tab" href="#scan" role="tab">
                  <i class="fas fa-barcode"></i> Scan Barcode
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="select-tab" data-toggle="tab" href="#select" role="tab">
                  <i class="fas fa-list"></i> Pilih Produk
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="search-tab" data-toggle="tab" href="#search" role="tab">
                  <i class="fas fa-search"></i> Cari Barcode
                </a>
              </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="addItemTabContent">
              <!-- Scan Barcode Tab -->
              <div class="tab-pane fade show active" id="scan" role="tabpanel">
                <div class="row">
                  <div class="col-md-6">
                    <form method="POST" action="{{ route('kasir.penjualan.cart.add') }}" id="scanForm">
                      @csrf
                      <div class="form-group">
                        <label for="barcode_scan">
                          <i class="fas fa-barcode"></i> Scan Barcode Produk
                        </label>
                        <input type="text" 
                               name="barcode" 
                               id="barcode_scan" 
                               class="form-control barcode-input scan-animation" 
                               placeholder="Arahkan scanner atau ketik barcode..."
                               autocomplete="off"
                               required>
                        <small class="text-muted">Gunakan scanner barcode atau ketik manual</small>
                      </div>
                      <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah_varian" min="1" value="1" class="form-control" required>
                      </div>
                      <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Tambah ke Keranjang
                      </button>
                    </form>
                  </div>
                  <div class="col-md-6">
                    <!-- Product Preview -->
                    <div id="scanPreview" class="mt-3" style="display: none;">
                      <div class="alert alert-info">
                        <h6><i class="fas fa-check-circle"></i> Produk Ditemukan:</h6>
                        <div id="scanProductInfo"></div>
                      </div>
                    </div>
                    <!-- Quick Stats -->
                    <div class="row mt-4">
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Items di Keranjang</span>
                            <span class="info-box-number">{{ count($cart) }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-success"><i class="fas fa-box"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Total Produk</span>
                            <span class="info-box-number">{{ count($varians) }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Pilih Produk Tab -->
              <div class="tab-pane fade" id="select" role="tabpanel">
                <div class="row">
                  <div class="col-md-6">
                    <form method="POST" action="{{ route('kasir.penjualan.cart.add') }}" id="selectForm">
                      @csrf
                      <div class="form-group">
                        <label for="varian_id">
                          <i class="fas fa-box"></i> Pilih Produk/Varian
                        </label>
                        <select name="varian_id" id="varian_id" class="form-control" required>
                          <option value="">-- Pilih Produk --</option>
                          @foreach($varians as $v)
                            <option value="{{ $v->id }}" 
                                    data-harga="{{ $v->harga_jual_ecer ?? 0 }}"
                                    data-barcode="{{ $v->barcode ?? '' }}"
                                    data-stok="{{ optional($v->persediaan)->jumlah_persediaan ?? 0 }}">
                              {{ $v->produk->nama ?? '-' }} - {{ $v->ukuran }} {{ $v->satuan }}
                              (Rp {{ number_format($v->harga_jual_ecer ?? 0, 0, ',', '.') }})
                              @if($v->barcode) [{{ $v->barcode }}]@endif
                            </option>
                          @endforeach
                        </select>
                      </div>
                      <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah_varian" min="1" value="1" class="form-control" required>
                      </div>
                      <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Tambah ke Keranjang
                      </button>
                    </form>
                  </div>
                  <div class="col-md-6">
                    <!-- Product Info -->
                    <div id="productInfo" class="mt-3" style="display: none;">
                      <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Informasi Produk:</h6>
                        <div id="selectedProductInfo"></div>
                      </div>
                    </div>
                    <!-- Quick Stats -->
                    <div class="row mt-4">
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Items di Keranjang</span>
                            <span class="info-box-number">{{ count($cart) }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-success"><i class="fas fa-box"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Total Produk</span>
                            <span class="info-box-number">{{ count($varians) }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Cari Barcode Tab -->
              <div class="tab-pane fade" id="search" role="tabpanel">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="barcode_search">
                        <i class="fas fa-search"></i> Cari Barcode/Nama Produk
                      </label>
                      <div class="input-group">
                        <input type="text" 
                               id="barcode_search" 
                               class="form-control" 
                               placeholder="Ketik barcode atau nama produk..."
                               autocomplete="off">
                        <div class="input-group-append">
                          <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <!-- Quick Stats -->
                    <div class="row">
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Items di Keranjang</span>
                            <span class="info-box-number">{{ count($cart) }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="info-box">
                          <span class="info-box-icon bg-success"><i class="fas fa-box"></i></span>
                          <div class="info-box-content">
                            <span class="info-box-text">Total Produk</span>
                            <span class="info-box-number">{{ count($varians) }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Search Results -->
                <div class="row mt-3">
                  <div class="col-12">
                    <div id="searchResults" style="max-height: 300px; overflow-y: auto;">
                      <div class="text-muted text-center p-3">
                        <i class="fas fa-search fa-2x mb-2"></i>
                        <p>Mulai mengetik untuk mencari produk</p>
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

    <!-- Keranjang Section - Full Width Bottom -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">
              <i class="fas fa-shopping-cart"></i> Keranjang Belanja
              <span class="badge badge-primary ml-2">{{ count($cart) }} Items</span>
            </h3>
            <div class="btn-group">
              <form method="POST" action="{{ route('kasir.penjualan.cart.clear') }}" class="mb-0 d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                  <i class="fas fa-trash"></i> Bersihkan Keranjang
                </button>
              </form>
              <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary ml-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-striped table-hover mb-0">
                <thead class="thead-dark">
                <tr>
                  <th width="5%">No</th>
                  <th width="25%">Produk</th>
                  <th width="20%">Varian</th>
                  <th width="15%" class="text-right">Harga</th>
                  <th width="10%" class="text-center">Qty</th>
                  <th width="15%" class="text-right">Subtotal</th>
                  <th width="10%" class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @php($grand = 0; $no = 1)
@forelse($cart as $row)
  @php($sub = ($row['harga'] ?? 0) * ($row['jumlah_varian'] ?? 0))
  @php($grand += $sub)
  <tr>
    <td class="text-center">{{ $no++ }}</td>
    <td>
      <strong>{{ $row['nama_produk'] ?? '-' }}</strong>
    </td>
    <td>
      {{ $row['ukuran'] ?? '-' }} {{ $row['satuan'] ?? '' }}
      @if(!empty($row['barcode']))
        <br><small class="text-muted">[{{ $row['barcode'] }}]</small>
      @endif
    </td>
    <td class="text-right">Rp {{ number_format($row['harga'] ?? 0, 0, ',', '.') }}</td>
    <td class="text-center">
      <span class="badge badge-info">{{ $row['jumlah_varian'] ?? 0 }}</span>
    </td>
    <td class="text-right font-weight-bold">Rp {{ number_format($sub, 0, ',', '.') }}</td>
    <td class="text-center">
      <form method="POST" action="{{ route('kasir.penjualan.cart.remove', $row['varian_id']) }}" class="mb-0 d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Item">
          <i class="fas fa-trash"></i>
        </button>
      </form>
    </td>
  </tr>
@empty
  <tr>
    <td colspan="7" class="text-center text-muted p-5">
      <i class="fas fa-shopping-cart fa-3x mb-3"></i>
      <h5>Keranjang Masih Kosong</h5>
      <p>Silakan tambah produk ke keranjang terlebih dahulu</p>
    </td>
  </tr>
@endforelse
</tbody>
@if(!empty($cart))
<tfoot>
<tr class="bg-primary text-white">
  <td colspan="4" class="text-right font-weight-bold">Total Keseluruhan:</td>
  <td class="text-center font-weight-bold">{{ count($cart) }}</td>
  <td class="text-right font-weight-bold">Rp {{ number_format($grand, 0, ',', '.') }}</td>
  <td></td>
</tr>
</tfoot>
@endif
</table>
</div>
</div>
@if(!empty($cart))
<div class="card-footer bg-light">
  <div class="row align-items-center">
    <div class="col-md-8">
      <div class="d-flex align-items-center">
        <i class="fas fa-info-circle text-info mr-2"></i>
        <small class="text-muted">
          Total {{ count($cart) }} item dengan nilai Rp {{ number_format($grand, 0, ',', '.') }}
        </small>
      </div>
    </div>
    <div class="col-md-4 text-right">
      <a href="{{ route('kasir.penjualan.cart.checkout') }}" class="btn btn-success btn-lg">
        <i class="fas fa-credit-card"></i> Proses Checkout
        <i class="fas fa-arrow-right ml-2"></i>
      </a>
    </div>
  </div>
</div>
@endif
</div>
</div>
</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    // Auto-focus barcode scanner
    $('#barcode_scan').focus();
    
    // Handle barcode scan
    $('#barcode_scan').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            const barcode = $(this).val();
            if (barcode) {
                lookupBarcode(barcode);
            }
        }
    });
    
    // Lookup barcode function
    function lookupBarcode(barcode) {
        $.get('{{ route("kasir.penjualan.search-barcode") }}', { barcode: barcode })
            .done(function(data) {
                if (data.success) {
                    showScanPreview(data.varian);
                    // Auto-fill quantity and submit after 1 second
                    setTimeout(function() {
                        $('#scanForm').submit();
                    }, 1000);
                } else {
                    alert('Barcode tidak ditemukan: ' + barcode);
                    $('#barcode_scan').val('').focus();
                }
            })
            .fail(function() {
                alert('Terjadi kesalahan saat mencari barcode');
            });
    }
    
    // Show scan preview
    function showScanPreview(product) {
        const preview = $('#scanPreview');
        const info = $('#scanProductInfo');
        
        info.html(`
            <strong>${product.nama_produk}</strong><br>
            ${product.ukuran} ${product.satuan}<br>
            Harga: Rp ${number_format(product.harga, 0, ',', '.')}<br>
            Stok: ${product.persediaan} ${product.satuan}<br>
            ${product.barcode ? `Barcode: ${product.barcode}` : ''}
        `);
        
        preview.show();
    }
    
    // Handle product selection
    $('#varian_id').on('change', function() {
        const selected = $(this).find(':selected');
        const harga = selected.data('harga');
        const barcode = selected.data('barcode');
        const stok = selected.data('stok');
        
        if (harga) {
            $('#productInfo').show();
            $('#selectedProductInfo').html(`
                <strong>Harga:</strong> Rp ${number_format(harga, 0, ',', '.')}<br>
                <strong>Stok tersedia:</strong> ${stok} ${selected.text().match(/(\w+)$/)[1]}<br>
                ${barcode ? `<strong>Barcode:</strong> ${barcode}<br>` : ''}
            `);
        } else {
            $('#productInfo').hide();
        }
    });
    
    // Handle search
    let searchTimeout;
    $('#barcode_search').on('input', function() {
        const query = $(this).val();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            $('#searchResults').html(`
                <div class="text-muted text-center p-3">
                    <i class="fas fa-search fa-2x mb-2"></i>
                    <p>Ketik minimal 2 karakter untuk mencari</p>
                </div>
            `);
            return;
        }
        
        searchTimeout = setTimeout(function() {
            searchProducts(query);
        }, 300);
    });
    
    // Search products function
    function searchProducts(query) {
        $.get('{{ route("kasir.penjualan.search-product") }}', { q: query })
            .done(function(data) {
                displaySearchResults(data);
            })
            .fail(function() {
                $('#searchResults').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan saat mencari
                    </div>
                `);
            });
    }
    
    // Display search results
    function displaySearchResults(products) {
        const results = $('#searchResults');
        
        if (products.length === 0) {
            results.html(`
                <div class="text-muted text-center p-3">
                    <i class="fas fa-search fa-2x mb-2"></i>
                    <p>Tidak ada produk ditemukan</p>
                </div>
            `);
            return;
        }
        
        let html = '';
        products.forEach(function(product) {
            html += `
                <div class="product-result border-bottom p-3" onclick="quickAddProduct(${product.id})">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>${product.nama_produk}</strong><br>
                            <small class="text-muted">
                                ${product.ukuran} ${product.satuan} | 
                                Stok: ${product.persediaan} | 
                                ${product.barcode ? `Barcode: ${product.barcode} | ` : ''}
                                Rp ${number_format(product.harga, 0, ',', '.')}
                            </small>
                        </div>
                        <button class="btn btn-sm btn-primary quick-add-btn">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            `;
        });
        
        results.html(html);
    }
    
    // Quick add product
    function quickAddProduct(varianId) {
        const quantity = prompt('Jumlah:', '1');
        if (quantity && quantity > 0) {
            const form = $('<form>', {
                method: 'POST',
                action: '{{ route("kasir.penjualan.cart.add") }}'
            });
            
            form.append($('<input>', { type: 'hidden', name: '_token', value: '{{ csrf_token() }}' }));
            form.append($('<input>', { type: 'hidden', name: 'varian_id', value: varianId }));
            form.append($('<input>', { type: 'hidden', name: 'jumlah_varian', value: quantity }));
            
            form.appendTo('body').submit();
        }
    }
    
    // Clear search
    $('#clearSearch').on('click', function() {
        $('#barcode_search').val('');
        $('#searchResults').html(`
            <div class="text-muted text-center p-3">
                <i class="fas fa-search fa-2x mb-2"></i>
                <p>Mulai mengetik untuk mencari produk</p>
            </div>
        `);
    });
    
    // Tab change handlers
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr('href');
        
        if (target === '#scan') {
            $('#barcode_scan').focus();
        } else if (target === '#select') {
            $('#varian_id').focus();
        } else if (target === '#search') {
            $('#barcode_search').focus();
        }
    });
    
    // Number format helper
    function number_format(number, decimals, dec_point, thousands_sep) {
        number = (number + '').replace(/[^0-9+-Ee.]/g, '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function (n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (sep) {
            var re = /(-?\d+)(\d{3})/;
            while (re.test(s[0])) {
                s[0] = s[0].replace(re, '$1' + sep + '$2');
            }
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
});
</script>
</body>
</html>
