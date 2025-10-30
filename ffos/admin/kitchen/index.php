<style>
.order-list{margin:24px 0;}
.kitchen-item{border-bottom:1px solid #eee;margin-bottom:10px;padding-bottom:10px;}
.kitchen-item h5{margin:0 0 7px 0;font-size:1.22em;color:#333;}
.kitchen-product{display:flex;justify-content:space-between;margin-bottom:7px;}
.kitchen-product span{font-size:1em;}
.kitchen-actions{margin-top:18px;text-align:center;}
.kitchen-actions button{background:#e07b39;color:#fff;padding:7px 22px;border:none;border-radius:20px;}
</style>
<div class="container"><h3>Kitchen Queue</h3><div class="order-list">
<?php 
$q = $conn->query("SELECT * FROM `order_list` WHERE status=0 ORDER BY date_created asc");
while($order=$q->fetch_assoc()): ?>
<div class="kitchen-item">
  <h5>Queue #<?= $order['queue'] ?></h5>
  <?php 
    $items = $conn->query("SELECT oi.*, concat(m.code,' - ',m.name) as item from order_items oi join menu_list m on oi.menu_id=m.id where order_id='{$order['id']}'");
    while($row=$items->fetch_assoc()): ?>
    <div class="kitchen-product"><span><?= $row['item'] ?></span><span class="qty">x<?= $row['quantity'] ?></span></div>
  <?php endwhile; ?>
  <div class="kitchen-actions">
    <form method="POST" action="">
      <input type="hidden" name="oid" value="<?= $order['id'] ?>">
      <button type="submit" name="serve">Serve</button>
    </form>
  </div>
</div>
<?php endwhile; ?>
</div></div>
<?php if(isset($_POST['serve'])){
  $oid=(int)$_POST['oid'];
  $conn->query("UPDATE order_list SET status=1 WHERE id='$oid'");
  echo '<script>location.reload();</script>';
} ?>
