@extends('layouts.master')

@section('title', 'Daftar Item Penjualan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Daftar Item Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
            <li class="breadcrumb-item active">Item Penjualan</li>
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
              <h3 class="card-title">Data Item Penjualan</h3>
              <div class="card-tools">
                <a href="{{ route('sale-items.create') }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Item
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>ID Penjualan</th>
                    <th>Pelanggan</th>
                    <th>Produk Makanan</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($saleItems as $index => $item)
                    <tr>
                      <td>{{ $index + 1 }}</td>
                      <td>{{ $item->sale->id }}</td>
                      <td>{{ $item->sale->customer->name }}</td>
                      <td>{{ $item->product->name }}</td>
                      <td>{{ $item->quantity }}</td>
                      <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                      <td>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                      <td>
                        <a href="{{ route('sale-items.show', $item) }}" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('sale-items.edit', $item) }}" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('sale-items.destroy', $item) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </td>

                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center">Tidak ada data item penjualan</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection


