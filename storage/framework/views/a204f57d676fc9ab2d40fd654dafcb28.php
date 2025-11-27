<?php $__env->startSection('title', 'Detail Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Penjualan Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('penjualan.index')); ?>">Penjualan</a></li>
            <li class="breadcrumb-item active">Detail</li>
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
              <h3 class="card-title">Informasi Penjualan</h3>
              <div class="card-tools">
                <a href="<?php echo e(route('penjualan.edit', $sale)); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?php echo e(route('penjualan.receipt', $sale)); ?>" class="btn btn-primary btn-sm" target="_blank">
                  <i class="fas fa-print"></i> Cetak Struk
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>ID Penjualan</strong></td>
                      <td>: <?php echo e($sale->id); ?></td>
                    </tr>
                    <tr>
                      <td><strong>Pelanggan</strong></td>
                      <td>: <?php echo e($sale->customer->name); ?></td>
                    </tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>Total</strong></td>
                      <td>: Rp <?php echo e(number_format($sale->total_amount, 0, ',', '.')); ?></td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Item Penjualan</h3>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $sale->saleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($index + 1); ?></td>
                      <td><?php echo e($item->product->name); ?></td>
                      <td><?php echo e($item->quantity); ?></td>
                      <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                      <td>Rp <?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <tr class="table-primary">
                    <td colspan="4" class="text-right"><strong>Total</strong></td>
                    <td><strong>Rp <?php echo e(number_format($sale->total_amount, 0, ',', '.')); ?></strong></td>
                  </tr>
                  <tr class="table-secondary">
                    <td colspan="4" class="text-right"><strong>Diskon</strong></td>
                    <td><strong>Rp <?php echo e(number_format($sale->discount_amount, 0, ',', '.')); ?></strong></td>
                  </tr>
                  <tr class="table-success">
                    <td colspan="4" class="text-right"><strong>Final Amount</strong></td>
                    <td><strong>Rp <?php echo e(number_format($sale->final_amount, 0, ',', '.')); ?></strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <a href="<?php echo e(route('penjualan.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Penjualan
          </a>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/sales/show.blade.php ENDPATH**/ ?>