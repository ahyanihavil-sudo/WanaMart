<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Customer</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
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
          <div class="col-md-3">
            <div class="card">
              <div class="card-body text-center">
                <div class="mb-3">
                  <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h5>{{ $customer->name }}</h5>
                <p class="text-muted">{{ $customer->email }}</p>
              </div>
            </div>
          </div>
          <div class="col-md-9">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Profile Information</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nama Lengkap</label>
                      <input type="text" class="form-control" value="{{ $customer->name }}" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Email</label>
                      <input type="email" class="form-control" value="{{ $customer->email }}" readonly>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Telepon</label>
                      <input type="text" class="form-control" value="{{ $customer->phone ?? '-' }}" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Alamat</label>
                      <input type="text" class="form-control" value="{{ $customer->address ?? '-' }}" readonly>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <label>Tanggal Registrasi</label>
                      <input type="text" class="form-control" value="{{ $customer->created_at->format('d M Y H:i') }}" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="card mt-3">
              <div class="card-header">
                <h3 class="card-title">Order History</h3>
              </div>
              <div class="card-body">
                <p class="text-muted">Belum ada riwayat pesanan.</p>
              </div>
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
</body>
</html>
