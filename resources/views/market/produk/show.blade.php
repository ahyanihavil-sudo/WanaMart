<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $produk->nama }} - Detail Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .thumb-list { gap: .5rem; }
    .thumb-item { width: 72px; height: 72px; border: 1px solid #e9ecef; border-radius: .25rem; overflow: hidden; cursor: pointer; background: #fff; display: flex; align-items: center; justify-content: center; }
    .thumb-item img { max-width: 100%; max-height: 100%; object-fit: cover; }
    .thumb-item.active { border-color: #007bff; box-shadow: 0 0 0 .2rem rgba(0,123,255,.25); }
    .variant-card { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
    .variant-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important; background-color: #f8f9fa; }
    .variant-card.active { border-color: #007bff; background-color: #f8f9fa; }
    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background-color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #28a745;
      border: 2px solid #fff;
      transition: all 0.3s ease;
    }
    .user-avatar i {
      font-size: 24px;
    }
    .user-avatar:hover {
      transform: scale(1.1);
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    /* Dropdown animations */
    .animated {
      animation-duration: 0.3s;
      animation-fill-mode: both;
    }
    .fadeIn {
      animation-name: fadeIn;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-green navbar-light">
    <div class="container">
      <a href="{{ route('market.index') }}" class="navbar-brand d-flex align-items-center">
        <img src="{{ asset('storage/program/wannagrow-logo.jpeg') }}" alt="WanaGrow" style="height:36px; width:auto; margin-right: 10px;"/>
        <span class="text-white font-weight-bold">WanaGrow</span>
      </a>
      <div class="navbar-nav ml-auto">
        @auth('customer')
          <div class="nav-item">
            <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-outline-light btn-sm">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
              </button>
            </form>
          </div>
        @else
          <a href="#" class="nav-link" data-toggle="modal" data-target="#loginModal">Login</a>
          <a href="{{ route('customer.register') }}" class="nav-link ml-2">Register</a>
        @endauth
      </div>
    </div>
  </nav>
  <div class="content-wrapper">
    <div class="content">
      <div class="container py-4">
        <div class="row">
          <div class="col-md-6 mb-3">
            @php
              $images = [];
              $selectedVarianId = request('varian_id');
              $varians = $produk->varians;
              if ($selectedVarianId) {
                $varians = $varians->where('id', (int)$selectedVarianId);
              }
              foreach ($varians as $v) {
                if (is_array($v->gambar)) { $images = array_merge($images, $v->gambar); }
                elseif (is_string($v->gambar) && $v->gambar) { $images[] = $v->gambar; }
              }
              $images = array_values(array_filter(array_unique($images)));
              $first = $images[0] ?? $produk->display_image;
            @endphp
            <div class="card mb-2">
              <div class="card-body d-flex align-items-center justify-content-center" style="height:360px;">
                @if($first)
                  <img id="mainImage" src="{{ asset('storage/'.$first) }}" alt="{{ $produk->nama }}" style="max-width:100%; max-height:100%; object-fit:contain;">
                @else
                  <span class="text-muted">Tidak ada gambar</span>
                @endif
              </div>
            </div>
            @if(count($images) > 0)
              <div class="d-flex overflow-auto thumb-list py-1">
                @foreach($images as $i => $img)
                  <div class="thumb-item {{ $i===0 ? 'active' : '' }}" data-img="{{ asset('storage/'.$img) }}">
                    <img src="{{ asset('storage/'.$img) }}" alt="{{ $produk->nama }} {{ $i+1 }}">
                  </div>
                @endforeach
              </div>
            @endif

            @if($produk->varians->count())
              <h2 class="h6 mt-4">Varian</h2>
              <div class="row">
                @foreach($produk->varians as $v)
                  <div class="col-6 col-md-4 mb-3">
                    <div class="card variant-card h-100 {{ (string)request('varian_id') === (string)$v->id ? 'border-primary active' : '' }}">
                      <div class="card-body p-2">
                        <a href="{{ route('market.produk.show', ['produk' => $produk->id, 'varian_id' => $v->id]) }}" class="stretched-link text-reset text-decoration-none"></a>
                        <div class="font-weight-bold small">{{ $v->ukuran }} {{ $v->satuan }}</div>
                        <div class="text-muted" style="font-size:.8rem;">Ecer: Rp {{ number_format($v->harga_jual_ecer,0,',','.') }}</div>
                        <div class="text-muted" style="font-size:.8rem;">Grosir: Rp {{ number_format($v->harga_jual_grosir,0,',','.') }}</div>
                      </div>
                      <div class="card-footer py-2 bg-white d-flex justify-content-end">
                        <button class="btn btn-sm btn-primary" title="Tambah ke Keranjang" onclick="addToCart({{ $v->id }}, 1)">
                          <i class="fas fa-shopping-cart"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
          <div class="col-md-6">
            <h1 class="h4">{{ $produk->nama }}</h1>
            <div class="text-muted mb-2">Kategori: {{ $produk->kategori?->nama ?? '-' }}</div>
            <p>{{ $produk->deskripsi }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginModalLabel">Login Customer</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('customer.login.submit') }}" id="modalLoginForm">
          @csrf
          <div class="form-group">
            <label for="modalEmail">Email</label>
            <input type="email" class="form-control" id="modalEmail" name="email" placeholder="Email" required autofocus>
          </div>
          <div class="form-group">
            <label for="modalPassword">Password</label>
            <input type="password" class="form-control" id="modalPassword" name="password" placeholder="Password" required>
          </div>
          <div class="form-group">
            <div class="custom-control custom-checkbox">
              <input type="checkbox" class="custom-control-input" id="modalRemember" name="remember">
              <label class="custom-control-label" for="modalRemember">Remember Me</label>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <div class="text-center mt-3">
          <p>Belum punya akun? <a href="{{ route('customer.register') }}">Daftar disini</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
function addToCart(varianId, quantity = 1) {
    console.log('Adding to cart:', {varianId, quantity});
    
    $.ajax({
        url: '{{ route("market.cart.add") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            varian_id: varianId,
            quantity: quantity
        },
        success: function(response) {
            console.log('Cart add response:', response);
            if (response.success) {
                // Update cart count in navbar if it exists
                $('.cart-count').text(response.cart_count);
                // Show success message
                alert(response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Cart add error:', {xhr, status, error});
            console.error('Response text:', xhr.responseText);
            const errorData = xhr.responseJSON;
            alert(errorData?.message || 'Terjadi kesalahan saat menambahkan produk ke keranjang');
        }
    });
}
</script>
<script>
  $(function(){
    $('.thumb-item').on('click', function(){
      var url = $(this).data('img');
      $('#mainImage').attr('src', url);
      $('.thumb-item').removeClass('active');
      $(this).addClass('active');
    });
  });
</script>
</body>
</html>
