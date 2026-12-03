<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
  <!-- Brand Logo -->
  <a href="<?php echo base_url ?>admin" class="brand-link bg-primary text-sm">
    <img src="<?php echo validate_image($_settings->info('logo')) ?>" alt="Store Logo" class="brand-image img-circle elevation-3 bg-black" style="width: 1.8rem;height: 1.8rem;max-height: unset">
    <span class="brand-text font-weight-light"><?php echo $_settings->info('short_name') ?></span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-4">
      <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item dropdown">
          <a href="./" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Barang Masuk -->
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=purchase_order" class="nav-link nav-purchase_order">
            <i class="nav-icon fas fa-th-list"></i>
            <p>Barang Masuk</p>
          </a>
        </li>

        <!-- Penerimaan -->
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=receiving" class="nav-link nav-receiving">
            <i class="nav-icon fas fa-boxes"></i>
            <p>Penerimaan</p>
          </a>
        </li>

        <!-- Data Retur -->
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=return" class="nav-link nav-return">
            <i class="nav-icon fas fa-undo"></i>
            <p>Data Retur</p>
          </a>
        </li>

        <!-- Stok Barang -->
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=stocks" class="nav-link nav-stocks">
            <i class="nav-icon fas fa-table"></i>
            <p>Stok Barang</p>
          </a>
        </li>

        <!-- Barang Keluar / Penjualan -->
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=sales" class="nav-link nav-sales">
            <i class="nav-icon fas fa-file-invoice-dollar"></i>
            <p>Barang Keluar / Penjualan</p>
          </a>
        </li>

        <!-- Persetujuan Receive (Hanya untuk Admin & Manager) -->
        <?php if (in_array($_settings->userdata('type'), [1, 2])): ?>
        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=approval_requests" class="nav-link nav-approval_requests">
            <i class="nav-icon fas fa-check-circle"></i>
            <p>Persetujuan Receive</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Maintenance hanya untuk Admin -->
        <?php if ($_settings->userdata('type') == 1): ?>
          <li class="nav-header">Maintenance</li>
          <li class="nav-item dropdown">
            <a href="<?php echo base_url ?>admin/?page=maintenance/supplier" class="nav-link nav-maintenance_supplier">
              <i class="nav-icon fas fa-truck-loading"></i>
              <p>Data Supplier</p>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a href="<?php echo base_url ?>admin/?page=maintenance/item" class="nav-link nav-maintenance_item">
              <i class="nav-icon fas fa-boxes"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a href="<?php echo base_url ?>admin/?page=user/list" class="nav-link nav-user_list">
              <i class="nav-icon fas fa-users"></i>
              <p>User List</p>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a href="<?php echo base_url ?>admin/?page=system_info" class="nav-link nav-system_info">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Settings</p>
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>

<script>
  var page;
  $(document).ready(function () {
    page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
    page = page.replace(/\//gi, '_');

    if ($('.nav-link.nav-' + page).length > 0) {
      $('.nav-link.nav-' + page).addClass('active');
      if ($('.nav-link.nav-' + page).hasClass('tree-item')) {
        $('.nav-link.nav-' + page).closest('.nav-treeview').siblings('a').addClass('active');
        $('.nav-link.nav-' + page).closest('.nav-treeview').parent().addClass('menu-open');
      }
      if ($('.nav-link.nav-' + page).hasClass('nav-is-tree')) {
        $('.nav-link.nav-' + page).parent().addClass('menu-open');
      }
    }

    $('#receive-nav').click(function () {
      $('#uni_modal').on('shown.bs.modal', function () {
        $('#find-transaction [name="tracking_code"]').focus();
      })
      uni_modal("Enter Tracking Number", "transaction/find_transaction.php");
    });
  });
</script>
