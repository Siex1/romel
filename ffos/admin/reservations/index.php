<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
    </script>
<?php endif;?>

<?php
// Ensure reservation.status column exists
$check = $conn->query("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reservation' AND COLUMN_NAME = 'status'");
if($check && $check->num_rows == 0){
    @$conn->query("ALTER TABLE `reservation` ADD COLUMN `status` TINYINT(1) NOT NULL DEFAULT 0");
}
?>

<div class="card card-outline rounded-0">
    <div class="card-header">
        <h3 class="card-title">Reservations</h3>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <table class="table table-hover table-striped table-bordered" id="list">
                <colgroup>
                    <col width="5%">
                    <col width="15%">
                    <col width="20%">
                    <col width="20%">
                    <col width="10%">
                    <col width="10%">
                    <col width="10%">
                    <col width="10%">
                </colgroup>
                <thead style="background-color: #e07b39; color: #fff;">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Seats</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $qry = $conn->query("SELECT * FROM `reservation` ORDER BY `r_date` DESC, `r_time` DESC");
                    while($row = $qry->fetch_assoc()):
                    $time12 = '';
                    if(!empty($row['r_time'])){
                        $time12 = date('h:i A', strtotime($row['r_time']));
                    }
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?php echo $row['r_date'] ?></td>
                            <td><?php echo $time12 ?></td>
                            <td><?php echo $row['name'] ?></td>
                            <td><?php echo $row['email'] ?></td>
                            <td class="text-center"><?php echo $row['seats'] ?></td>
                            <td class="text-center">
                                <?php 
                                $status = isset($row['status']) ? (int)$row['status'] : 0;
                                $statusMap = [
                                    0 => ['text' => 'Pending', 'class' => 'badge-secondary'],
                                    1 => ['text' => 'Done', 'class' => 'badge-success'],
                                    2 => ['text' => 'No Show', 'class' => 'badge-danger'],
                                    3 => ['text' => 'Cancelled', 'class' => 'badge-warning']
                                ];
                                $statusInfo = $statusMap[$status] ?? $statusMap[0];
                                ?>
                                <span class="badge <?php echo $statusInfo['class'] ?> px-3 rounded-pill"><?php echo $statusInfo['text'] ?></span>
                            </td>
                            <td align="center">
                                <button type="button" class="btn btn-flat p-1 btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Action
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item edit-data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
                                        <span class="fa fa-edit text-primary"></span> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item set-status" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-status="0">
                                        <span class="fa fa-clock text-secondary"></span> Set to Pending
                                    </a>
                                    <a class="dropdown-item set-status" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-status="1">
                                        <span class="fa fa-check text-success"></span> Mark as Done
                                    </a>
                                    <a class="dropdown-item set-status" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-status="2">
                                        <span class="fa fa-user-times text-danger"></span> Mark as No Show
                                    </a>
                                    <a class="dropdown-item set-status" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-status="3">
                                        <span class="fa fa-times-circle text-warning"></span> Mark as Cancelled
                                    </a>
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
        $('.edit-data').click(function(){
            uni_modal("<i class='fa fa-edit'></i> Edit Reservation","reservations/manage_reservation.php?id="+$(this).attr('data-id'))
        })
        $('.set-status').click(function(){
            var id = $(this).attr('data-id');
            var status = $(this).attr('data-status');
            var statusText = {0:'Pending', 1:'Done', 2:'No Show', 3:'Cancelled'}[status];
            _conf("Set reservation status to '"+statusText+"'?","update_reservation_status",[id, status])
        })
        $('.table').dataTable({
            order:[[1,'desc']]
        });
        $('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
    })
    
    function update_reservation_status($id, $status){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=update_reservation_status",
            method:"POST",
            data:{id: $id, status: $status},
            dataType:"json",
            error: err => {
                console.log(err);
                alert_toast("An error occurred",'error');
                end_loader();
            },
            success: function(resp){
                if(typeof resp == 'object' && resp.status == 'success'){
                    location.reload();
                }else{
                    alert_toast("An error occurred",'error');
                    end_loader();
                }
            }
        })
    }
</script>


