<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<style>
	.enroll-logo{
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
</style>

<div class="card card-outline rounded-0" style="border-color:#e07b39;">
	<div class="card-header" style="background-color:#e07b39; color:#fff;">
		<h3 class="card-title">Stock Manager</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">
				<colgroup>
					<col width="5%">
					<col width="20%">
					<col width="30%">
					<col width="15%">
					<col width="15%">
					<col width="10%">
				</colgroup>
				<thead style="background-color:#e07b39; color:#fff;">
					<tr>
						<th class="text-center">#</th>
						<th>Date Created</th>
						<th>Item</th>
						<th>Unit</th>
						<th class="text-right">Available</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
					$qry = $conn->query("SELECT i.*, c.name as `category`,
						(COALESCE((SELECT SUM(quantity) FROM `stockin_list` WHERE item_id = i.id),0)
						- COALESCE((SELECT SUM(quantity) FROM `stockout_list` WHERE item_id = i.id),0)
						- COALESCE((SELECT SUM(quantity) FROM `waste_list` WHERE item_id = i.id),0)) as `available`
						FROM `item_list` i 
						INNER JOIN category_list c ON i.category_id = c.id 
						WHERE i.delete_flag = 0 
						ORDER BY i.`name` ASC");

					while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?= $i++; ?></td>
							<td><?= date("Y-m-d H:i",strtotime($row['date_created'])) ?></td>
							<td>
								<div style="line-height:1em">
									<div><?= $row['name'] ?> [<?= $row['unit'] ?>]</div>
									<div><small class="text-muted"><?= $row['category'] ?></small></div>
								</div>
							</td>
							<td><?= $row['unit'] ?></td>
							<td class="text-right"><?= format_num($row['available']) ?></td>
							<td class="text-center">
				                <a class="btn btn-flat btn-sm" style="background-color:#e07b39; color:#fff; border:none;" href="./?page=stocks/view_stock&id=<?= $row['id'] ?>">
									<span class="fa fa-eye"></span> View
								</a>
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
		$('.table').dataTable({
			columnDefs: [
				{ orderable: false, targets: [5] }
			],
			order:[0,'asc']
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})
</script>
