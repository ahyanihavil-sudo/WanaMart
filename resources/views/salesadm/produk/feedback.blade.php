<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Feedback Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="mb-0">Feedback & Revisi Produk</h3>
          <div class="text-muted">{{ $produk->nama }}</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><strong>Catatan Evaluasi Admin</strong></div>
            <div class="card-body">
              @forelse($adminFeedbacks as $fb)
                <div class="border rounded p-2 mb-2">
                  <div class="d-flex justify-content-between">
                    <strong>{{ $fb->admin?->name ?? 'Admin' }}</strong>
                    <small class="text-muted">{{ $fb->created_at?->format('Y-m-d H:i') }}</small>
                  </div>
                  <div class="mt-1">{{ $fb->catatan_evaluasi ?? '-' }}</div>
                </div>
              @empty
                <div class="text-muted">Belum ada feedback dari admin.</div>
              @endforelse

              @if(auth()->check() && auth()->user()->role === 'admin')
                <hr>
                <form method="POST" action="{{ route('salesadm.produk.feedback.admin', $produk) }}">
                  @csrf
                  <div class="form-group">
                    <label>Catatan Evaluasi</label>
                    <textarea class="form-control" name="catatan_evaluasi" rows="3"></textarea>
                  </div>
                  <div class="form-group">
                    <label>Status</label>
                    <select class="form-control" name="status">
                      <option value="">-- Tidak mengubah status --</option>
                      <option value="pending">Pending</option>
                      <option value="acc">ACC</option>
                      <option value="reject">Reject</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Simpan Feedback</button>
                </form>
              @endif
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><strong>Revisi oleh Sales</strong></div>
            <div class="card-body">
              @forelse($salesRevisions as $rv)
                <div class="border rounded p-2 mb-2">
                  <div class="d-flex justify-content-between">
                    <strong>{{ $rv->sales?->name ?? 'Sales' }}</strong>
                    <small class="text-muted">{{ $rv->created_at?->format('Y-m-d H:i') }}</small>
                  </div>
                  <div class="mt-1">{{ $rv->catatan_revisi }}</div>
                </div>
              @empty
                <div class="text-muted">Belum ada revisi dari sales.</div>
              @endforelse

              @if(auth()->check() && auth()->user()->role === 'salesadm')
                <hr>
                <form method="POST" action="{{ route('salesadm.produk.feedback.sales', $produk) }}">
                  @csrf
                  <div class="form-group">
                    <label>Catatan Revisi</label>
                    <textarea class="form-control" name="catatan_revisi" rows="3" required></textarea>
                  </div>
                  <button type="submit" class="btn btn-success">Kirim Revisi</button>
                </form>
              @endif
            </div>
          </div>

          <div class="card">
            <div class="card-header"><strong>Riwayat Perubahan</strong></div>
            <div class="card-body">
              @forelse($histories as $h)
                <div class="border rounded p-2 mb-2">
                  <div class="d-flex justify-content-between">
                    <strong>{{ $h->action }}</strong>
                    <small class="text-muted">{{ $h->created_at?->format('Y-m-d H:i') }}</small>
                  </div>
                  <div class="text-muted">{{ $h->role ?? '-' }} - {{ $h->user?->name ?? '-' }}</div>
                  @if($h->note)
                    <div class="mt-1">{{ $h->note }}</div>
                  @endif
                </div>
              @empty
                <div class="text-muted">Belum ada riwayat.</div>
              @endforelse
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
