<?php $__env->startSection('title', 'Kelola Data Produk Makanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kelola Data Produk Makanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Produk Makanan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
          <?php echo e(session('success')); ?>

        </div>
      <?php endif; ?>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Daftar Produk Makanan</h3>
              <div class="card-tools">
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i> Tambah Produk
                </a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Makanan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td><?php echo e($product->id); ?></td>
                      <td>
                        <?php if($product->image): ?>
                          <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="Gambar Produk" width="100" height="100" style="object-fit: cover; border-radius: 5px;">
                        <?php else: ?>
                          <span class="text-muted">Tidak ada gambar</span>
                        <?php endif; ?>
                      </td>
                      <td><?php echo e($product->name); ?></td>
                      <td>Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                      <td><?php echo e($product->stock); ?></td>
                      <td><?php echo e($product->category); ?></td>
                      <td>
                        <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="d-inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            <i class="fas fa-trash"></i> Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                      <td colspan="7" class="text-center">Belum ada data produk</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <?php if($products->hasPages()): ?>
              <div class="card-footer">
                <?php echo e($products->links()); ?>

              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/products/index.blade.php ENDPATH**/ ?>