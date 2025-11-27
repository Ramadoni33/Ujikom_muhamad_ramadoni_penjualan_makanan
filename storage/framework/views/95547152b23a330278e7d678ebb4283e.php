<?php $__env->startSection('title', 'Detail User'); ?>

<?php $__env->startSection('content'); ?>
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
            <li class="breadcrumb-item"><a href="<?php echo e(route('users.index')); ?>">Kelola User</a></li>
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
                <a href="<?php echo e(route('users.edit', $user->id)); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary btn-sm">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </div>
            <div class="card-body">
              <dl class="row">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9"><?php echo e($user->id); ?></dd>
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9"><?php echo e($user->name); ?></dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9"><?php echo e($user->email); ?></dd>
                <dt class="col-sm-3">Dibuat Pada</dt>
                <dd class="col-sm-9"><?php echo e($user->created_at->format('d M Y H:i')); ?></dd>
                <dt class="col-sm-3">Diupdate Pada</dt>
                <dd class="col-sm-9"><?php echo e($user->updated_at->format('d M Y H:i')); ?></dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/users/show.blade.php ENDPATH**/ ?>