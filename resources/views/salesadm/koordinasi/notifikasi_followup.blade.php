<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Notifikasi & Follow-Up</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <h3 class="mb-0">Koordinasi &amp; Revisi</h3>
          <div class="text-muted">Notifikasi &amp; Follow-Up</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      <ol class="breadcrumb bg-transparent p-0 mb-3">
        <li class="breadcrumb-item"><a href="/salesadm">Home</a></li>
        <li class="breadcrumb-item">Koordinasi &amp; Revisi</li>
        <li class="breadcrumb-item active">Notifikasi &amp; Follow-Up</li>
      </ol>

      <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('salesadm.koordinasi.feedbackAdmin') }}">Feedback Admin</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('salesadm.koordinasi.revisiProduk') }}">Revisi Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('salesadm.koordinasi.notifikasiFollowUp') }}">Notifikasi &amp; Follow-Up</a>
        </li>
      </ul>

      <div class="card">
        <div class="card-body">
          <div class="alert alert-info">
            Tujuan: Sales tidak ketinggalan reminder revisi, feedback baru dari admin, dan produk yang masuk tahap approval.
          </div>

          <div class="card mb-3">
            <div class="card-header">
              <strong>Reminder Revisi Belum Selesai</strong>
              <span class="badge badge-warning ml-2">Perlu Follow-Up</span>
            </div>
            <div class="card-body">
              <div class="text-muted">Contoh: Produk <strong>EcoGlow Skincare</strong> masih menunggu revisi dari Sales.</div>
              <div class="mt-2">
                <button type="button" class="btn btn-sm btn-primary" disabled>Buka Revisi Produk</button>
              </div>
            </div>
          </div>

          <div class="card mb-3">
            <div class="card-header">
              <strong>Feedback Baru dari Admin</strong>
              <span class="badge badge-info ml-2">Baru</span>
            </div>
            <div class="card-body">
              <div class="text-muted">Contoh: Admin memberikan catatan baru untuk produk <strong>Kopi Nusantara Blend</strong>.</div>
              <div class="mt-2">
                <button type="button" class="btn btn-sm btn-primary" disabled>Lihat Feedback Admin</button>
              </div>
            </div>
          </div>

          <div class="card mb-0">
            <div class="card-header">
              <strong>Produk Masuk Tahap Approval</strong>
              <span class="badge badge-success ml-2">Diproses</span>
            </div>
            <div class="card-body">
              <div class="text-muted">Contoh: Produk <strong>SmartHome Security System</strong> sudah dikirim dan sedang tahap approval Admin.</div>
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
