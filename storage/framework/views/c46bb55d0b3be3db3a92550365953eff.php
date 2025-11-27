<?php $__env->startSection('title', 'Kelola Data Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kelola Data Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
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
                <a href="<?php echo e(route('penjualan.create')); ?>" class="btn btn-primary btn-sm">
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
                  <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td><?php echo e($sale->id); ?></td>
                      <td><?php echo e($sale->customer->name); ?></td>
                      <td>Rp <?php echo e(number_format($sale->total_amount, 0, ',', '.')); ?></td>
                      <td><?php echo e(\Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y')); ?></td>
                      <td>
                        <a href="<?php echo e(route('penjualan.show', $sale)); ?>" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="<?php echo e(route('penjualan.edit', $sale)); ?>" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="<?php echo e(route('penjualan.destroy', $sale)); ?>" method="POST" class="d-inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus penjualan ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                      <td colspan="5" class="text-center">Belum ada data penjualan</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/sales/index.blade.php ENDPATH**/ ?>