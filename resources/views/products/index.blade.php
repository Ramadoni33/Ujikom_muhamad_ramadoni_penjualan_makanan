@extends('layouts.master')

@section('title', 'Kelola Data Produk Makanan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kelola Data Produk Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Produk Makanan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
          {{ session('success') }}
        </div>
      @endif

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Daftar Produk Makanan</h3>
              <div class="card-tools">
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Produk
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Makanan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($products as $product)
                    <tr>
                      <td>{{ $product->id }}</td>
                      <td>
                        @if($product->image)
                          <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" width="100" height="100" style="object-fit: cover; border-radius: 5px;">
                        @else
                          <span class="text-muted">Tidak ada gambar</span>
                        @endif
                      </td>
                      <td>{{ $product->name }}</td>
                      <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                      <td>{{ $product->stock }}</td>
                      <td>{{ $product->category }}</td>
                      <td>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center">Belum ada data produk</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            @if($products->hasPages())
              <div class="card-footer">
                {{ $products->links() }}
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
