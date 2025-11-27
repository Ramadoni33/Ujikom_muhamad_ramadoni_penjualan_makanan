@extends('layouts.master')

@section('title', 'Edit Data Penjualan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Edit Data Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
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
              <h3 class="card-title">Form Edit Penjualan</h3>
            </div>
            <form action="{{ route('penjualan.update', $sale->id) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="customer_id">Pelanggan</label>
                      <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $sale->customer_id == $customer->id ? 'selected' : '' }}>
                          {{ $customer->name }}
                        </option>
                        @endforeach
                      </select>
                      @error('customer_id')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="sale_date">Tanggal Penjualan</label>
                      <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror" id="sale_date" value="{{ $sale->sale_date }}" required>
                      @error('sale_date')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <label>Item Penjualan</label>
                      <div id="items">
                        @foreach($sale->saleItems as $item)
                        <div class="item border p-3 rounded mb-3 bg-light">
                          <div class="row">
                            <div class="col-md-4 mb-2">
                              <label class="form-label">Produk</label>
                              <select name="products[]" class="form-control product-select @error('products.*') is-invalid @enderror" required>
                                <option value="">Pilih Produk</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->price }}"
                                        {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                  {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                                </option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-md-3 mb-2">
                              <label class="form-label">Jumlah</label>
                              <input type="number" name="quantities[]" class="form-control quantity @error('quantities.*') is-invalid @enderror"
                                     value="{{ $item->quantity }}" min="1" required>
                            </div>

                            <div class="col-md-3 mb-2">
                              <label class="form-label">Harga</label>
                              <input type="number" name="prices[]" class="form-control price @error('prices.*') is-invalid @enderror"
                                     value="{{ $item->price }}" step="0.01" readonly required>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                              <button type="button" class="btn btn-danger w-100 remove-item">
                                <i class="fas fa-trash"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                        @endforeach
                      </div>
                      <button type="button" id="add-item" class="btn btn-secondary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Item
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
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
// =========== Tambah item ===========
document.getElementById('add-item').addEventListener('click', function() {
    const items = document.getElementById('items');
    const first = document.querySelector('.item');
    const clone = first.cloneNode(true);

    clone.querySelector('.product-select').value = '';
    clone.querySelector('.quantity').value = '';
    clone.querySelector('.price').value = '';

    items.appendChild(clone);
});

// =========== Update harga otomatis ===========
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        const price = e.target.options[e.target.selectedIndex].dataset.price;
        e.target.closest('.item').querySelector('.price').value = price;
    }
});

// =========== Hapus item ===========
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        if (document.querySelectorAll('.item').length > 1) {
            e.target.closest('.item').remove();
        }
    }
});
</script>
@endsection
