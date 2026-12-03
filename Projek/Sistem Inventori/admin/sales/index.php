<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Data Penjualan</h3>
        <?php if($_settings->userdata('type') != 3): ?>
        <div class="card-tools">
            <a href="<?php echo base_url ?>admin/?page=sales/manage_sale" class="btn btn-flat btn-primary">
                <span class="fas fa-plus"></span> Create New
            </a>
            <button onclick="printSalesTable()" class="btn btn-flat btn-success ml-2">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <div class="form-group">
                <label for="reportType">Filter Laporan:</label>
                <select id="reportType" class="form-control w-auto" onchange="filterSalesTable()">
                    <option value="all">Semua</option>
                    <option value="daily">Harian</option>
                    <option value="weekly">Mingguan</option>
                    <option value="monthly">Bulanan</option>
                </select>
            </div>
            <div class="table-responsive" id="salesTable">
                <table class="table table-bordered table-stripped">
                    <colgroup>
                        <col width="5%">
                        <col width="20%">
                        <col width="25%">
                        <col width="25%">
                        <col width="15%">
                        <col width="10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal dibuat</th>
                            <th>Kode penjualan</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th class="no-print">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        $grand_total = 0;
                        $qry = $conn->query("SELECT * FROM `sales_list` ORDER BY `date_created` DESC");
                        while($row = $qry->fetch_assoc()):
                            $grand_total += $row['amount'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?php echo date("Y-m-d H:i", strtotime($row['date_created'])) ?></td>
                            <td><?php echo $row['sales_code'] ?></td>
                            <td><?php echo $row['client'] ?></td>
                            <td class="text-right"><?php echo number_format($row['amount'], 2) ?></td>
                            <td class="no-print" align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Action
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="<?php echo base_url.'admin?page=sales/view_sale&id='.$row['id'] ?>">
                                        <span class="fa fa-eye text-dark"></span> View
                                    </a>
                                    <?php if($_settings->userdata('type') != 3): ?>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="<?php echo base_url.'admin?page=sales/manage_sale&id='.$row['id'] ?>">
                                        <span class="fa fa-edit text-primary"></span> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
                                        <span class="fa fa-trash text-danger"></span> Delete
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total Pendapatan</th>
                            <th class="text-right" id="totalPendapatan"><?php echo number_format($grand_total, 2); ?></th>
                            <th class="no-print"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('.delete_data').click(function(){
        _conf("Are you sure to delete this Sales Record permanently?", "delete_sale", [$(this).attr('data-id')])
    });
    $('.table td,.table th').addClass('py-1 px-2 align-middle');
    $('.table').dataTable();
});

function delete_sale($id){
    start_loader();
    $.ajax({
        url: _base_url_ + "classes/Master.php?f=delete_sale",
        method: "POST",
        data: {id: $id},
        dataType: "json",
        error: err => {
            console.log(err)
            alert_toast("An error occured.", 'error');
            end_loader();
        },
        success: function(resp){
            if(typeof resp == 'object' && resp.status == 'success'){
                location.reload();
            } else {
                alert_toast("An error occured.", 'error');
                end_loader();
            }
        }
    });
}

function filterSalesTable() {
    const type = document.getElementById('reportType').value;
    const rows = document.querySelectorAll('#salesTable tbody tr');
    const today = new Date();
    let total = 0;

    rows.forEach(row => {
        const cell = row.cells[1];
        if (!cell) return;

        const dateStr = cell.textContent.trim().split(' ')[0];
        const date = new Date(dateStr);
        let show = false;

        if (type === 'daily') {
            show = date.toDateString() === today.toDateString();
        } else if (type === 'weekly') {
            const diffDays = (today - date) / (1000 * 60 * 60 * 24);
            show = diffDays <= 7;
        } else if (type === 'monthly') {
            show = date.getFullYear() === today.getFullYear() &&
                   date.getMonth() === today.getMonth();
        } else {
            show = true;
        }

        row.style.display = show ? '' : 'none';

        if (show) {
            const amountCell = row.cells[4];
            const amount = parseFloat(amountCell.textContent.replace(/,/g, '')) || 0;
            total += amount;
        }
    });

    const totalCell = document.getElementById('totalPendapatan');
    if (totalCell) {
        totalCell.textContent = total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }
}

function printSalesTable() {
    filterSalesTable(); // Ensure filter applied before print

    var divToPrint = document.getElementById('salesTable');
    var newWin = window.open('', '', 'width=900,height=650');
    newWin.document.write(`
        <html>
        <head>
            <title>Laporan Data Penjualan</title>
            <style>
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #000; padding: 6px; text-align: left; }
                th { background: #f0f0f0; }
                h2 { text-align: center; }
                .no-print { display: none; }
            </style>
        </head>
        <body>
            <h2>Laporan Data Penjualan</h2>
            ${divToPrint.outerHTML}
        </body>
        </html>`);
    newWin.document.close();
    newWin.focus();
    newWin.print();
    newWin.close();
}
</script>
