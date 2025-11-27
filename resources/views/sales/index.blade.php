@extends('layouts.master')

@section('title', 'Kelola Data Penjualan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kelola Data Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Penjualan</li>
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
              <h3 class="card-title">Daftar Penjualan</h3>
              <div class="card-tools">
                <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Penjualan
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($sales as $sale)
                    <tr>
                      <td>{{ $sale->id }}</td>
                      <td>{{ $sale->customer->name }}</td>
                      <td>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                      <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                      <td>
                        <a href="{{ route('penjualan.show', $sale) }}" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('penjualan.edit', $sale) }}" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus penjualan ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5" class="text-center">Belum ada data penjualan</td>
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
