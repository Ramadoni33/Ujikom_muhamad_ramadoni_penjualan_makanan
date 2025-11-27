<?php $__env->startSection('title', 'Detail Pelanggan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Pelanggan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('customers.index')); ?>">Pelanggan</a></li>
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
              <h3 class="card-title">Informasi Pelanggan</h3>
              <div class="card-tools">
                <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-secondary btn-sm">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <dl class="row">
                    <dt class="col-sm-4">ID:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->id); ?></dd>

                    <dt class="col-sm-4">Nama:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->name); ?></dd>

                    <dt class="col-sm-4">Email:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->email); ?></dd>

                    <dt class="col-sm-4">Telepon:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->phone); ?></dd>

                    <dt class="col-sm-4">Alamat:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->address); ?></dd>

                    <dt class="col-sm-4">Dibuat:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->created_at->format('d/m/Y H:i')); ?></dd>

                    <dt class="col-sm-4">Diubah:</dt>
                    <dd class="col-sm-8"><?php echo e($customer->updated_at->format('d/m/Y H:i')); ?></dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/customers/show.blade.php ENDPATH**/ ?>