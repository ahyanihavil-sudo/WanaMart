<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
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
      <li class="nav-item"><a href="/salesadm" class="nav-link">Beranda</a></li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/salesadm" class="brand-link text-center">
      <img src="/storage/SLI_Logo.jpg" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9; width:32px; height:32px; object-fit:cover; margin-top:-4px;">
      <span class="brand-text font-weight-light ml-1">SalesAdm</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="/salesadm" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Beranda</p></a></li>
          <li class="nav-header">Produk</li>
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link active"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-header">Koordinasi &amp; Revisi</li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-comments"></i>
              <p>
                Koordinasi &amp; Revisi
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('salesadm.koordinasi.feedbackAdmin') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Feedback Admin</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Produk</h3>
        <a class="btn btn-primary btn-sm" href="{{ route('salesadm.produk.create') }}"><i class="fas fa-plus"></i> Tambah</a>
      </div>
      <div class="card-header p-0">
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link {{ empty($status) ? 'active' : '' }}" href="{{ route('salesadm.produk.index') }}">
              Semua
              <span class="badge badge-secondary ml-1">{{ $totalCount ?? 0 }}</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($status === 'pending') ? 'active' : '' }}" href="{{ route('salesadm.produk.index', ['status' => 'pending']) }}">
              Pending
              <span class="badge badge-warning ml-1">{{ $statusCounts['pending'] ?? 0 }}</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($status === 'acc') ? 'active' : '' }}" href="{{ route('salesadm.produk.index', ['status' => 'acc']) }}">
              Di-ACC
              <span class="badge badge-success ml-1">{{ $statusCounts['acc'] ?? 0 }}</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ ($status === 'reject') ? 'active' : '' }}" href="{{ route('salesadm.produk.index', ['status' => 'reject']) }}">
              Di-REJECT
              <span class="badge badge-danger ml-1">{{ $statusCounts['reject'] ?? 0 }}</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Mitra</th>
                <th>Jumlah</th>
                <th>Metode Promosi</th>
                <th>Status</th>
                <th>Harga Ecer</th>
                <th>Harga Grosir</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($produks as $i => $p)
              <tr>
                <td>{{ $produks->firstItem() + $i }}</td>
                <td>
                  @if($p->display_image)
                    <img src="{{ asset('storage/' . $p->display_image) }}" alt="{{ $p->nama }}" style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                  @else
                    <img src="https://via.placeholder.com/50x50?text=No+Image" alt="No Image" style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                  @endif
                </td>
                <td>{{ $p->nama }}</td>
                <td>{{ optional($p->kategori)->nama }}</td>
                <td>{{ $p->mitra ?? '-' }}</td>
                <td>{{ $p->jumlah_produk ?? '-' }}</td>
                <td>
                  @if($p->metode_promosi)
                    <span class="badge badge-info" style="font-size: 0.75em;">{{ $p->metode_promosi }}</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  @if($p->status === 'acc')
                    <span class="badge badge-success">Di-ACC</span>
                  @elseif($p->status === 'reject')
                    <span class="badge badge-danger">Di-REJECT</span>
                  @else
                    <span class="badge badge-warning">Pending</span>
                  @endif
                </td>
                <td>{{ number_format((float)$p->harga_jual_ecer, 0, ',', '.') }}</td>
                <td>{{ number_format((float)$p->harga_jual_grosir, 0, ',', '.') }}</td>
                <td>
                  <a href="{{ route('salesadm.produk.edit', $p->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                </td>
              </tr>
              @empty
              <tr><td colspan="11" class="text-center">Belum ada produk</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if(method_exists($produks, 'links'))
      <div class="card-footer">{{ $produks->links() }}</div>
      @endif
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
</script>
</body>
</html>
