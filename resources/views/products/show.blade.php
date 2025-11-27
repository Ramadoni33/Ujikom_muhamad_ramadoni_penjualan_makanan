@extends('layouts.master')

@section('title', 'Detail Produk Makanan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Produk Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk Makanan</a></li>
            <li class="breadcrumb-item active">Detail</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Detail Produk: {{ $product->name }}</h3>
              <div class="card-tools">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <dl class="row">
                    <dt class="col-sm-4">ID:</dt>
                    <dd class="col-sm-8">{{ $product->id }}</dd>
                    <dt class="col-sm-4">Nama:</dt>
                    <dd class="col-sm-8">{{ $product->name }}</dd>
                    <dt class="col-sm-4">Deskripsi:</dt>
                    <dd class="col-sm-8">{{ $product->description ?: 'Tidak ada deskripsi' }}</dd>
                    <dt class="col-sm-4">Harga:</dt>
                    <dd class="col-sm-8">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                    <dt class="col-sm-4">Stok:</dt>
                    <dd class="col-sm-8">{{ $product->stock }}</dd>
                    <dt class="col-sm-4">Kategori:</dt>
                    <dd class="col-sm-8">{{ $product->category ?: 'Tidak ada kategori' }}</dd>
                    <dt class="col-sm-4">Dibuat:</dt>
                    <dd class="col-sm-8">{{ $product->created_at->format('d M Y H:i') }}</dd>
                    <dt class="col-sm-4">Diupdate:</dt>
                    <dd class="col-sm-8">{{ $product->updated_at->format('d M Y H:i') }}</dd>
                  </dl>
                </div>
                <div class="col-md-6">
                  @if($product->image)
                    <div class="form-group">
                      <label>Gambar Produk:</label><br>
                      <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" class="img-fluid" style="max-width: 300px;">
                    </div>
                  @else
                    <p>Tidak ada gambar.</p>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
