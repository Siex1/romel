<?php 
require_once('./../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `order_list` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_array() as $k => $v){
            if(!is_numeric($k)) $$k = htmlspecialchars_decode($v);
        }
    }
    if(isset($user_id)){
        $user = $conn->query("SELECT username FROM `users` where id= '{$user_id}'");
        if($user->num_rows > 0){
            $processed_by = $user->fetch_array()[0];
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<style>
body { background: #fff; width:300px; margin:auto; font: 13px monospace; }
.receipt-title{font-weight:bold;text-align:center; margin-bottom:6px;}
.receipt-row{display:flex;justify-content:space-between;margin-bottom:4px;}
</style>
</head>
<body>
<div class="receipt-title">Official Receipt</div>
<?php if(isset($id)): ?>
<?php $items = $conn->query("SELECT oi.*, concat(m.code,' - ', m.name) as `item` FROM `order_items` oi inner join `menu_list` m on oi.menu_id = m.id where oi.order_id = '{$id}'"); ?>
<div><div class="receipt-row"><span>Trans#: </span><span><?= $code ?></span></div>
<div class="receipt-row"><span>Date:</span><span><?= date('Y-m-d h:i A', strtotime($date_created ?? '')) ?></span></div>
<div class="receipt-row"><span>Cashier:</span><span><?= $processed_by ?? ''?></span></div></div>
<hr>
<div><b>Items</b></div>
<?php while($row = $items->fetch_assoc()): ?>
<div class="receipt-row"><span><?= $row['item'] ?> x<?= $row['quantity']?></span><span>₱<?= number_format($row['price']*$row['quantity'],2) ?></span></div>
<?php endwhile; ?>
<hr>
<div class="receipt-row"><span>Grand Total:</span><span>₱<?= number_format($total_amount ?? 0,2) ?></span></div>
<div class="receipt-row"><span>Tendered:</span><span>₱<?= number_format($tendered_amount ?? 0,2) ?></span></div>
<div class="receipt-row"><span>Change:</span><span>₱<?= number_format(($tendered_amount ?? 0)-($total_amount ?? 0),2) ?></span></div>
<?php endif; ?>
<div style="text-align:center;margin-top:10px;font-size:12px;">Thank you!</div>
</body>
</html>