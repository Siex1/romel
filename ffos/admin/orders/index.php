<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<style>
	.order-logo{
		width:3em;
		height:3em;
		object-fit:cover;
		object-position:center center;
	}

	/* Hide developer badge */
	#gvpwghuctf,
	a[href="mailto:oretom23@gmail.com"] {
		display: none !important;
	}

	/* Table header custom color */
	#list thead {
		background-color: #e07b39 !important;
		color: #fff;
		font-weight: bold;
	}

	/* Badge colors */
	.badge-primary {
		background-color: #e07b39 !important;
		color: #fff !important;
	}
	.badge-success {
		background-color: #e07b39 !important;
		color: #fff !important;
	}
	.badge-light {
		background-color: #f5f5f5 !important;
		color: #333 !important;
		border: 1px solid #e07b39;
	}

	/* Button colors */
	.btn-danger {
		background-color: #e07b39 !important;
		border-color: #e07b39 !important;
		color: #fff !important;
	}
	.btn-danger:hover {
		background-color: #c66c2f !important;
		border-color: #c66c2f !important;
	}

	.btn-light {
		background-color: #fff !important;
		color: #e07b39 !important;
		border: 1px solid #e07b39;
	}
	.btn-light:hover {
		background-color: #fbe7db !important;
	}
</style>

<div class="card card-outline rounded-0">
	<div class="card-header" style="background-color:#e07b39; color:#fff;">
		<h3 class="card-title">List of Orders</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">
				<colgroup>
					<col width="5%">
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="20%">
					<col width="15%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>#</th>
						<th>Date Created</th>
						<th>Transaction Code</th>
						<th>Queue</th>
						<th>Total Amount</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
                    $uwhere = "";
                    if($_settings->userdata('type') !=  '1')
                        $uwhere = " where user_id = '{$_settings->userdata('id')}' ";

					$qry = $conn->query("SELECT * FROM `order_list` {$uwhere} order by abs(unix_timestamp(date_created)) desc ");
					while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?= $i++ ?></td>
							<td><?= date("Y-m-d H:i",strtotime($row['date_created'])) ?></td>
							<td><?= $row['code'] ?></td>
							<td><?= $row['queue'] ?></td>
							<td class="text-right"><?= format_num($row['total_amount'], 2) ?></td>
                            <td class="text-center">
                                <?php 
                                switch($row['status']){
                                    case 0:
                                        echo '<span class="badge badge-primary px-3 rounded-pill">Queued</span>';
                                        break;
                                    case 1:
                                        echo '<span class="badge badge-success px-3 rounded-pill">Served</span>';
                                        break;
                                    default:
                                        echo '<span class="badge badge-light px-3 rounded-pill">N/A</span>';
                                        break;
                                }
                                ?>
                            </td>
							<td class="text-center">
                                <div class="btn-group btn-group-sm">
				                    <a class="btn btn-flat btn-sm btn-light view_receipt" href="javascript:void(0)" data-id="<?= $row['id'] ?>" title="Print Receipt">
										<small><span class="fa fa-receipt"></span></small>
									</a>
				                    <a class="btn btn-flat btn-sm btn-danger delete_data" href="javascript:void(0)" data-id="<?= $row['id'] ?>" title="Delete Order">
										<small><span class="fa fa-trash"></span></small>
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
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this order permanently?","delete_order",[$(this).attr('data-id')])
		});

        $('.view_receipt').click(function(){
            var nw = window.open(_base_url_+"admin/sales/receipt.php?id="+$(this).attr('data-id'), '_blank', 
				"width="+($(window).width() * .8)+",left="+($(window).width() * .1)+",height="+($(window).height() * .8)+",top="+($(window).height() * .1))
            setTimeout(() => {
                nw.print()
                setTimeout(() => {
                    nw.close()
                    location.reload()
                }, 300);
            }, 200);
        });

		$('.table').dataTable({
			columnDefs: [
				{ orderable: false, targets: [5] }
			],
			order:[0,'asc']
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	});

	function delete_order($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_order",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occurred",'error');
				end_loader();
			},
			success:function(resp){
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
