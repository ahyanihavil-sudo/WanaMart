<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SalesAdm - Plan Beats</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .gradient-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 2rem;
      border-radius: 15px;
      margin-bottom: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .plan-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .plan-card:hover {
      transform: translateY(-5px);
    }
    .plan-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 1rem;
      font-weight: 600;
    }
    .stats-card {
      border-radius: 10px;
      padding: 1.5rem;
      text-align: center;
      transition: all 0.3s ease;
    }
    .stats-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .progress-ring {
      width: 120px;
      height: 120px;
      margin: 0 auto;
    }
    .progress-ring circle {
      transition: stroke-dashoffset 0.5s ease;
    }
    .timeline-item {
      border-left: 3px solid #007bff;
      padding-left: 1rem;
      margin-bottom: 1rem;
      position: relative;
    }
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -8px;
      top: 0;
      width: 13px;
      height: 13px;
      border-radius: 50%;
      background: #007bff;
      border: 2px solid white;
    }
    .target-progress {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 1rem;
      margin-bottom: 1rem;
    }
    .btn-gradient {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      color: white;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-gradient:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102,126,234,0.4);
      color: white;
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
      <li class="nav-item"><a href="{{ route('salesadm.produk.index') }}" class="nav-link">Daftar Produk</a></li>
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
          <li class="nav-item"><a href="/salesadm/produk" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Daftar Produk</p></a></li>
          <li class="nav-item"><a href="/salesadm/produk/create" class="nav-link"><i class="nav-icon fas fa-plus"></i><p>Tambah Produk</p></a></li>
          <li class="nav-header">Akun</li>
          <li class="nav-item"><a href="/salesadm/akun" class="nav-link"><i class="nav-icon fas fa-user"></i><p>Akun Sales</p></a></li>
          <li class="nav-header">Plan Beats</li>
          <li class="nav-item"><a href="/salesadm/planbeats" class="nav-link active"><i class="nav-icon fas fa-clipboard-list"></i><p>Rencana Kerja</p></a></li>
          @guest
          <li class="nav-item"><a href="/login" class="nav-link"><i class="nav-icon fas fa-sign-in-alt"></i><p>Login</p></a></li>
          <li class="nav-item"><a href="/register" class="nav-link"><i class="nav-icon fas fa-user-plus"></i><p>Register</p></a></li>
          @else
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="nav-link btn btn-link p-0" style="color:#c2c7d0; text-align:left;">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p style="display:inline; margin-left:.5rem;">Logout</p>
              </button>
            </form>
          </li>
          @endguest
          <li class="nav-item"><a href="/" class="nav-link"><i class="nav-icon fas fa-store"></i><p>Market</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper p-3">
    <div class="gradient-header">
      <h1 class="mb-0"><i class="fas fa-clipboard-list mr-2"></i>Plan Beats</h1>
      <p class="mb-0 opacity-75">Rencana Kerja Sales - Perencanaan, Target, dan Evaluasi</p>
    </div>

    <!-- Statistics Overview -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="stats-card bg-primary text-white">
          <div class="progress-ring">
            <svg width="120" height="120">
              <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="10"/>
              <circle cx="60" cy="60" r="50" fill="none" stroke="white" stroke-width="10" 
                      stroke-dasharray="314" stroke-dashoffset="94" transform="rotate(-90 60 60)"/>
            </svg>
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
              <h3 class="mb-0">70%</h3>
            </div>
          </div>
          <h5 class="mt-3">Target Harian</h5>
          <small>7 dari 10 target tercapai</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card bg-success text-white">
          <h2><i class="fas fa-users"></i></h2>
          <h3 class="mb-0">24</h3>
          <h5>Customer Follow-up</h5>
          <small>Bulan ini</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card bg-warning text-white">
          <h2><i class="fas fa-trophy"></i></h2>
          <h3 class="mb-0">85%</h3>
          <h5>Realisasi Target</h5>
          <small>Minggu ini</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card bg-info text-white">
          <h2><i class="fas fa-chart-line"></i></h2>
          <h3 class="mb-0">+12%</h3>
          <h5>Pertumbuhan</h5>
          <small>Bulan ke bulan</small>
        </div>
      </div>
    </div>

    <!-- Planning Tabs -->
    <div class="card plan-card">
      <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
          <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#daily"><i class="fas fa-calendar-day mr-1"></i>Harian</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#weekly"><i class="fas fa-calendar-week mr-1"></i>Mingguan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#monthly"><i class="fas fa-calendar-alt mr-1"></i>Bulanan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#followup"><i class="fas fa-user-clock mr-1"></i>Follow-up</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#evaluation"><i class="fas fa-chart-pie mr-1"></i>Evaluasi</a>
          </li>
        </ul>
      </div>
      <div class="card-body">
        <div class="tab-content">
          <!-- Daily Planning -->
          <div class="tab-pane fade show active" id="daily">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5><i class="fas fa-calendar-day mr-2"></i>Perencanaan Kerja Harian</h5>
              <div>
                <button class="btn btn-gradient btn-sm" onclick="addDailyPlan()">
                  <i class="fas fa-plus mr-1"></i>Tambah Plan
                </button>
                <button class="btn btn-warning btn-sm ml-2" onclick="editDailyPlan()">
                  <i class="fas fa-edit mr-1"></i>Edit Plan
                </button>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="target-progress">
                  <h6 class="text-primary">Target Aktivitas Hari Ini</h6>
                  <div class="mb-2">
                    <small>Kunjungan Customer: 8/10</small>
                    <div class="progress">
                      <div class="progress-bar bg-primary" style="width: 80%"></div>
                    </div>
                  </div>
                  <div class="mb-2">
                    <small>Follow-up: 5/7</small>
                    <div class="progress">
                      <div class="progress-bar bg-success" style="width: 71%"></div>
                    </div>
                  </div>
                  <div class="mb-2">
                    <small>Presentasi: 3/4</small>
                    <div class="progress">
                      <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="timeline-item">
                  <h6>09:00 - Kunjungan PT. Maju Jaya</h6>
                  <small class="text-muted">Diskusi produk baru</small>
                </div>
                <div class="timeline-item">
                  <h6>11:00 - Follow-up Customer ABC</h6>
                  <small class="text-muted">Konfirmasi order</small>
                </div>
                <div class="timeline-item">
                  <h6>14:00 - Presentasi di Kantor Klien</h6>
                  <small class="text-muted">Demo produk</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Weekly Planning -->
          <div class="tab-pane fade" id="weekly">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5><i class="fas fa-calendar-week mr-2"></i>Perencanaan Kerja Mingguan</h5>
              <div>
                <button class="btn btn-gradient btn-sm">
                  <i class="fas fa-plus mr-1"></i>Tambah Plan
                </button>
                <button class="btn btn-warning btn-sm ml-2" onclick="editWeeklyPlan()">
                  <i class="fas fa-edit mr-1"></i>Edit Plan
                </button>
              </div>
            </div>
            
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="bg-primary text-white">
                  <tr>
                    <th>Hari</th>
                    <th>Target Kunjungan</th>
                    <th>Target Follow-up</th>
                    <th>Target Penjualan</th>
                    <th>Realisasi</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Senin</td>
                    <td>8</td>
                    <td>5</td>
                    <td>Rp 5.000.000</td>
                    <td>Rp 4.500.000</td>
                    <td><span class="badge bg-warning">90%</span></td>
                  </tr>
                  <tr>
                    <td>Selasa</td>
                    <td>10</td>
                    <td>7</td>
                    <td>Rp 7.000.000</td>
                    <td>Rp 8.200.000</td>
                    <td><span class="badge bg-success">117%</span></td>
                  </tr>
                  <tr>
                    <td>Rabu</td>
                    <td>6</td>
                    <td>4</td>
                    <td>Rp 3.000.000</td>
                    <td>-</td>
                    <td><span class="badge bg-secondary">Pending</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Monthly Planning -->
          <div class="tab-pane fade" id="monthly">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5><i class="fas fa-calendar-alt mr-2"></i>Perencanaan Kerja Bulanan</h5>
              <div>
                <button class="btn btn-gradient btn-sm">
                  <i class="fas fa-plus mr-1"></i>Tambah Plan
                </button>
                <button class="btn btn-warning btn-sm ml-2" onclick="editMonthlyPlan()">
                  <i class="fas fa-edit mr-1"></i>Edit Plan
                </button>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-8">
                <canvas id="monthlyChart" height="100"></canvas>
              </div>
              <div class="col-md-4">
                <div class="target-progress">
                  <h6 class="text-primary">Target Bulanan</h6>
                  <div class="mb-3">
                    <h6>Total Penjualan</h6>
                    <h4>Rp 45.000.000 / Rp 60.000.000</h4>
                    <div class="progress">
                      <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <h6>Jumlah Customer</h6>
                    <h4>120 / 150</h4>
                    <div class="progress">
                      <div class="progress-bar bg-success" style="width: 80%"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Follow-up Customer -->
          <div class="tab-pane fade" id="followup">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5><i class="fas fa-user-clock mr-2"></i>Rencana Follow-up Customer</h5>
              <div>
                <button class="btn btn-gradient btn-sm" onclick="addFollowup()">
                  <i class="fas fa-plus mr-1"></i>Tambah Follow-up
                </button>
                <button class="btn btn-sm btn-outline-info ml-2" onclick="testEditModal()">
                  <i class="fas fa-bug mr-1"></i>Test Modal
                </button>
              </div>
            </div>
            
            <div class="table-responsive">
              <table class="table table-hover" id="followupTable">
                <thead class="bg-info text-white">
                  <tr>
                    <th>Nama Customer</th>
                    <th>Kontak</th>
                    <th>Nama Produk</th>
                    <th>Jenis Produk</th>
                    <th>Tanggal Follow-up</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>PT. Maju Jaya</td>
                    <td>Budi Santoso<br><small>0812-3456-7890</small></td>
                    <td>Paket Premium</td>
                    <td><span class="badge bg-secondary">Enterprise</span></td>
                    <td>15 Jan 2026</td>
                    <td><span class="badge bg-warning">Menunggu</span></td>
                    <td>Follow-up untuk konfirmasi order</td>
                    <td>
                      <button class="btn btn-sm btn-info" onclick="editFollowup(this)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-success" onclick="completeFollowup(this)">
                        <i class="fas fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-primary" onclick="callCustomer(this)">
                        <i class="fas fa-phone"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>CV. Sejahtera</td>
                    <td>Ani Wijaya<br><small>0813-9876-5432</small></td>
                    <td>Paket Standar</td>
                    <td><span class="badge bg-primary">Professional</span></td>
                    <td>16 Jan 2026</td>
                    <td><span class="badge bg-success">Selesai</span></td>
                    <td>Order sudah dikonfirmasi</td>
                    <td>
                      <button class="btn btn-sm btn-info" onclick="editFollowup(this)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-secondary" disabled>
                        <i class="fas fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-primary" onclick="callCustomer(this)">
                        <i class="fas fa-phone"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>UD. Makmur</td>
                    <td>Ahmad Fauzi<br><small>0811-2345-6789</small></td>
                    <td>Paket Basic</td>
                    <td><span class="badge bg-info">Starter</span></td>
                    <td>17 Jan 2026</td>
                    <td><span class="badge bg-warning">Menunggu</span></td>
                    <td>Diskusi kebutuhan UMKM</td>
                    <td>
                      <button class="btn btn-sm btn-info" onclick="editFollowup(this)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-success" onclick="completeFollowup(this)">
                        <i class="fas fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-primary" onclick="callCustomer(this)">
                        <i class="fas fa-phone"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>PT. Teknologi Maju</td>
                    <td>Dewi Lestari<br><small>0810-9876-5432</small></td>
                    <td>Add-on Service</td>
                    <td><span class="badge bg-warning">Additional</span></td>
                    <td>18 Jan 2026</td>
                    <td><span class="badge bg-secondary">Pending</span></td>
                    <td>Penawaran tambahan fitur</td>
                    <td>
                      <button class="btn btn-sm btn-info" onclick="editFollowup(this)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-success" onclick="completeFollowup(this)">
                        <i class="fas fa-check"></i>
                      </button>
                      <button class="btn btn-sm btn-primary" onclick="callCustomer(this)">
                        <i class="fas fa-phone"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Evaluation -->
          <div class="tab-pane fade" id="evaluation">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5><i class="fas fa-chart-pie mr-2"></i>Evaluasi Target vs Realisasi</h5>
              <button class="btn btn-gradient btn-sm">
                <i class="fas fa-download mr-1"></i>Export Report
              </button>
            </div>
            
            <!-- Produk Evaluation -->
            <div class="card mb-4">
              <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-box mr-2"></i>Evaluasi Produk</h6>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead class="bg-light">
                      <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Target Penjualan</th>
                        <th>Realisasi</th>
                        <th>Persentase</th>
                        <th>Status</th>
                        <th>Catatan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><strong>Paket Premium</strong></td>
                        <td><span class="badge bg-secondary">Enterprise</span></td>
                        <td>Rp 15.000.000</td>
                        <td>Rp 18.500.000</td>
                        <td>
                          <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: 123%">123%</div>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Melebihi Target</span></td>
                        <td>Permintaan tinggi dari corporate</td>
                      </tr>
                      <tr>
                        <td><strong>Paket Standar</strong></td>
                        <td><span class="badge bg-primary">Professional</span></td>
                        <td>Rp 20.000.000</td>
                        <td>Rp 17.200.000</td>
                        <td>
                          <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-warning" style="width: 86%">86%</div>
                          </div>
                        </td>
                        <td><span class="badge bg-warning">Dibawah Target</span></td>
                        <td>Perlu lebih intensif follow-up</td>
                      </tr>
                      <tr>
                        <td><strong>Paket Basic</strong></td>
                        <td><span class="badge bg-info">Starter</span></td>
                        <td>Rp 10.000.000</td>
                        <td>Rp 11.500.000</td>
                        <td>
                          <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: 115%">115%</div>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Melebihi Target</span></td>
                        <td>Popular di segmen UMKM</td>
                      </tr>
                      <tr>
                        <td><strong>Add-on Service</strong></td>
                        <td><span class="badge bg-warning">Additional</span></td>
                        <td>Rp 5.000.000</td>
                        <td>Rp 2.100.000</td>
                        <td>
                          <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-danger" style="width: 42%">42%</div>
                          </div>
                        </td>
                        <td><span class="badge bg-danger">Jauh Dibawah Target</span></td>
                        <td>Kurang promosi, perlu marketing push</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                
                <!-- Product Summary -->
                <div class="row mt-3">
                  <div class="col-md-3">
                    <div class="text-center">
                      <h4 class="text-success">2</h4>
                      <small>Produk Melebihi Target</small>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="text-center">
                      <h4 class="text-warning">1</h4>
                      <small>Produk Dibawah Target</small>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="text-center">
                      <h4 class="text-danger">1</h4>
                      <small>Produk Jauh Dibawah Target</small>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="text-center">
                      <h4 class="text-primary">91.5%</h4>
                      <small>Achievement Rate</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="target-progress">
                  <h6 class="text-primary">Evaluasi Minggu Ini</h6>
                  <div class="mb-2">
                    <small>Target Penjualan: Rp 15.000.000</small>
                    <h5>Realisasi: Rp 17.250.000</h5>
                    <div class="progress">
                      <div class="progress-bar bg-success" style="width: 115%"></div>
                    </div>
                    <small class="text-success">Melebihi target 15%</small>
                  </div>
                  <div class="mb-2">
                    <small>Target Kunjungan: 24 customer</small>
                    <h5>Realisasi: 22 customer</h5>
                    <div class="progress">
                      <div class="progress-bar bg-warning" style="width: 92%"></div>
                    </div>
                    <small class="text-warning">Kurang 2 customer</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="target-progress">
                  <h6 class="text-primary">Analisis Performa</h6>
                  <div class="mb-3">
                    <h6>Keunggulan:</h6>
                    <ul class="small">
                      <li>✓ Penjualan melebihi target</li>
                      <li>✓ Follow-up customer efektif</li>
                      <li>✓ Konversi tinggi</li>
                      <li>✓ Paket Premium & Basic performa baik</li>
                    </ul>
                  </div>
                  <div class="mb-3">
                    <h6>Area Perbaikan:</h6>
                    <ul class="small">
                      <li>⚠ Jumlah kunjungan perlu ditambah</li>
                      <li>⚠ Time management perlu optimal</li>
                      <li>⚠ Follow-up untuk customer lama</li>
                      <li>⚠ Add-on Service perlu promosi lebih</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-12">
                <h6 class="text-primary mb-3">Trend Performa 30 Hari Terakhir</h6>
                <canvas id="performanceChart" height="80"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Daily Plan -->
