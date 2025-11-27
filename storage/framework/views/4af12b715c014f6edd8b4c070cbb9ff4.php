<?php $__env->startSection('title', 'Struk Pembelian'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Struk Pembelian</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('sale-items.index')); ?>">Item Penjualan</a></li>
            <li class="breadcrumb-item active">Struk</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Struk Pembelian</h3>
              <div class="card-tools">
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                  <i class="fas fa-print"></i> Cetak Struk
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="receipt-container" style="font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.2; border: 1px solid #ccc; padding: 20px;">
                <div class="text-center mb-3">
                  <h4>STRUK PEMBELIAN</h4>
                  <p>Warung Makanan Enak</p>
                  <p>Jl. Raya No. 123, Jakarta</p>
                  <hr>
                </div>

                <div class="mb-2">
                  <p><strong>Tanggal:</strong> <?php echo e(isset($saleItem) ? $saleItem->sale->sale_date->format('d/m/Y') : $sale->sale_date->format('d/m/Y')); ?></p>
                  <p><strong>Pelanggan:</strong> <?php echo e(isset($saleItem) ? $saleItem->sale->customer->name : $sale->customer->name); ?></p>
                  <p><strong>ID Penjualan:</strong> <?php echo e(isset($saleItem) ? $saleItem->sale->id : $sale->id); ?></p>
                </div>

                <hr>

                <?php if(isset($saleItem)): ?>
                  <div class="mb-2">
                    <p><strong>Produk:</strong> <?php echo e($saleItem->product->name); ?></p>
                    <p><strong>Jumlah:</strong> <?php echo e($saleItem->quantity); ?></p>
                    <p><strong>Harga Satuan:</strong> Rp <?php echo e(number_format($saleItem->price, 0, ',', '.')); ?></p>
                    <p><strong>Subtotal:</strong> Rp <?php echo e(number_format($saleItem->quantity * $saleItem->price, 0, ',', '.')); ?></p>
                  </div>
                <?php else: ?>
                  <?php $__currentLoopData = $sale->saleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-2">
                      <p><strong>Produk:</strong> <?php echo e($item->product->name); ?></p>
                      <p><strong>Jumlah:</strong> <?php echo e($item->quantity); ?></p>
                      <p><strong>Harga Satuan:</strong> Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></p>
                      <p><strong>Subtotal:</strong> Rp <?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></p>
                    </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>

                <hr>

                <div class="mb-2">
                  <p><strong>Total:</strong> Rp <?php echo e(number_format(isset($saleItem) ? $saleItem->sale->total_amount : $sale->total_amount, 0, ',', '.')); ?></p>
                  <?php if((isset($saleItem) ? $saleItem->sale->discount_amount : $sale->discount_amount) > 0): ?>
                  <p><strong>Diskon:</strong> Rp <?php echo e(number_format(isset($saleItem) ? $saleItem->sale->discount_amount : $sale->discount_amount, 0, ',', '.')); ?></p>
                  <?php endif; ?>
                  <p><strong>Total Bayar:</strong> Rp <?php echo e(number_format(isset($saleItem) ? $saleItem->sale->final_amount : $sale->final_amount, 0, ',', '.')); ?></p>
                </div>

                <hr>

                <div class="text-center">
                  <p>Terima Kasih Atas Kunjungan Anda!</p>
                  <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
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

<style>
@media print {
  .content-wrapper, .content-header, .card-header, .card-tools {
    display: none !important;
  }
  .card-body {
    border: none !important;
    padding: 0 !important;
  }
  .receipt-container {
    border: none !important;
    padding: 0 !important;
  }
}
</style>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/detailpenjulan/receipt.blade.php ENDPATH**/ ?>