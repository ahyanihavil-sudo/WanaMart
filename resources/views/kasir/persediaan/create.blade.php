<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Tambah Persediaan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="{{ route('kasir.persediaan.index') }}">Daftar Persediaan</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('kasir.penjualan.index') }}">Penjualan</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('kasir.rekap.index') }}">Rekap</a></li>
    </ul>
  </nav>

  <div class="content-wrapper p-3">
    <div class="container" style="max-width:720px;">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Tambah Persediaan</h3></div>
        <form method="POST" action="{{ route('kasir.persediaan.store') }}">
          @csrf
          <div class="card-body">
            @if ($errors->any())
              <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="mb-3">
              <label class="form-label">Produk/Varian</label>
              <select name="varian_id" class="form-control" required>
                <option value="">-- Pilih Varian --</option>
                @foreach($varians as $v)
                  <option value="{{ $v->id }}">{{ $v->produk->nama ?? '-' }} - {{ $v->ukuran }} {{ $v->satuan }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Jumlah Persediaan</label>
              <input type="number" min="1" name="jumlah_persediaan" class="form-control" value="{{ old('jumlah_persediaan',1) }}" required>
            </div>
          </div>
          <div class="card-footer d-flex">
            <a href="{{ route('kasir.persediaan.index') }}" class="btn btn-secondary mr-2">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
