<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Checklist Kelayakan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="mb-0">Checklist Kelayakan Produk</h3>
          <div class="text-muted">Checklist standar kelayakan promosi (UI saja)</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="form-group">
            <label>Produk</label>
            <input type="text" class="form-control" placeholder="Cari / pilih produk...">
          </div>

          <div class="alert alert-info">
            <strong>Tujuan:</strong> Membantu Sales memenuhi standar perusahaan sebelum produk disetujui.
          </div>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Poin Checklist</th>
                  <th style="width:160px;">Status</th>
                  <th>Catatan</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Foto produk jelas (minimal 1 foto utama)</td>
                  <td>
                    <select class="form-control">
                      <option>Lolos</option>
                      <option>Belum</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control" placeholder="Catatan"></td>
                </tr>
                <tr>
                  <td>Deskripsi lengkap (manfaat, cara pakai, dll)</td>
                  <td>
                    <select class="form-control">
                      <option>Lolos</option>
                      <option>Belum</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control" placeholder="Catatan"></td>
                </tr>
                <tr>
                  <td>Harga sesuai dan tidak kosong</td>
                  <td>
                    <select class="form-control">
                      <option>Lolos</option>
                      <option>Belum</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control" placeholder="Catatan"></td>
                </tr>
                <tr>
                  <td>Metode promosi dipilih</td>
                  <td>
                    <select class="form-control">
                      <option>Lolos</option>
                      <option>Belum</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control" placeholder="Catatan"></td>
                </tr>
              </tbody>
            </table>
          </div>

          <button type="button" class="btn btn-primary">Validasi & Simpan (UI)</button>
          <small class="text-muted d-block mt-2">Nanti: validasi ini akan menjadi syarat sebelum admin melakukan ACC.</small>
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
