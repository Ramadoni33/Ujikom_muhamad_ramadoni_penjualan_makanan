<!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
        <li class="nav-item">
          <a href="/dashboard" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/login" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Log Out</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-utensils"></i>
            <p>
              Menu Utama
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo e(route('users.index')); ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>kelola data user</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo e(route('customers.index')); ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>kelola data pelanggan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo e(route('products.index')); ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>kelola data produk makanan</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-utensils"></i>
            <p>
              Tranksaksi
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo e(route('penjualan.index')); ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>penjualan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo e(route('sale-items.index')); ?>" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>detail penjualan</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
<?php /**PATH F:\{{UJIKOM 2025}}\muhamad rama doni\Ujikom_penjualan_makanan_doni h2\muhamad rama doni\penjualan_makanan\penjualan_makanan\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>