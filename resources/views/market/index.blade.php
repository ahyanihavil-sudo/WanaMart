<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saluran Luka Indonesia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
      .main-header .navbar-nav .nav-link,
      .main-header .navbar-nav .dropdown-toggle {
        border-radius: .25rem;
        transition: background-color .15s ease-in-out;
      }
      .main-header .navbar-nav .nav-link:hover,
      .main-header .navbar-nav .dropdown-toggle:hover {
        background-color: #f1f3f5; /* light gray */
      }

      /* Product card hover effect */
      .card.card-product { transition: transform .15s ease, box-shadow .15s ease; }
      .card.card-product:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; }

      /* Custom Nav Tabs styling */
      .nav-pills-custom {
          display: flex;
          flex-wrap: nowrap;
          overflow-x: auto;
          scrollbar-width: none;
          -ms-overflow-style: none;
      }
      .nav-pills-custom::-webkit-scrollbar { display: none; }
      .nav-pills-custom .nav-link { white-space: nowrap; }
      .nav-pills-custom .nav-link.active { background-color: #28a745; border-color: #28a745; }
      
      /* User Avatar styling */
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

      .nav-pills-custom .nav-link {
          padding: 0.5rem 1rem;
          border-radius: 50rem;
          white-space: nowrap;
          color: #6c757d;
          transition: all 0.15s ease-in-out;
      }
      .nav-pills-custom .nav-link:hover {
          color: #495057;
          background: #e9ecef;
      }
      .nav-pills-custom .nav-link.active {
          color: #fff;
          background: #007bff;
      }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-green sticky-top">
        <div class="container">
            <a href="{{ route('market.index') }}" class="navbar-brand d-flex align-items-center">
                <img src="{{ asset('storage/program/wannagrow-logo.jpeg') }}" alt="WanaGrow" style="height:36px; width:auto; margin-right: 10px;"/>
                <span class="text-white font-weight-bold">WanaGrow</span>
            </a>
            <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                <ul class="navbar-nav">
                    @foreach($menus as $m)
                        @if($m->children->count())
                            <li class="nav-item dropdown">
                                <a id="menu-{{ $m->id }}" href="#" class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ $m->title }}</a>
                                <div class="dropdown-menu" aria-labelledby="menu-{{ $m->id }}">
                                    @foreach($m->children as $c)
                                        <a class="dropdown-item" href="{{ $c->url ?? '#' }}" target="{{ $c->target ?? '_self' }}">{{ $c->title }}</a>
                                    @endforeach
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ $m->url ?? '#' }}" target="{{ $m->target ?? '_self' }}">{{ $m->title }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>
                <form method="GET" action="{{ route('market.index') }}" class="form-inline ml-3 w-100">
                    <div class="input-group w-100">
                        <input class="form-control" type="search" placeholder="Cari program..." aria-label="Search" name="q" value="{{ request('q') }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>
                <div class="navbar-nav ml-3">
                    <a href="{{ route('market.cart') }}" class="nav-link position-relative" title="Keranjang">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge badge-danger cart-count" style="position: absolute; top: 0; right: 0; font-size: 0.7em;">0</span>
                    </a>
                </div>
            </div>
            <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                @if(auth()->guard('customer')->check())
                    <li class="nav-item">
                        <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-toggle="modal" data-target="#loginModal">Login</a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a class="nav-link" href="{{ route('customer.register') }}">Register</a>
                    </li>
                @endif
            </ul>
        </div>
    </nav>



    <div class="content-wrapper">
        <div class="content">
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div id="programCarousel" class="carousel slide mb-4" data-ride="carousel">
                            <ol class="carousel-indicators">
                                @foreach($programs as $idx => $pg)
                                    <li data-target="#programCarousel" data-slide-to="{{ $idx }}" class="{{ $idx===0 ? 'active' : '' }}"></li>
                                @endforeach
                            </ol>
                            <div class="carousel-inner">
                                @forelse($programs as $i => $pg)
                                    <div class="carousel-item {{ $i===0 ? 'active' : '' }}">
                                        <img class="d-block w-100" src="{{ asset('storage/'.$pg->gambar_program) }}" alt="{{ $pg->nama_program }}" style="max-height:420px;object-fit:cover;">
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <h5 class="text-muted">Belum ada program</h5>
                                    </div>
                                @endforelse
                            </div>
                            @if($programs->count() > 1)
                            <a class="carousel-control-prev" href="#programCarousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#programCarousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                            @endif
                        </div>

                        <div class="text-center">
                            <h1 class="h4 mb-2">Selamat datang di Saluran Luka Indonesia</h1>
                            <p class="text-muted mb-3">Silakan login atau register untuk mulai berbelanja.</p>
                            <button class="btn btn-primary mr-2" type="button" data-toggle="modal" data-target="#customerLoginModal">Login Customer</button>
                            <a class="btn btn-outline-primary" href="{{ route('customer.register') }}">Register Customer</a>
                        </div>

                        <hr class="my-4">
                        <h2 class="h5 mb-3">Kategori</h2>
                        <div class="card">
                            <div class="card-body p-0">
                                <!-- Nav tabs as pills -->
                                <ul class="nav nav-pills nav-pills-custom mb-3" id="custom-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link {{ !request('kategori_id') ? 'active' : '' }}"
                                           href="{{ route('market.index') }}">
                                            Semua
                                        </a>
                                    </li>
                                    @foreach($kategoris as $kat)
                                        <li class="nav-item">
                                            <a class="nav-link {{ (string)request('kategori_id') === (string)$kat->id ? 'active' : '' }}"
                                               href="{{ route('market.index', ['kategori_id' => $kat->id]) }}">
                                                {{ $kat->nama }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                                <!-- Products grid -->
                                <div class="row px-2">
                                    @forelse($produks as $p)
                                        @php $img = $p->display_image; @endphp
                                        <div class="col-6 col-md-4 col-lg-3 mb-3">
                                            <a href="{{ route('market.produk.show', $p) }}" class="text-reset text-decoration-none">
                                                <div class="card card-product h-100 shadow-sm">
                                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                                                        @if($img)
                                                            <img src="{{ asset('storage/'.$img) }}" alt="{{ $p->nama }}" style="max-height:100%; max-width:100%; object-fit:cover;">
                                                        @else
                                                            <span class="text-muted">Tidak ada gambar</span>
                                                        @endif
                                                    </div>
                                                    <div class="card-body p-2">
                                                        <div class="small text-muted mb-1">{{ $p->kategori?->nama ?? '-' }}</div>
                                                        <div class="font-weight-bold" style="min-height: 40px;">{{ $p->nama }}</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="text-muted">Belum ada produk.</div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="main-footer text-center">
        <strong>&copy; <script>document.write(new Date().getFullYear())</script> Saluran Luka Indonesia</strong>
    </footer>
</div>

<!-- Modal: Customer Login -->
<div class="modal fade" id="customerLoginModal" tabindex="-1" role="dialog" aria-labelledby="customerLoginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Login Customer</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" action="{{ route('customer.login.submit') }}">
        @csrf
        <div class="modal-body">
          @if($errors->any())
            <div class="alert alert-danger small mb-2">
              <ul class="mb-0">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <div class="form-group mb-2">
            <label for="modal_customer_email" class="sr-only">Email</label>
            <input id="modal_customer_email" name="email" type="email" class="form-control form-control-sm" placeholder="Email" value="{{ old('email') }}" required autofocus>
          </div>
          <div class="form-group mb-2">
            <label for="modal_customer_password" class="sr-only">Password</label>
            <input id="modal_customer_password" name="password" type="password" class="form-control form-control-sm" placeholder="Password" required>
          </div>
          <div class="form-group form-check mb-0">
            <input type="checkbox" class="form-check-input" id="modal_remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small" for="modal_remember">Ingat saya</label>
          </div>
        </div>
        <div class="modal-footer">
          <a href="{{ route('customer.register') }}" class="btn btn-link small mr-auto">Daftar</a>
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm">Masuk</button>
        </div>
      </form>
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
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if(session('status'))
          <div class="alert alert-success">
            {{ session('status') }}
          </div>
        @endif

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
// Update cart count on page load
$(document).ready(function() {
    updateCartCount();
});

function updateCartCount() {
    $.get('{{ route("market.cart.count") }}', function(response) {
        $('.cart-count').text(response.count);
    });
}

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
            if (response.success) {
                $('.cart-count').text(response.cart_count);
                alert(response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Cart add error:', {xhr, status, error});
            const errorData = xhr.responseJSON;
            alert(errorData?.message || 'Terjadi kesalahan saat menambahkan produk ke keranjang');
        }
    });
}

// Handle login modal form submission
$('#modalLoginForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            // Redirect to marketplace on successful login
            window.location.href = '{{ route("market.index") }}';
        },
        error: function(xhr) {
            // Show validation errors
            var errors = xhr.responseJSON;
            var errorHtml = '<div class="alert alert-danger"><ul class="mb-0">';
            
            if (errors.errors) {
                $.each(errors.errors, function(key, value) {
                    errorHtml += '<li>' + value[0] + '</li>';
                });
            } else {
                errorHtml += '<li>' + (errors.message || 'Terjadi kesalahan') + '</li>';
            }
            
            errorHtml += '</ul></div>';
            
            // Remove old alerts and show new ones
            $('#loginModal .alert').remove();
            $('#loginModal .modal-body').prepend(errorHtml);
        }
    });
});

// Clear modal errors when modal is hidden
$('#loginModal').on('hidden.bs.modal', function() {
    $('#loginModal .alert').remove();
    $('#modalLoginForm')[0].reset();
});
</script>

<!-- Auto-open modal jika ada error validasi (mis. login gagal) -->
<script>
  $(function(){
    var showLoginModal = @json($errors->any());
    if (showLoginModal) {
      $('#customerLoginModal').modal('show');
    }
  });
</script>
</body>
</html>
