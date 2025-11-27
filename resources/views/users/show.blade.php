@extends('layouts.master')

@section('title', 'Detail User')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail User</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Kelola User</a></li>
            <li class="breadcrumb-item active">Detail User</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8">
          <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">Informasi User</h3>
              <div class="card-tools">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </div>
            <div class="card-body">
              <dl class="row">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $user->id }}</dd>
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $user->name }}</dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>
                <dt class="col-sm-3">Dibuat Pada</dt>
                <dd class="col-sm-9">{{ $user->created_at->format('d M Y H:i') }}</dd>
                <dt class="col-sm-3">Diupdate Pada</dt>
                <dd class="col-sm-9">{{ $user->updated_at->format('d M Y H:i') }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
