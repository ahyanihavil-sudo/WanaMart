@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-lg-4 col-12">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>{{ number_format($persediaan) }}</h3>
          <p>Persediaan</p>
        </div>
        <div class="icon"><i class="fas fa-warehouse"></i></div>
        <a href="{{ route('admin.produk.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
      <div class="row">
        <div class="col-6">
          <div class="small-box bg-light">
            <div class="inner">
              <h4 class="mb-0">{{ number_format($gudang) }}</h4>
              <small>Gudang</small>
            </div>
          </div>
        </div>
        <div class="col-6">
          <div class="small-box bg-light">
            <div class="inner">
              <h4 class="mb-0">{{ number_format($pengiriman) }}</h4>
              <small>Pengiriman</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-12">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>{{ number_format($totalTransaksi, 0) }}</h3>
          <p>Total Transaksi</p>
        </div>
        <div class="icon"><i class="fas fa-cash-register"></i></div>
        <a href="#" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
      <div class="row">
        <div class="col-6">
          <div class="small-box bg-light">
            <div class="inner">
              <h4 class="mb-0">{{ number_format($terbayar) }}</h4>
              <small>Terbayar</small>
            </div>
          </div>
        </div>
        <div class="col-6">
          <div class="small-box bg-light">
            <div class="inner">
              <h4 class="mb-0">{{ number_format($belumTerbayar) }}</h4>
              <small>Belum Terbayar</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-12">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>{{ number_format($orderCount) }}</h3>
          <p>Order</p>
        </div>
        <div class="icon"><i class="fas fa-shopping-cart"></i></div>
        <a href="#" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
      <div class="row">
        <div class="col-4">
          <div class="small-box bg-light">
            <div class="inner">
              <h5 class="mb-0">{{ number_format($orderDikirim) }}</h5>
              <small>Dikirim</small>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="small-box bg-light">
            <div class="inner">
              <h5 class="mb-0">{{ number_format($orderBelumTerbayar) }}</h5>
              <small>Belum Terbayar</small>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="small-box bg-light">
            <div class="inner">
              <h5 class="mb-0">{{ number_format($orderSudahTerbayar) }}</h5>
              <small>Sudah Terbayar</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
