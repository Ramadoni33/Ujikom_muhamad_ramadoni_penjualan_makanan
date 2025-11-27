<?php $__env->startSection('title', 'Detail Item Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Item Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('penjualan.index')); ?>">Penjualan</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('sale-items.index')); ?>">Item Penjualan</a></li>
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
              <h3 class="card-title">Informasi Item Penjualan</h3>
              <div class="card-tools">
                <a href="<?php echo e(route('sale-items.edit', $saleItem)); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>ID Item</strong></td>
                      <td>: <?php echo e($saleItem->id); ?></td>
                    </tr>
                    <tr>
                      <td><strong>ID Penjualan</strong></td>
                      <td>: <?php echo e($saleItem->sale->id); ?></td>
                    </tr>
                    <tr>
                      <td><strong>Pelanggan</strong></td>
                      <td>: <?php echo e($saleItem->sale->customer->name); ?></td>
                    </tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="150"><strong>Produk</strong></td>
                      <td>: <?php echo e($saleItem->product->name); ?></td>
                    </tr>
                    <tr>
                      <td><strong>Jumlah</strong></td>
                      <td>: <?php echo e($saleItem->quantity); ?></td>
                    </tr>
                    <tr>
                      <td><strong>Harga</strong></td>
                      <td>: Rp <?php echo e(number_format($saleItem->price, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                      <td><strong>Subtotal</strong></td>
                      <td>: Rp <?php echo e(number_format($saleItem->quantity * $saleItem->price, 0, ',', '.')); ?></td>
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
              <h3 class="card-title">Struk Penjualan</h3>
            </div>
            <div class="card-body">
              <div class="text-center mb-3">
                <h4>Penjualan Makanan</h4>
                <p>Tanggal: <?php echo e(\Carbon\Carbon::parse($saleItem->sale->sale_date)->format('d/m/Y')); ?></p>
                <p>Pelanggan: <?php echo e($saleItem->sale->customer->name); ?></p>
              </div>
              <table class="table table-bordered">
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
                  <?php $__currentLoopData = $saleItem->sale->saleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr <?php if($item->id == $saleItem->id): ?> class="table-warning" <?php endif; ?>>
                      <td><?php echo e($index + 1); ?></td>
                      <td><?php echo e($item->product->name); ?></td>
                      <td><?php echo e($item->quantity); ?></td>
                      <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                      <td>Rp <?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <tr class="table-primary">
                    <td colspan="4" class="text-right"><strong>Total</strong></td>
                    <td><strong>Rp <?php echo e(number_format($saleItem->sale->total_amount, 0, ',', '.')); ?></strong></td>
                  </tr>
                </tbody>
              </table>
              <div class="text-center mt-3">
                <p>Terima Kasih atas Kunjungan Anda</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <a href="<?php echo e(route('sale-items.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Item Penjualan
          </a>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/detailpenjulan/show.blade.php ENDPATH**/ ?>