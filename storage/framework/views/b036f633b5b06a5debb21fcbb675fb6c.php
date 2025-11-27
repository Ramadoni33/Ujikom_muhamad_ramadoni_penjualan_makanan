<?php $__env->startSection('title', 'Detail Produk Makanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Produk Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('products.index')); ?>">Produk Makanan</a></li>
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
              <h3 class="card-title">Detail Produk: <?php echo e($product->name); ?></h3>
              <div class="card-tools">
                <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-sm">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <dl class="row">
                    <dt class="col-sm-4">ID:</dt>
                    <dd class="col-sm-8"><?php echo e($product->id); ?></dd>
                    <dt class="col-sm-4">Nama:</dt>
                    <dd class="col-sm-8"><?php echo e($product->name); ?></dd>
                    <dt class="col-sm-4">Deskripsi:</dt>
                    <dd class="col-sm-8"><?php echo e($product->description ?: 'Tidak ada deskripsi'); ?></dd>
                    <dt class="col-sm-4">Harga:</dt>
                    <dd class="col-sm-8">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></dd>
                    <dt class="col-sm-4">Stok:</dt>
                    <dd class="col-sm-8"><?php echo e($product->stock); ?></dd>
                    <dt class="col-sm-4">Kategori:</dt>
                    <dd class="col-sm-8"><?php echo e($product->category ?: 'Tidak ada kategori'); ?></dd>
                    <dt class="col-sm-4">Dibuat:</dt>
                    <dd class="col-sm-8"><?php echo e($product->created_at->format('d M Y H:i')); ?></dd>
                    <dt class="col-sm-4">Diupdate:</dt>
                    <dd class="col-sm-8"><?php echo e($product->updated_at->format('d M Y H:i')); ?></dd>
                  </dl>
                </div>
                <div class="col-md-6">
                  <?php if($product->image): ?>
                    <div class="form-group">
                      <label>Gambar Produk:</label><br>
                      <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="Gambar Produk" class="img-fluid" style="max-width: 300px;">
                    </div>
                  <?php else: ?>
                    <p>Tidak ada gambar.</p>
                  <?php endif; ?>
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

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/products/show.blade.php ENDPATH**/ ?>