@extends('layouts.master')

@section('title', 'Detail Penjualan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Penjualan Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
            <li class="breadcrumb-item active">Detail</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Informasi Penjualan</h3>
              <div class="card-tools">
                <a href="{{ route('penjualan.edit', $sale) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('penjualan.receipt', $sale) }}" class="btn btn-primary btn-sm" target="_blank">
                  <i class="fas fa-print"></i> Cetak Struk
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>ID Penjualan</strong></td>
                      <td>: {{ $sale->id }}</td>
                    </tr>
                    <tr>
                      <td><strong>Pelanggan</strong></td>
                      <td>: {{ $sale->customer->name }}</td>
                    </tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>Total</strong></td>
                      <td>: Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Item Penjualan</h3>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($sale->saleItems as $index => $item)
                    <tr>
                      <td>{{ $index + 1 }}</td>
                      <td>{{ $item->product->name }}</td>
                      <td>{{ $item->quantity }}</td>
                      <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                      <td>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                  <tr class="table-primary">
                    <td colspan="4" class="text-right"><strong>Total</strong></td>
                    <td><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></td>
                  </tr>
                  <tr class="table-secondary">
                    <td colspan="4" class="text-right"><strong>Diskon</strong></td>
                    <td><strong>Rp {{ number_format($sale->discount_amount, 0, ',', '.') }}</strong></td>
                  </tr>
                  <tr class="table-success">
                    <td colspan="4" class="text-right"><strong>Final Amount</strong></td>
                    <td><strong>Rp {{ number_format($sale->final_amount, 0, ',', '.') }}</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Penjualan
          </a>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