<div class="modal fade" id="editDailyPlanModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Rencana Kerja Harian</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="dailyPlanForm">
          <div class="row">
            <div class="col-md-6">
              <h6 class="text-primary mb-3">Target Aktivitas</h6>
              <div class="form-group">
                <label>Target Kunjungan Customer</label>
                <input type="number" class="form-control" id="targetKunjungan" value="10" min="0">
              </div>
              <div class="form-group">
                <label>Target Follow-up</label>
                <input type="number" class="form-control" id="targetFollowup" value="7" min="0">
              </div>
              <div class="form-group">
                <label>Target Presentasi</label>
                <input type="number" class="form-control" id="targetPresentasi" value="4" min="0">
              </div>
            </div>
            <div class="col-md-6">
              <h6 class="text-primary mb-3">Jadwal Kegiatan</h6>
              <div id="scheduleList">
                <div class="form-row mb-2">
                  <div class="col-md-3">
                    <input type="time" class="form-control" value="09:00">
                  </div>
                  <div class="col-md-9">
                    <input type="text" class="form-control" value="Kunjungan PT. Maju Jaya" placeholder="Kegiatan">
                  </div>
                </div>
                <div class="form-row mb-2">
                  <div class="col-md-3">
                    <input type="time" class="form-control" value="11:00">
                  </div>
                  <div class="col-md-9">
                    <input type="text" class="form-control" value="Follow-up Customer ABC" placeholder="Kegiatan">
                  </div>
                </div>
                <div class="form-row mb-2">
                  <div class="col-md-3">
                    <input type="time" class="form-control" value="14:00">
                  </div>
                  <div class="col-md-9">
                    <input type="text" class="form-control" value="Presentasi di Kantor Klien" placeholder="Kegiatan">
                  </div>
                </div>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="addScheduleRow()">
                <i class="fas fa-plus"></i> Tambah Jadwal
              </button>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="saveDailyPlan()">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Weekly Plan -->
