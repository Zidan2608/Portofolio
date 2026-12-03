<?php
if (!in_array($_settings->userdata('type'), [1, 2])) {
    echo "<div class='alert alert-danger'><h4>Akses ditolak!</h4></div>";
    return;
}

$user_type = $_settings->userdata('type');
$user_id = $_settings->userdata('id');
?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Daftar Permintaan Persetujuan</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-stripped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode PO</th>
                        <th>Requester</th>
                        <th>Tanggal Diminta</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $qry = $conn->query("
                        SELECT ar.*, po.po_code, u.username as requester
                        FROM approval_request ar
                        INNER JOIN purchase_order_list po ON ar.po_id = po.id
                        INNER JOIN users u ON ar.requested_by = u.id
                        ORDER BY ar.requested_at DESC
                    ");

                    while ($qry && $row = $qry->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row['po_code']; ?></td>
                            <td><?php echo $row['requester']; ?></td>
                            <td><?php echo date("Y-m-d H:i", strtotime($row['requested_at'])); ?></td>
                            <td>
                                <?php
                                if ($row['status'] == 'approved') {
                                    echo '<span class="badge badge-success">Disetujui</span>';
                                } elseif ($row['status'] == 'rejected') {
                                    echo '<span class="badge badge-danger">Ditolak</span>';
                                } else {
                                    echo '<span class="badge badge-warning">Menunggu Persetujuan</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'pending') : ?>
                                    <button class="btn btn-sm btn-primary approve-btn" data-id="<?php echo $row['id']; ?>">Setujui</button>
                                <?php else: ?>
                                    <span class="text-muted">Tidak Ada Aksi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(function(){
    $('.approve-btn').click(function(){
        var id = $(this).data('id');
        if(confirm("Anda yakin ingin menyetujui permintaan ini?")){
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=approve_request',
                method: 'POST',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(resp){
                    if(resp.status == 'success'){
                        alert_toast("Permintaan berhasil disetujui", 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        alert_toast(resp.msg || "Terjadi kesalahan", 'error');
                    }
                },
                error: function(err){
                    console.log(err);
                    alert_toast("Terjadi kesalahan", 'error');
                }
            });
        }
    });
});
</script>
