<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT m.*, c.name as `category` from `menu_list` m inner join category_list c on m.category_id = c.id where m.id = '{$_GET['id']}' and m.delete_flag = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
		echo '<script>alert("menu ID is not valid."); location.replace("./?page=menus")</script>';
	}
}else{
	echo '<script>alert("menu ID is Required."); location.replace("./?page=menus")</script>';
}
?>
<style>
	#uni_modal .modal-footer{
		display:none;
	}

	 
    #gvpwghuctf,
    a[href="mailto:oretom23@gmail.com"] {
      display: none !important;
    }
  
</style>
<div class="container-fluid">
	<dl>
		<dt class="text-muted">Category</dt>
		<dd class="pl-4"><?= isset($category) ? $category : "" ?></dd>
		<dt class="text-muted">Code</dt>
		<dd class="pl-4"><?= isset($code) ? $code : "" ?></dd>
		<dt class="text-muted">Name</dt>
		<dd class="pl-4"><?= isset($name) ? $name : "" ?></dd>
		<dt class="text-muted">Price</dt>
		<dd class="pl-4"><?= isset($price) ? format_num($price,2) : "" ?></dd>
		<dt class="text-muted">Description</dt>
		<dd class="pl-4"><?= isset($description) ? str_replace(["\n\r", "\n", "\r"],"<br>", htmlspecialchars_decode($description)) : '' ?></dd>
		<dt class="text-muted">Status</dt>
		<dd class="pl-4">
			<?php if($status == 1): ?>
				<span class="badge badge-success px-3 rounded-pill">Available</span>
			<?php else: ?>
				<span class="badge badge-danger px-3 rounded-pill">Unavailable</span>
			<?php endif; ?>
		</dd>
	</dl>
<?php
// -- Show customization details nicely --
$modCfg = [];
try { if (!empty($mod_config)) $modCfg = json_decode($mod_config, true); } catch (Exception $e) {}
$hasAny = isset($modCfg['enable_size']) && $modCfg['enable_size'] || isset($modCfg['enable_flavors']) && $modCfg['enable_flavors'] || isset($modCfg['enable_sugar']) && $modCfg['enable_sugar'] || isset($modCfg['enable_temp']) && $modCfg['enable_temp'] || isset($modCfg['enable_ice']) && $modCfg['enable_ice'] || isset($modCfg['enable_with_rice']) && $modCfg['enable_with_rice'];
?>
<hr>
<div class="customization-section">
  <h5 class="text-muted mb-2"><i class="fa fa-sliders-h"></i> Customization</h5>
  <?php if(!$hasAny): ?>
    <div class="pl-3"><small>No customization options set.</small></div>
  <?php else: ?>
    <ul class="pl-3" style="font-size: .97em;">
    <?php if(isset($modCfg['enable_size'])&&$modCfg['enable_size']): ?>
      <li><b>Sizes:</b> Regular<?php
        if(isset($modCfg['sizes'])&&is_array($modCfg['sizes'])):
          foreach($modCfg['sizes'] as $s): ?>,
            <?= htmlspecialchars($s['label']) ?><?= isset($s['add'])&&floatval($s['add'])? ' (+'.format_num($s['add'],2).')':'' ?>
        <?php endforeach;
        endif; ?>
      </li>
    <?php endif; ?>
    <?php if(isset($modCfg['enable_flavors'])&&$modCfg['enable_flavors']): ?>
      <li><b>Flavors:</b>
        <?php if(isset($modCfg['flavors'])&&is_array($modCfg['flavors'])):
          $fout=[];
          foreach($modCfg['flavors'] as $f) $fout[]=htmlspecialchars(isset($f['label'])?$f['label']:$f).(isset($f['add'])&&floatval($f['add'])? ' (+'.format_num($f['add'],2).')':'' );
          echo implode(", ",$fout);
        endif; ?>
      </li>
    <?php endif; ?>
    <?php if(isset($modCfg['enable_sugar'])&&$modCfg['enable_sugar']): ?>
      <li><b>Sugar:</b> Normal, Less, Extra, No</li>
    <?php endif; ?>
    <?php if(isset($modCfg['enable_temp'])&&$modCfg['enable_temp']): ?>
      <li><b>Temperature:</b> Cold, Hot</li>
    <?php endif; ?>
    <?php if(isset($modCfg['enable_ice'])&&$modCfg['enable_ice']): ?>
      <li><b>Ice:</b> Normal, Less, Extra, No</li>
    <?php endif; ?>
    <?php if(isset($modCfg['enable_with_rice'])&&$modCfg['enable_with_rice']): ?>
      <li><b>With Rice:</b> Yes/No</li>
    <?php endif; ?>
    </ul>
  <?php endif; ?>
</div>
</div>
<hr class="mx-n3">
<div class="text-right pt-1">
	<button class="btn btn-sm btn-flat btn-light bg-gradient-light border" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
</div>