<div class="modal fade" id="editWeeklyPlanModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Rencana Kerja Mingguan</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="weeklyPlanForm">
          <div class="table-responsive">
            <table class="table table-bordered" id="weeklyTable">
              <thead class="bg-primary text-white">
                <tr>
                  <th>Hari</th>
                  <th>Target Kunjungan</th>
                  <th>Target Follow-up</th>
                  <th>Target Penjualan (Rp)</th>
                  <th>Realisasi (Rp)</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Senin</td>
                  <td><input type="number" class="form-control" value="8" min="0"></td>
                  <td><input type="number" class="form-control" value="5" min="0"></td>
                  <td><input type="number" class="form-control" value="5000000" min="0"></td>
                  <td><input type="number" class="form-control" value="4500000" min="0"></td>
                  <td><span class="badge bg-warning">90%</span></td>
                </tr>
                <tr>
                  <td>Selasa</td>
                  <td><input type="number" class="form-control" value="10" min="0"></td>
                  <td><input type="number" class="form-control" value="7" min="0"></td>
                  <td><input type="number" class="form-control" value="7000000" min="0"></td>
                  <td><input type="number" class="form-control" value="8200000" min="0"></td>
                  <td><span class="badge bg-success">117%</span></td>
                </tr>
                <tr>
                  <td>Rabu</td>
                  <td><input type="number" class="form-control" value="6" min="0"></td>
                  <td><input type="number" class="form-control" value="4" min="0"></td>
                  <td><input type="number" class="form-control" value="3000000" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><span class="badge bg-secondary">Pending</span></td>
                </tr>
                <tr>
                  <td>Kamis</td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><span class="badge bg-secondary">Pending</span></td>
                </tr>
                <tr>
                  <td>Jumat</td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><input type="number" class="form-control" value="0" min="0"></td>
                  <td><span class="badge bg-secondary">Pending</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="saveWeeklyPlan()">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Monthly Plan -->
