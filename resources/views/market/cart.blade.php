<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .cart-item-checkbox {
      width: 20px;
      height: 20px;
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
    .cart-item-image {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }
    .cart-summary {
      position: sticky;
      bottom: 0;
      background: white;
      border-top: 1px solid #dee2e6;
      padding: 1rem;
    }
  </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-green navbar-light">
    <div class="container">
      <a href="{{ route('market.index') }}" class="navbar-brand">
        <img src="{{ asset('storage/program/wannagrow-logo.jpeg') }}" alt="Wannagrow" style="height:36px; width:auto;"/>
      </a>
    </div>
  </nav>
  <div class="content-wrapper">
    <div class="content">
      <div class="container py-4">
        <div class="row">
          <div class="col-md-8">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                  <i class="fas fa-shopping-cart"></i> Keranjang Belanja
                  <span class="badge badge-primary ml-2">{{ count($cartItems) }}</span>
                </h3>
                @if(count($cartItems) > 0)
                  <form method="POST" action="{{ url('/cart/clear') }}" class="mb-0 d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus semua item dari keranjang?')">
                      <i class="fas fa-trash"></i> Kosongkan
                    </button>
                  </form>
                @endif
              </div>
              <div class="card-body p-0">
                @forelse($cartItems as $item)
                  <div class="cart-item border-bottom p-3">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <input type="checkbox" 
                               class="cart-item-checkbox" 
                               {{ $item['selected'] ? 'checked' : '' }}
                               onchange="toggleSelection('{{ $item['key'] }}', this.checked)">
                      </div>
                      <div class="col-auto">
                        @if($item['varian']->display_image)
                          <img src="{{ asset('storage/'.$item['varian']->display_image) }}" 
                               alt="{{ $item['varian']->produk->nama }}" 
                               class="cart-item-image">
                        @else
                          <div class="cart-item-image bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-image text-muted"></i>
                          </div>
                        @endif
                      </div>
                      <div class="col">
                        <h6 class="mb-1">{{ $item['varian']->produk->nama }}</h6>
                        <small class="text-muted">{{ $item['varian']->ukuran }} {{ $item['varian']->satuan }}</small>
                        <div class="mt-2">
                          <span class="font-weight-bold">Rp {{ number_format($item['varian']->harga_jual_ecer, 0, ',', '.') }}</span>
                        </div>
                      </div>
                      <div class="col-auto">
                        <div class="quantity-control">
                          <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" 
                                  onclick="updateQuantity('{{ $item['key'] }}', {{ $item['quantity'] - 1 }})">-</button>
                          <span class="mx-2">{{ $item['quantity'] }}</span>
                          <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" 
                                  onclick="updateQuantity('{{ $item['key'] }}', {{ $item['quantity'] + 1 }})">+</button>
                        </div>
                      </div>
                      <div class="col-auto">
                        <div class="text-right">
                          <div class="font-weight-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                          <form method="POST" action="{{ url('/cart') }}/{{ $item['key'] }}" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini?')">
                              <i class="fas fa-trash"></i>
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @empty
                  <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Keranjang masih kosong</h5>
                    <p class="text-muted">Belum ada produk di keranjang belanja Anda</p>
                    <a href="{{ route('market.index') }}" class="btn btn-primary">
                      <i class="fas fa-shopping-bag"></i> Mulai Belanja
                    </a>
                  </div>
                @endforelse
              </div>
            </div>
          </div>
          @if(count($cartItems) > 0)
            <div class="col-md-4">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Ringkasan Belanja</h5>
                </div>
                <div class="card-body">
                  <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal ({{ count(array_filter($cartItems, fn($i) => $i['selected'])) }} item):</span>
                    <span>Rp {{ number_format($selectedTotal, 0, ',', '.') }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-3">
                    <span>Total:</span>
                    <span class="font-weight-bold">Rp {{ number_format($selectedTotal, 0, ',', '.') }}</span>
                  </div>
                  <button class="btn btn-success btn-block" {{ $selectedTotal == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-check"></i> Checkout ({{ count(array_filter($cartItems, fn($i) => $i['selected'])) }} item)
                  </button>
                  <a href="{{ route('market.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                    <i class="fas fa-arrow-left"></i> Lanjut Belanja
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

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
function updateQuantity(key, quantity) {
    if (quantity < 1) return;
    
    $.ajax({
        url: `{{ url('/cart') }}/${key}`,
        method: 'PUT',
        data: {
            _token: '{{ csrf_token() }}',
            quantity: quantity
        },
        success: function() {
            location.reload();
        }
    });
}

function toggleSelection(key, selected) {
    $.ajax({
        url: `{{ url('/cart') }}/${key}/toggle`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            selected: selected
        },
        success: function(response) {
            location.reload();
        }
    });
}
</script>
</body>
</html>
