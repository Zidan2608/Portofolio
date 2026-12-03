<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">Data penerimaan</h3>
        <?php if($_settings->userdata('type') != 3): ?>
        <div class="card-tools">
			<a href="<?php echo base_url ?>admin/?page=purchase_order/manage_po" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span>  Create New</a>
		</div>
        <?php endif; ?>
	</div>
	<div class="card-body">
		<div class="container-fluid">
            <div class="table-responsive">
			<table class="table table-bordered table-stripped">
                <colgroup>
                    <col width="5%">
                    <col width="15%">
                    <col width="20%">
                    <col width="20%">
                    <col width="10%">
                    <col width="10%">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal dibuat</th>
                        <th>Kode Pemesanan</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $qry = $conn->query("SELECT p.*, s.name as supplier FROM `purchase_order_list` p INNER JOIN supplier_list s ON p.supplier_id = s.id ORDER BY p.`date_created` DESC");
                    while($row = $qry->fetch_assoc()):
                        $approval_qry = $conn->query("SELECT * FROM approval_request WHERE po_id = '{$row['id']}'");
                        $approval_data = ($approval_qry && $approval_qry->num_rows > 0) ? $approval_qry->fetch_assoc() : null;
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?php echo date("Y-m-d H:i",strtotime($row['date_created'])) ?></td>
                            <td><?php echo $row['po_code'] ?></td>
                            <td><?php echo $row['supplier'] ?></td>
                            <td class="text-center">
                                <?php if($row['status'] == 0): ?>
                                    <span class="badge badge-primary rounded-pill">Pending</span>
                                <?php elseif($row['status'] == 1): ?>
                                    <span class="badge badge-warning rounded-pill">Partially received</span>
                                <?php elseif($row['status'] == 2): ?>
                                    <span class="badge badge-success rounded-pill">Received</span>
                                <?php else: ?>
                                    <span class="badge badge-danger rounded-pill">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Action
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="<?php echo base_url.'admin?page=purchase_order/view_po&id='.$row['id'] ?>" data-id="<?php echo $row['id'] ?>">
                                        <span class="fa fa-eye text-dark"></span> View
                                    </a>

                                    <?php 
                                    $user_type = $_settings->userdata('type');
                                    
                                    // USER TYPE 1, 2 (Admin / Manager): Setujui permintaan atau langsung terima
                                    if(in_array($user_type, [1, 2]) && $row['status'] == 0): 
                                        if($approval_data && $approval_data['status'] == 'pending'):
                                    ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="approveRequest(<?php echo $approval_data['id'] ?>, <?php echo $user_type ?>)">
                                            <span class="fa fa-check text-success"></span> Setujui Permintaan
                                        </a>
                                    <?php elseif(!$approval_data || $approval_data['status'] == 'approved'): ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?php echo base_url.'admin?page=receiving/manage_receiving&po_id='.$row['id'] ?>">
                                            <span class="fa fa-boxes text-dark"></span> Receive
                                        </a>
                                    <?php else: ?>
                                        <div class="dropdown-divider"></div>
                                        <span class="dropdown-item text-danger"><i class="fa fa-times"></i> Permintaan Ditolak</span>
                                    <?php endif; ?>

                                    <?php 
                                    // USER TYPE 4 (Staff): Minta persetujuan
                                    elseif($user_type == 4 && $row['status'] == 0): 
                                        if(!$approval_data):
                                    ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="requestApproval(<?php echo $row['id'] ?>)">
                                            <span class="fa fa-paper-plane text-info"></span> Minta Persetujuan
                                        </a>
                                    <?php elseif($approval_data['status'] == 'approved'): ?>
                                        <div class="dropdown-divider"></div>
                                        <span class="dropdown-item text-success"><i class="fa fa-check"></i> Disetujui</span>
                                    <?php elseif($approval_data['status'] == 'rejected'): ?>
                                        <div class="dropdown-divider"></div>
                                        <span class="dropdown-item text-danger"><i class="fa fa-times"></i> Ditolak</span>
                                    <?php else: ?>
                                        <div class="dropdown-divider"></div>
                                        <span class="dropdown-item text-muted"><i class="fa fa-clock"></i> Menunggu Persetujuan</span>
                                    <?php endif; endif; ?>

                                    <?php if($user_type != 3): ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?php echo base_url.'admin?page=purchase_order/manage_po&id='.$row['id'] ?>">
                                            <span class="fa fa-edit text-primary"></span> Edit
                                        </a>
                                        <?php if($user_type != 4): ?>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
                                                <span class="fa fa-trash text-danger"></span> Delete
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
    $('.delete_data').click(function(){
        _conf("Are you sure to delete this Purchase Order permanently?","delete_po",[$(this).attr('data-id')])
    })
    $('.table td,.table th').addClass('py-1 px-2 align-middle')
    $('.table').dataTable();
})

function delete_po($id){
	start_loader();
	$.ajax({
		url:_base_url_+"classes/Master.php?f=delete_po",
		method:"POST",
		data:{id: $id},
		dataType:"json",
		error:err=>{
			console.log(err)
			alert_toast("An error occurred.",'error');
			end_loader();
		},
		success:function(resp){
			if(typeof resp== 'object' && resp.status == 'success'){
				location.reload();
			}else{
				alert_toast("An error occurred.",'error');
				end_loader();
			}
		}
	})
}

function requestApproval(po_id){
    start_loader();
    $.ajax({
        url: _base_url_ + "classes/Master.php?f=request_approval",
        method: "POST",
        data: { po_id: po_id },
        dataType: "json",
        error: err => {
            console.log(err);
            alert_toast("Terjadi kesalahan.", "error");
            end_loader();
        },
        success: function(resp){
            if(resp.status == 'success'){
                alert_toast("Permintaan persetujuan telah dikirim.", "success");
                setTimeout(() => location.reload(), 1000);
            } else {
                alert_toast(resp.msg || "Gagal mengirim permintaan.", "error");
                end_loader();
            }
        }
    });
}

function approveRequest(request_id, user_type){
    start_loader();
    $.ajax({
        url: _base_url_ + "classes/Master.php?f=approve_request",
        method: "POST",
        data: { id: request_id, user_type: user_type },
        dataType: "json",
        error: err => {
            console.log(err);
            alert_toast("Terjadi kesalahan saat menyetujui.", "error");
            end_loader();
        },
        success: function(resp){
            if(resp.status == 'success'){
                alert_toast("Permintaan telah disetujui.", "success");
                setTimeout(() => location.reload(), 1000);
            } else {
                alert_toast(resp.msg || "Gagal menyetujui.", "error");
                end_loader();
            }
        }
    });
}
</script>
