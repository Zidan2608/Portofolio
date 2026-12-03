<h1 class="">Welcome to <?php echo $_settings->info('name') ?></h1>
<hr>
<?php
$minimum_stok = 10; // batas minimum stok

// Ambil semua item aktif
$items = $conn->query("SELECT * FROM item_list WHERE status = 1");

// Cek stok masing-masing item
$low_stock_items = [];

while($item = $items->fetch_assoc()) {
    $item_id = $item['id'];
    $item_name = $item['name'];

    // Hitung stok masuk dan keluar
    $stok_q = $conn->query("
        SELECT 
            SUM(CASE WHEN type = 1 THEN quantity ELSE 0 END) as masuk,
            SUM(CASE WHEN type = 2 THEN quantity ELSE 0 END) as keluar
        FROM stock_list 
        WHERE item_id = '{$item_id}'
    ");
    
    $stok_data = $stok_q->fetch_assoc();
    $masuk = $stok_data['masuk'] ?? 0;
    $keluar = $stok_data['keluar'] ?? 0;
    $stok = $masuk - $keluar;

    if ($stok < $minimum_stok) {
        $low_stock_items[] = [
            'name' => $item_name,
            'stok' => $stok
        ];
    }
}
?>

<?php if(count($low_stock_items) > 0): ?>
    <div class="alert alert-danger">
        <strong>Perhatian!</strong> Beberapa barang memiliki stok menipis:
        <ul>
            <?php foreach($low_stock_items as $barang): ?>
                <li><?php echo $barang['name']; ?> (Stok: <?php echo $barang['stok']; ?>)</li>
            <?php endforeach; ?>
        </ul>
        <?php if($_settings->userdata('type') != 3): ?>
        <a href="./?page=purchase_order" class="btn btn-sm btn-primary">
            <i class="fas fa-plus-circle"></i> Buat Pemesanan
        </a>
        <?php endif; ?>
    </div>
<?php endif; ?>




<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-th-list"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Data Pemesanan</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `purchase_order_list`")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-boxes"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Data Penerimaan</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `receiving_list`")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-undo"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Data Retur</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `return_list`")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-file-invoice-dollar"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Data Penjualan</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `sales_list`")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-navy elevation-1"><i class="fas fa-truck-loading"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Suppliers</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `supplier_list` where `status` = 1")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-th-list"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Barang</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `item_list` where `status` = 1")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <?php if($_settings->userdata('type') == 1): ?>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box bg-light shadow">
            <span class="info-box-icon bg-teal elevation-1"><i class="fas fa-users"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">Users</span>
            <span class="info-box-number text-right">
                <?php 
                    echo $conn->query("SELECT * FROM `users` where id != 1 ")->num_rows;
                ?>
            </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <?php endif; ?>
</div>