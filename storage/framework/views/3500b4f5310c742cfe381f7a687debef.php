<?php $__env->startSection('title', 'Daftar Item Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Daftar Item Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('penjualan.index')); ?>">Penjualan</a></li>
            <li class="breadcrumb-item active">Item Penjualan</li>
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
              <h3 class="card-title">Data Item Penjualan</h3>
              <div class="card-tools">
                <a href="<?php echo e(route('sale-items.create')); ?>" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Item
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>ID Penjualan</th>
                    <th>Pelanggan</th>
                    <th>Produk Makanan</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__empty_1 = true; $__currentLoopData = $saleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td><?php echo e($index + 1); ?></td>
                      <td><?php echo e($item->sale->id); ?></td>
                      <td><?php echo e($item->sale->customer->name); ?></td>
                      <td><?php echo e($item->product->name); ?></td>
                      <td><?php echo e($item->quantity); ?></td>
                      <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                      <td>Rp <?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></td>
                      <td>
                        <a href="<?php echo e(route('sale-items.show', $item)); ?>" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo e(route('sale-items.edit', $item)); ?>" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i>
                        </a>
                        <form action="<?php echo e(route('sale-items.destroy', $item)); ?>" method="POST" class="d-inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </td>

                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                      <td colspan="7" class="text-center">Tidak ada data item penjualan</td>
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



<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/detailpenjulan/index.blade.php ENDPATH**/ ?>