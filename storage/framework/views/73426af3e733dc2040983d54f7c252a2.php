<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard v1</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?php echo e($totalProducts); ?></h3>
              <p>Total Produk</p>
            </div>
            <div class="icon">
              <i class="fas fa-utensils"></i>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?php echo e($totalCustomers); ?></h3>
              <p>Total Pelanggan</p>
            </div>
            <div class="icon">
              <i class="fas fa-users"></i>
            </div>
            <a href="<?php echo e(route('customers.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?php echo e($totalSales); ?></h3>
              <p>Total Penjualan</p>
            </div>
            <div class="icon">
              <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="<?php echo e(route('penjualan.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></h3>
              <p>Total Pendapatan</p>
            </div>
            <div class="icon">
              <i class="fas fa-money-bill-wave"></i>
            </div>
            <a href="<?php echo e(route('penjualan.index')); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">


          <!-- Quick Actions -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="fas fa-bolt mr-1"></i>
               Kalo Mau Cepat
              </h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-block mb-3">
                    <i class="fas fa-plus"></i> Tambah Produk
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-success btn-block mb-3">
                    <i class="fas fa-user-plus"></i> Tambah Pelanggan
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="<?php echo e(route('penjualan.create')); ?>" class="btn btn-warning btn-block mb-3">
                    <i class="fas fa-shopping-cart"></i> Buat Penjualan
                  </a>
                </div>
                <div class="col-md-6">
                  <a href="<?php echo e(route('sale-items.create')); ?>" class="btn btn-info btn-block mb-3">
                    <i class="fas fa-list"></i> Tambah Item Penjualan
                  </a>
                </div>
              </div>
            </div>
          </div>
          <!-- /.card -->
          </section>
          <!-- /.Left col -->
          <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-5 connectedSortable">


            <!-- Low Stock Alert -->
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title">
                  <i class="fas fa-exclamation-triangle mr-1"></i>
                  Stok Rendah
                </h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-warning btn-sm" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table table-striped table-valign-middle">
                    <thead>
                      <tr>
                        <th>Produk</th>
                        <th>Stok</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $lowStockProducts = \App\Models\Product::where('stock', '<=', 10)->orderBy('stock', 'asc')->take(5)->get();
                      ?>
                      <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                          <td><?php echo e($product->name); ?></td>
                          <td><?php echo e($product->stock); ?></td>
                          <td>
                            <?php if($product->stock <= 5): ?>
                              <span class="badge badge-danger">Kritis</span>
                            <?php else: ?>
                              <span class="badge badge-warning">Rendah</span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                          <td colspan="3" class="text-center">Semua produk stok aman</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-warning btn-sm">
                  <i class="fas fa-eye"></i> Kelola Stok
                </a>
              </div>
            </div>
            <!-- /.card -->


          </section>
          <!-- right col -->
        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>