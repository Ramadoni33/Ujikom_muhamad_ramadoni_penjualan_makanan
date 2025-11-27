@extends('layouts.master')

@section('title', 'Edit Item Penjualan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Edit Item Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sale-items.index') }}">Item Penjualan</a></li>
            <li class="breadcrumb-item active">Edit</li>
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
              <h3 class="card-title">Form Edit Item Penjualan</h3>
            </div>
            <form action="{{ route('sale-items.update', $saleItem) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="sale_id">Penjualan</label>
                      <select name="sale_id" class="form-control @error('sale_id') is-invalid @enderror" id="sale_id" required>
                        <option value="">Pilih Penjualan</option>
                        @foreach($sales as $sale)
                        <option value="{{ $sale->id }}" {{ old('sale_id', $saleItem->sale_id) == $sale->id ? 'selected' : '' }}>
                          #{{ $sale->id }} - {{ $sale->customer->name }} ({{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }})
                        </option>
                        @endforeach
                      </select>
                      @error('sale_id')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="product_id">Produk Makanan</label>
                      <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" id="product_id" required>
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ old('product_id', $saleItem->product_id) == $product->id ? 'selected' : '' }}>
                          {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                        @endforeach
                      </select>
                      @error('product_id')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="quantity">Jumlah</label>
                      <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" id="quantity"
                             value="{{ old('quantity', $saleItem->quantity) }}" min="1" required>
                      @error('quantity')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="price">Harga</label>
                      <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price"
                             value="{{ old('price', $saleItem->price) }}" step="0.01" min="0" required readonly>
                      @error('price')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>

              <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('sale-items.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
document.getElementById('product_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    document.getElementById('price').value = price || '';
});

// Set initial price on page load
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    if (price) {
        document.getElementById('price').value = price;
    }
});
</script>
@endsection
