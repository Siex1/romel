<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `menu_list` where id = '{$_GET['id']}' and `delete_flag` = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="menu-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="category_id" class="control-label">Category</label>
			<select name="category_id" id="category_id" class="form-control form-control-sm rounded-0" required="required">
				<option value="" <?= isset($category_id) ? 'selected' : '' ?>></option>
				<?php 
				$categories = $conn->query("SELECT * FROM `category_list` where delete_flag = 0 and `status` = 1 ");
				while($row= $categories->fetch_assoc()):
				?>
				<option value="<?= $row['id'] ?>" <?= isset($category_id) && $category_id == $row['id'] ? 'selected' : '' ?>><?= $row['name'] ?></option>
				<?php endwhile; ?>
			</select>
		</div>
		<div class="form-group">
			<label for="code" class="control-label">Code</label>
			<input type="text" name="code" id="code" class="form-control form-control-sm rounded-0" value="<?php echo isset($code) ? $code : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="name" class="control-label">Name</label>
			<input type="text" name="name" id="name" class="form-control form-control-sm rounded-0" value="<?php echo isset($name) ? $name : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="price" class="control-label">Price</label>
			<input type="number" step="any" name="price" id="price" class="form-control form-control-sm rounded-0 text-right" value="<?php echo isset($price) ? $price : ''; ?>"  required/>
		</div>

		<div class="form-group">
			<label for="description" class="control-label">Description</label>
			<textarea rows="3" name="description" id="description" class="form-control form-control-sm rounded-0" required><?php echo isset($description) ? $description : ''; ?></textarea>
		</div>
		<hr>
		<div class="form-group">
			<label class="control-label"><i class="fa fa-sliders-h"></i> Customization</label>
			<div class="card" style="border:1px solid #f2d0b9;border-radius:10px">
				<div class="card-body">
					<input type="hidden" name="mod_config" id="mod_config" value='<?php echo isset($mod_config) ? htmlspecialchars($mod_config, ENT_QUOTES) : '' ?>'>
					<div class="form-check">
						<input class="form-check-input" type="checkbox" id="mc_enable_size">
						<label class="form-check-label" for="mc_enable_size">Enable Size</label>
					</div>
					<div id="mc_size_wrap" class="mt-2" style="display:none">
						<div class="row gx-1 align-items-end mb-2">
							<div class="col-6">
								<label class="small">Label</label>
								<input type="text" class="form-control form-control-sm mc-size-label" placeholder="e.g. Medium">
							</div>
							<div class="col-4">
								<label class="small">Add-on Price (₱)</label>
								<input type="number" step="any" class="form-control form-control-sm mc-size-price" placeholder="0">
							</div>
							<div class="col-2">
								<button type="button" class="btn btn-default btn-sm w-100" id="mc_add_size" style="border:1px solid #ccc">Add</button>
							</div>
						</div>
						<div id="mc_size_list" class="mb-2"></div>
					</div>

					<div class="form-check mt-2">
						<input class="form-check-input" type="checkbox" id="mc_enable_sugar">
						<label class="form-check-label" for="mc_enable_sugar">Enable Sugar Level</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="checkbox" id="mc_enable_temp" checked>
						<label class="form-check-label" for="mc_enable_temp">Enable Temperature</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="checkbox" id="mc_enable_ice">
						<label class="form-check-label" for="mc_enable_ice">Enable Ice</label>
					</div>

					<div class="form-check mt-2">
						<input class="form-check-input" type="checkbox" id="mc_enable_flavors">
						<label class="form-check-label" for="mc_enable_flavors">Enable Flavors (multi-select)</label>
					</div>
					<div id="mc_flavor_wrap" class="mt-2" style="display:none">
						<div class="input-group input-group-sm mb-2">
							<input type="text" id="mc_flavor_input" class="form-control" placeholder="Add a flavor then press Add">
							<input type="number" step="any" id="mc_flavor_price" class="form-control col-3" placeholder="Add-on Price">
							<div class="input-group-append"><button type="button" id="mc_add_flavor" class="btn btn-default" style="border:1px solid #ccc">Add</button></div>
						</div>
						<div id="mc_flavor_list"></div>
					</div>

					<div class="form-check mt-2">
						<input class="form-check-input" type="checkbox" id="mc_enable_with_rice">
						<label class="form-check-label" for="mc_enable_with_rice">Enable "With Rice" option</label>
					</div>
				</div>
			</div>
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required="required">
				<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Available</option>
				<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Unavailable</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#uni_modal').on('shown.bs.modal', function(){
			$('#category_id').select2({
				placeholder:"Select Category Here",
				width:'100%',
				containerCssClass:'form-control form-control-sm rounded-0',
				dropdownParent:$('#uni_modal')
			})
		})
		// Load config for edit OR new
		var defaultMC = { enable_size:false, sizes:[], enable_sugar:false, enable_temp:true, enable_ice:false, enable_flavors:false, flavors:[], enable_with_rice:false };
		var MC = {...defaultMC};
		try { let raw = $('#mod_config').val()||''; if(raw) MC = {...defaultMC, ...JSON.parse(raw)}; } catch(e) { MC = {...defaultMC}; }
		// Set flag checkboxes
		$('#mc_enable_size').prop('checked',!!MC.enable_size);
		$('#mc_enable_sugar').prop('checked',!!MC.enable_sugar);
		$('#mc_enable_temp').prop('checked',!!MC.enable_temp);
		$('#mc_enable_ice').prop('checked',!!MC.enable_ice);
		$('#mc_enable_flavors').prop('checked',!!MC.enable_flavors);
		$('#mc_enable_with_rice').prop('checked',!!MC.enable_with_rice);
		// Render size list
		function renderSizes(){
			var cont = $('#mc_size_list').empty();
			(MC.sizes||[]).forEach(function(s,idx){
				var item = $('<div class="d-flex align-items-center mb-1"/>');
				item.append('<div class="col-6">'+$('<div>').text(s.label).html()+'</div>');
				item.append('<div class="col-4 text-right">'+(parseFloat(s.add||0).toLocaleString())+'</div>');
				var btn=$('<button type="button" class="btn btn-xs btn-default" style="border:1px solid #e07b39;color:#e07b39">Remove</button>');
				btn.click(function(){ MC.sizes.splice(idx,1); renderSizes(); });
				item.append($('<div class="col-2 text-right"/>').append(btn));
				cont.append(item);
			});
		}
		MC.sizes = MC.sizes||[]; renderSizes();
		$('#mc_size_wrap').toggle(!!MC.enable_size);
		$('#mc_enable_size').change(function(){ $('#mc_size_wrap').toggle(this.checked); });
		$('#mc_add_size').click(function(){
			var lbl = $('.mc-size-label').val().trim(); var add = parseFloat($('.mc-size-price').val()||'0');
			if(!lbl) return; MC.sizes.push({label:lbl, add:isNaN(add)?0:add}); $('.mc-size-label').val(''); $('.mc-size-price').val(''); renderSizes();
		});
		// Render flavors list with price
		function renderFlavors(){
			var cont = $('#mc_flavor_list').empty();
			(MC.flavors||[]).forEach(function(f,idx){
				var chip=$('<div class="d-flex align-items-center mb-1"/>');
				chip.append('<div class="col-6">'+$('<div>').text(f.label).html()+'</div>');
				chip.append('<div class="col-4 text-right">'+(parseFloat(f.add||0).toLocaleString())+'</div>');
				var btn=$('<button type="button" class="btn btn-xs btn-default" style="border:1px solid #e07b39;color:#e07b39">Remove</button>');
				btn.click(function(){ MC.flavors.splice(idx,1); renderFlavors(); });
				chip.append($('<div class="col-2 text-right"/>').append(btn));
				cont.append(chip);
			});
		}
		$('#mc_flavor_wrap').html(`
<div class="input-group input-group-sm mb-2">
    <input type="text" id="mc_flavor_input" class="form-control" placeholder="Add a flavor then press Add">
    <input type="number" step="any" id="mc_flavor_price" class="form-control col-3" placeholder="Add-on Price">
    <div class="input-group-append"><button type="button" id="mc_add_flavor" class="btn btn-default" style="border:1px solid #ccc">Add</button></div>
</div>
<div id="mc_flavor_list"></div>
`);
		renderFlavors();
		$('#mc_flavor_wrap').toggle(!!MC.enable_flavors);
		$('#mc_enable_flavors').change(function(){ $('#mc_flavor_wrap').toggle(this.checked); });
		$('#mc_add_flavor').click(function(){ var lbl=$('#mc_flavor_input').val().trim(); var add=parseFloat($('#mc_flavor_price').val()||'0'); if(!lbl) return; MC.flavors.push({label:lbl, add:isNaN(add)?0:add}); $('#mc_flavor_input').val(''); $('#mc_flavor_price').val(''); renderFlavors(); });
		// --- On edit, parse flavors with possible prices ---
		if(Array.isArray(MC.flavors)&&MC.flavors.length&&typeof MC.flavors[0]==='string') MC.flavors=MC.flavors.map(f=>({label:f,add:0}));//backward compat
		renderFlavors();
		// Save listener
		$('#menu-form').submit(function(e){
			e.preventDefault();
			// build config for save
			var cfg = {
				enable_size: $('#mc_enable_size').is(':checked'),
				sizes: MC.sizes,
				enable_sugar: $('#mc_enable_sugar').is(':checked'),
				enable_temp: $('#mc_enable_temp').is(':checked'),
				enable_ice: $('#mc_enable_ice').is(':checked'),
				enable_flavors: $('#mc_enable_flavors').is(':checked'),
				flavors: MC.flavors,
				enable_with_rice: $('#mc_enable_with_rice').is(':checked')
			};
			try {
				var raw = JSON.stringify(cfg);
				$('#mod_config').val(raw);
			} catch(ex) {
				alert('Customization config could not be saved! Please try again.');
				return;
			}
			var _this=$(this);
			$('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_menu",
				data: new FormData(_this[0]),
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				type: 'POST',
				dataType: 'json',
				error:err=>{console.log(err);alert_toast("An error occured",'error');end_loader();},
				success:function(resp){
					if(typeof resp =='object'&&resp.status=='success'){
						alert_toast(resp.msg,'success');
						uni_modal("<i class='fa fa-th-list'></i> Menu Details ","menus/view_menu.php?id="+resp.iid)
						$('#uni_modal').on('hide.bs.modal',function(){location.reload()});
					}else if(resp.status=='failed'&&!!resp.msg){
						var el=$('<div>');el.addClass("alert alert-danger err-msg").text(resp.msg);_this.prepend(el);el.show('slow');$("html, body").scrollTop(0);end_loader()
					}else{
						alert_toast("An error occured",'error');end_loader();console.log(resp)
					}
				}
			});
		});

	})
</script>