<div class="modal fade" id="editMonthlyPlanModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Rencana Kerja Bulanan</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="monthlyPlanForm">
          <div class="row">
            <div class="col-md-6">
              <h6 class="text-primary mb-3">Target Bulanan</h6>
              <div class="form-group">
                <label>Target Total Penjualan (Rp)</label>
                <input type="number" class="form-control" value="60000000" min="0">
              </div>
              <div class="form-group">
                <label>Target Jumlah Customer</label>
                <input type="number" class="form-control" value="150" min="0">
              </div>
              <div class="form-group">
                <label>Target Kunjungan Total</label>
                <input type="number" class="form-control" value="120" min="0">
              </div>
            </div>
            <div class="col-md-6">
              <h6 class="text-primary mb-3">Target Per Minggu</h6>
              <div class="form-group">
                <label>Minggu 1 - Target (Rp)</label>
                <input type="number" class="form-control" value="15000000" min="0">
              </div>
              <div class="form-group">
                <label>Minggu 2 - Target (Rp)</label>
                <input type="number" class="form-control" value="15000000" min="0">
              </div>
              <div class="form-group">
                <label>Minggu 3 - Target (Rp)</label>
                <input type="number" class="form-control" value="15000000" min="0">
              </div>
              <div class="form-group">
                <label>Minggu 4 - Target (Rp)</label>
                <input type="number" class="form-control" value="15000000" min="0">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="saveMonthlyPlan()">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Follow-up -->
