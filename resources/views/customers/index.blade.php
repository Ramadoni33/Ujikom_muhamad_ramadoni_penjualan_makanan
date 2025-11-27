@extends('layouts.master')

@section('title', 'Kelola Data Pelanggan')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kelola Data Pelanggan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pelanggan</li>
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
              <h3 class="card-title">Daftar Pelanggan</h3>
              <div class="card-tools">
                <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Pelanggan
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($customers as $customer)
                    <tr>
                      <td>{{ $customer->id }}</td>
                      <td>{{ $customer->name }}</td>
                      <td>{{ $customer->email }}</td>
                      <td>{{ $customer->phone }}</td>
                      <td>{{ Str::limit($customer->address, 50) }}</td>
                      <td>
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center">Belum ada data pelanggan</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            @if($customers->hasPages())
              <div class="card-footer">
                {{ $customers->links() }}
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
