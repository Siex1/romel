<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `reservation` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
// Parse time to hour, minute, ampm for spinner
$hr24 = 12;
$min = 0;
$ampm = 'PM';
if(isset($r_time) && !empty($r_time)){
    $t = explode(':', $r_time);
    $hr24 = (int)$t[0];
    $min = isset($t[1]) ? (int)$t[1] : 0;
    if($hr24 == 0) { $hr24 = 12; $ampm = 'AM'; }
    elseif($hr24 == 12) { $ampm = 'PM'; }
    elseif($hr24 > 12) { $hr24 -= 12; $ampm = 'PM'; }
    else { $ampm = 'AM'; }
}
?>
<div class="container-fluid">
	<form action="" id="reservation-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="name" class="control-label">Name</label>
			<input type="text" name="name" id="name" class="form-control form-control-sm rounded-0" value="<?php echo isset($name) ? $name : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="email" class="control-label">Email</label>
			<input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" value="<?php echo isset($email) ? $email : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="seats" class="control-label">Number of Seats</label>
			<input type="number" name="seats" id="seats" class="form-control form-control-sm rounded-0" value="<?php echo isset($seats) ? $seats : ''; ?>" min="1" required/>
		</div>
		<div class="form-group">
			<label for="r_date" class="control-label">Date</label>
			<input type="date" name="r_date" id="r_date" class="form-control form-control-sm rounded-0" value="<?php echo isset($r_date) ? $r_date : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="r_time" class="control-label">Time</label>
			<div class="d-flex align-items-center gap-2">
				<select name="r_hour" id="r_hour" class="form-control form-control-sm rounded-0" required>
					<?php for($h=1;$h<=12;$h++){ $sel = isset($hr24) && $hr24 == $h ? 'selected' : ''; $hv = sprintf("%02d", $h); echo "<option value='$h' $sel>$hv</option>"; } ?>
				</select>
				<select name="r_min" id="r_min" class="form-control form-control-sm rounded-0" required>
					<?php foreach([0,30] as $m){ $sel = isset($min) && $min == $m ? 'selected' : ''; $mv = sprintf("%02d", $m); echo "<option value='$m' $sel>$mv</option>"; } ?>
				</select>
				<select name="r_ampm" id="r_ampm" class="form-control form-control-sm rounded-0" required>
					<option value="AM" <?= (isset($ampm) && $ampm == 'AM') ? 'selected' : '' ?>>AM</option>
					<option value="PM" <?= (isset($ampm) && $ampm == 'PM') ? 'selected' : '' ?>>PM</option>
				</select>
			</div>
			<input type="hidden" name="r_time" id="r_time" value="">
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required="required">
				<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Pending</option>
				<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Done</option>
				<option value="2" <?= isset($status) && $status == 2 ? 'selected' : '' ?>>No Show</option>
				<option value="3" <?= isset($status) && $status == 3 ? 'selected' : '' ?>>Cancelled</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		function updateTime() {
			var hr12 = parseInt($('#r_hour').val());
			var min = parseInt($('#r_min').val());
			var ampm = $('#r_ampm').val();
			var hr24 = hr12;
			if(hr12 == 12) hr24 = (ampm === 'AM') ? 0 : 12;
			else hr24 = (ampm === 'PM') ? hr12 + 12 : hr12;
			var timeStr = String(hr24).padStart(2, '0') + ':' + String(min).padStart(2, '0') + ':00';
			$('#r_time').val(timeStr);
		}
		$('#r_hour, #r_min, #r_ampm').on('change', updateTime);
		updateTime();
		
		$('#reservation-form').submit(function(e){
			e.preventDefault();
			var _this = $(this)
			var _el = $('<div>')
			_el.addClass("alert alert-danger err-msg")
			_el.hide()
			_this.find('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_reservation",
				data: new FormData($(this)[0]),
			    cache: false,
			    contentType: false,
			    processData: false,
			    method: 'POST',
			    type: 'POST',
				error: err=>{
					console.log(err)
					_el.text("An error occurred")
					_this.prepend(_el)
					_el.show('slow')
					end_loader()
				},
				success: function(resp){
					if(typeof resp == 'object' && resp.status == 'success'){
						location.reload()
					}else{
						_el.text(resp.msg ?? "An error occurred")
						_this.prepend(_el)
						_el.show('slow')
						end_loader()
					}
				}
			})
		})
	})
</script>