<div class="modal fade" id="editFollowupModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Follow-up Customer</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="followupForm">
          <div class="form-group">
            <label>Nama Customer</label>
            <input type="text" class="form-control" id="customerName" placeholder="Nama customer">
          </div>
          <div class="form-group">
            <label>Kontak Person</label>
            <input type="text" class="form-control" id="contactPerson" placeholder="Nama kontak">
          </div>
          <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" class="form-control" id="phoneNumber" placeholder="08xx-xxxx-xxxx">
          </div>
          <div class="form-group">
            <label>Nama Produk</label>
            <div class="row">
              <div class="col-md-8">
                <select class="form-control" id="product" onchange="updateProductType()">
                  <option value="">Pilih Produk</option>
                  @foreach($produks as $produk)
                    <option value="{{ $produk->nama }}" data-category="{{ $produk->kategori->nama ?? 'Tidak Berkategori' }}">
                      {{ $produk->nama }}
                    </option>
                  @endforeach
                  <option value="custom">--- Custom Produk ---</option>
                </select>
              </div>
              <div class="col-md-4">
                <input type="text" class="form-control" id="customProduct" placeholder="Nama custom" style="display: none;">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Jenis Produk</label>
            <select class="form-control" id="productType">
              <option value="">Pilih Jenis Produk</option>
              @foreach($kategoris as $kategori)
                <option value="{{ $kategori->nama }}">{{ $kategori->nama }}</option>
              @endforeach
              <option value="Custom">Custom</option>
            </select>
          </div>
          <div class="form-group">
            <label>Tanggal Follow-up</label>
            <input type="date" class="form-control" id="followupDate">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select class="form-control" id="status">
              <option value="Menunggu">Menunggu</option>
              <option value="Selesai">Selesai</option>
              <option value="Dibatalkan">Dibatalkan</option>
            </select>
          </div>
          <div class="form-group">
            <label>Catatan</label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Catatan follow-up..."></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-info" onclick="saveFollowup()">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Test jQuery and basic functionality
  console.log('Script loaded');
  console.log('jQuery available:', typeof $ !== 'undefined');
  console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
  
  $(document).ready(function() {
    console.log('Document ready');
    console.log('Followup table found:', $('#followupTable').length);
    console.log('Edit modal found:', $('#editFollowupModal').length);
  });

  // Monthly Chart
  const monthlyCtx = document.getElementById('monthlyChart');
  if (monthlyCtx) {
    new Chart(monthlyCtx, {
      type: 'bar',
      data: {
        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
        datasets: [{
          label: 'Target',
          data: [15000000, 15000000, 15000000, 15000000],
          backgroundColor: 'rgba(102, 126, 234, 0.5)',
          borderColor: 'rgba(102, 126, 234, 1)',
          borderWidth: 1
        }, {
          label: 'Realisasi',
          data: [12000000, 18000000, 14500000, 17250000],
          backgroundColor: 'rgba(118, 75, 162, 0.5)',
          borderColor: 'rgba(118, 75, 162, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  }

  // Performance Chart
  const performanceCtx = document.getElementById('performanceChart');
  if (performanceCtx) {
    new Chart(performanceCtx, {
      type: 'line',
      data: {
        labels: Array.from({length: 30}, (_, i) => i + 1),
        datasets: [{
          label: 'Target Harian',
          data: Array.from({length: 30}, () => 500000),
          borderColor: 'rgba(102, 126, 234, 1)',
          backgroundColor: 'rgba(102, 126, 234, 0.1)',
          tension: 0.4
        }, {
          label: 'Realisasi',
          data: [450000, 520000, 480000, 550000, 490000, 510000, 530000, 470000, 560000, 540000, 580000, 490000, 520000, 550000, 570000, 530000, 590000, 560000, 540000, 580000, 600000, 570000, 550000, 590000, 610000, 580000, 600000, 620000, 590000, 610000],
          borderColor: 'rgba(118, 75, 162, 1)',
          backgroundColor: 'rgba(118, 75, 162, 0.1)',
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp ' + (value/1000) + 'K';
              }
            }
          }
        }
      }
    });
  }

  // Modal Functions
  function addDailyPlan() {
    alert('Form tambah plan harian akan muncul di sini');
  }

  function editDailyPlan() {
    $('#editDailyPlanModal').modal('show');
  }

  function saveDailyPlan() {
    // Get form values
    const targetKunjungan = $('#targetKunjungan').val();
    const targetFollowup = $('#targetFollowup').val();
    const targetPresentasi = $('#targetPresentasi').val();
    
    // Update UI with new values
    updateDailyTarget('Kunjungan Customer', targetKunjungan, 8);
    updateDailyTarget('Follow-up', targetFollowup, 5);
    updateDailyTarget('Presentasi', targetPresentasi, 3);
    
    $('#editDailyPlanModal').modal('hide');
    showNotification('Plan harian berhasil diperbarui!', 'success');
  }

  function updateDailyTarget(label, target, current) {
    const percentage = Math.round((current / target) * 100);
    const progressBar = $(`small:contains("${label}")`).closest('.mb-2').find('.progress-bar');
    const smallText = $(`small:contains("${label}")`);
    
    smallText.text(`${label}: ${current}/${target}`);
    progressBar.css('width', percentage + '%');
    
    // Update progress bar color based on percentage
    progressBar.removeClass('bg-primary bg-success bg-warning bg-danger');
    if (percentage >= 100) {
      progressBar.addClass('bg-success');
    } else if (percentage >= 75) {
      progressBar.addClass('bg-warning');
    } else if (percentage >= 50) {
      progressBar.addClass('bg-primary');
    } else {
      progressBar.addClass('bg-danger');
    }
  }

  function editWeeklyPlan() {
    $('#editWeeklyPlanModal').modal('show');
  }

  function saveWeeklyPlan() {
    $('#editWeeklyPlanModal').modal('hide');
    showNotification('Plan mingguan berhasil diperbarui!', 'success');
  }

  function editMonthlyPlan() {
    $('#editMonthlyPlanModal').modal('show');
  }

  function saveMonthlyPlan() {
    $('#editMonthlyPlanModal').modal('hide');
    showNotification('Plan bulanan berhasil diperbarui!', 'success');
  }

  function addFollowup() {
    // Clear form
    $('#followupForm')[0].reset();
    $('#customProduct').hide();
    $('#customProduct').val('');
    $('#editFollowupModal').modal('show');
  }

  function testEditModal() {
    console.log('Testing modal...');
    try {
      $('#editFollowupModal').modal('show');
      console.log('Modal should be visible now');
    } catch (error) {
      console.error('Error showing modal:', error);
      alert('Error: ' + error.message);
    }
  }

  function editFollowup(button) {
    console.log('editFollowup called', button);
    
    try {
      const row = $(button).closest('tr');
      console.log('Row found:', row.length > 0 ? 'Yes' : 'No');
      
      if (row.length === 0) {
        throw new Error('Row not found');
      }
      
      const customerName = row.find('td:eq(0)').text();
      const contactInfo = row.find('td:eq(1)').html();
      const productName = row.find('td:eq(2)').text();
      const productTypeElement = row.find('td:eq(3) span');
      const productType = productTypeElement.length > 0 ? productTypeElement.text() : '';
      const date = row.find('td:eq(4)').text();
      const statusElement = row.find('td:eq(5) span');
      const status = statusElement.length > 0 ? statusElement.text() : '';
      const notes = row.find('td:eq(6)').text();
      
      console.log('Data extracted:', { customerName, productName, productType });
      
      // Parse contact info
      let contactPerson = '';
      let phoneNumber = '';
      if (contactInfo) {
        const contactLines = contactInfo.split('<br>');
        contactPerson = $(contactLines[0]).text();
        phoneNumber = contactLines[1] ? $(contactLines[1]).text() : '';
      }
      
      // Check if product is custom (not in dropdown)
      const productSelect = $('#product');
      const customProductInput = $('#customProduct');
      const productTypeSelect = $('#productType');
      
      console.log('Form elements found:', { 
        productSelect: productSelect.length, 
        customProductInput: customProductInput.length,
        productTypeSelect: productTypeSelect.length
      });
      
      if (productSelect.length === 0) {
        throw new Error('Product select not found');
      }
      
      // Check if product exists in dropdown
      let productExists = false;
      if (productSelect[0] && productSelect[0].options) {
        for (let i = 0; i < productSelect[0].options.length; i++) {
          if (productSelect[0].options[i].value === productName) {
            productExists = true;
            break;
          }
        }
      }
      
      console.log('Product exists:', productExists);
      
      if (productExists) {
        // Select existing product
        productSelect.val(productName);
        customProductInput.hide();
        customProductInput.val('');
      } else {
        // Set as custom
        productSelect.val('custom');
        customProductInput.show();
        customProductInput.val(productName);
      }
      
      // Set product type
      if (productTypeSelect.length > 0) {
        productTypeSelect.val(productType);
      }
      
      // Fill other form fields
      $('#customerName').val(customerName);
      $('#contactPerson').val(contactPerson);
      $('#phoneNumber').val(phoneNumber);
      $('#followupDate').val(convertDate(date));
      $('#status').val(status);
      $('#notes').val(notes);
      
      console.log('Form filled, showing modal');
      $('#editFollowupModal').modal('show');
      
    } catch (error) {
      console.error('Error in editFollowup:', error);
      alert('Terjadi kesalahan: ' + error.message);
    }
  }

  function saveFollowup() {
    const customerName = $('#customerName').val();
    const contactPerson = $('#contactPerson').val();
    const phoneNumber = $('#phoneNumber').val();
    const productName = getSelectedProductName();
    const productType = $('#productType').val();
    const followupDate = $('#followupDate').val();
    const status = $('#status').val();
    const notes = $('#notes').val();
    
    // Validation
    if (!productName) {
      showNotification('Silakan pilih atau masukkan nama produk!', 'warning');
      return;
    }
    
    if (!productType) {
      showNotification('Silakan pilih jenis produk!', 'warning');
      return;
    }
    
    // Update table (in real app, this would be an API call)
    updateFollowupTable(customerName, contactPerson, phoneNumber, productName, productType, followupDate, status, notes);
    
    $('#editFollowupModal').modal('hide');
    showNotification('Follow-up berhasil diperbarui!', 'success');
  }

  function updateFollowupTable(customerName, contactPerson, phoneNumber, productName, productType, followupDate, status, notes) {
    // Find the row and update it
    const rows = $('#followupTable tbody tr');
    let updated = false;
    
    rows.each(function() {
      if ($(this).find('td:eq(0)').text() === customerName) {
        $(this).find('td:eq(1)').html(contactPerson + '<br><small>' + phoneNumber + '</small>');
        $(this).find('td:eq(2)').text(productName);
        $(this).find('td:eq(3) span').text(productType);
        
        // Update product type badge color
        const typeBadge = $(this).find('td:eq(3) span');
        typeBadge.removeClass('bg-secondary bg-primary bg-info bg-warning bg-danger');
        if (productType === 'Enterprise') {
          typeBadge.addClass('bg-secondary');
        } else if (productType === 'Professional') {
          typeBadge.addClass('bg-primary');
        } else if (productType === 'Starter') {
          typeBadge.addClass('bg-info');
        } else if (productType === 'Additional') {
          typeBadge.addClass('bg-warning');
        } else {
          typeBadge.addClass('bg-danger');
        }
        
        $(this).find('td:eq(4)').text(formatDate(followupDate));
        
        // Update status badge
        const statusBadge = $(this).find('td:eq(5) span');
        statusBadge.removeClass('bg-warning bg-success bg-danger bg-secondary');
        
        if (status === 'Selesai') {
          statusBadge.addClass('bg-success');
        } else if (status === 'Menunggu') {
          statusBadge.addClass('bg-warning');
        } else if (status === 'Dibatalkan') {
          statusBadge.addClass('bg-danger');
        } else {
          statusBadge.addClass('bg-secondary');
        }
        statusBadge.text(status);
        
        $(this).find('td:eq(6)').text(notes);
        updated = true;
        return false;
      }
    });
    
    // If not found, add new row
    if (!updated) {
      const newRow = `
        <tr>
          <td>${customerName}</td>
          <td>${contactPerson}<br><small>${phoneNumber}</small></td>
          <td>${productName}</td>
          <td><span class="badge bg-${getProductTypeColor(productType)}">${productType}</span></td>
          <td>${formatDate(followupDate)}</td>
          <td><span class="badge bg-${getStatusColor(status)}">${status}</span></td>
          <td>${notes}</td>
          <td>
            <button class="btn btn-sm btn-info" onclick="editFollowup(this)">
              <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-success" onclick="completeFollowup(this)">
              <i class="fas fa-check"></i>
            </button>
            <button class="btn btn-sm btn-primary" onclick="callCustomer(this)">
              <i class="fas fa-phone"></i>
            </button>
          </td>
        </tr>
      `;
      $('#followupTable tbody').append(newRow);
    }
  }

  function completeFollowup(button) {
    const row = $(button).closest('tr');
    const statusBadge = row.find('td:eq(4) span');
    statusBadge.removeClass('bg-warning bg-danger bg-secondary').addClass('bg-success').text('Selesai');
    button.prop('disabled', true).removeClass('btn-success').addClass('btn-secondary');
    showNotification('Follow-up ditandai sebagai selesai!', 'success');
  }

  function callCustomer(button) {
    const row = $(button).closest('tr');
    const phoneNumber = row.find('td:eq(1) small').text();
    if (phoneNumber) {
      window.open(`tel:${phoneNumber}`, '_self');
    } else {
      showNotification('Nomor telepon tidak tersedia!', 'warning');
    }
  }

  function addScheduleRow() {
    const newRow = `
      <div class="form-row mb-2">
        <div class="col-md-3">
          <input type="time" class="form-control" value="00:00">
        </div>
        <div class="col-md-9">
          <input type="text" class="form-control" placeholder="Kegiatan">
          <button type="button" class="btn btn-sm btn-danger mt-1" onclick="removeScheduleRow(this)">
            <i class="fas fa-trash"></i> Hapus
          </button>
        </div>
      </div>
    `;
    $('#scheduleList').append(newRow);
  }

  function removeScheduleRow(button) {
    $(button).closest('.form-row').remove();
  }

  function convertDate(dateStr) {
    // Convert "15 Jan 2026" to "2026-01-15"
    const months = {
      'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04', 'May': '05', 'Jun': '06',
      'Jul': '07', 'Aug': '08', 'Sep': '09', 'Oct': '10', 'Nov': '11', 'Dec': '12'
    };
    const parts = dateStr.split(' ');
    return `${parts[2]}-${months[parts[1]]}-${parts[0].padStart(2, '0')}`;
  }

  function formatDate(dateStr) {
    // Convert "2026-01-15" to "15 Jan 2026"
    const date = new Date(dateStr);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
  }

  function getStatusColor(status) {
    switch(status) {
      case 'Selesai': return 'success';
      case 'Menunggu': return 'warning';
      case 'Dibatalkan': return 'danger';
      default: return 'secondary';
    }
  }

  function getProductTypeColor(productType) {
    switch(productType) {
      case 'Enterprise': return 'secondary';
      case 'Professional': return 'primary';
      case 'Starter': return 'info';
      case 'Additional': return 'warning';
      case 'Custom': return 'danger';
      default: return 'secondary';
    }
  }

  function updateProductType() {
    const productSelect = document.getElementById('product');
    const customProductInput = document.getElementById('customProduct');
    const productTypeSelect = document.getElementById('productType');
    
    if (productSelect.value === 'custom') {
      // Show custom input
      customProductInput.style.display = 'block';
      productTypeSelect.value = 'Custom';
      productTypeSelect.disabled = false;
    } else if (productSelect.value === '') {
      // Reset
      customProductInput.style.display = 'none';
      customProductInput.value = '';
      productTypeSelect.value = '';
      productTypeSelect.disabled = false;
    } else {
      // Hide custom input and auto-select category
      customProductInput.style.display = 'none';
      customProductInput.value = '';
      
      // Get the selected option
      const selectedOption = productSelect.options[productSelect.selectedIndex];
      const category = selectedOption.getAttribute('data-category');
      
      // Auto-select the category
      if (category) {
        productTypeSelect.value = category;
      }
    }
  }

  function getSelectedProductName() {
    const productSelect = document.getElementById('product');
    const customProductInput = document.getElementById('customProduct');
    
    if (productSelect.value === 'custom') {
      return customProductInput.value || 'Custom Produk';
    } else {
      return productSelect.value;
    }
  }

  function showNotification(message, type) {
    // Create notification element
    const notification = `
      <div class="alert alert-${type} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} mr-2"></i>
        ${message}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
    `;
    $('body').append(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
      $('.alert').alert('close');
    }, 3000);
  }
</script>
</body>
</html>
