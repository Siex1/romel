<!-- RESTORED CLASSIC POS PAGE (ORDER/SALES) -->
<style>
/********** Classic (Restored) POS UI ***********/
#pos-container { display:flex; gap:2em; min-height:540px; }
#categories { flex:0 0 190px; border-right:1px solid #eee; background:#faf8f0; padding:1em; }
#menu-items { flex:1 1 350px; padding:1em; background:#fff; }
#orders { flex:0 0 320px;padding:1em;background:#f6f3ea;border-left:1px solid #eee; }
.order-item{display:flex;justify-content:space-between;margin-bottom:10px;font-size:1.1em;}
.order-remove{color:red;cursor:pointer;padding-left:8px;}
</style>
<div id="pos-container">
  <!-- categories -->
  <div id="categories">
    <h5>Categories</h5>
    <?php 
      $categories = $conn->query("SELECT * FROM `category_list` WHERE delete_flag=0 AND status=1 ORDER BY name ASC");
      while($row=$categories->fetch_assoc()):
    ?>
      <button type="button" class="cat_btn" data-id="<?= $row['id'] ?>"> <?= $row['name'] ?> </button> <br>
    <?php endwhile; ?>
  </div>
  <!-- menu -->
  <div id="menu-items">
    <h5>Menu</h5>
    <div id="menu-list">
      <?php 
        $menus = $conn->query("SELECT * FROM `menu_list` WHERE delete_flag=0 AND status=1 ORDER BY name ASC");
        while($row=$menus->fetch_assoc()):
      ?>
        <button class="menu-btn" data-id="<?= $row['id'] ?>" data-price="<?= $row['price'] ?>" style="margin:6px;padding:10px 14px;border-radius:9px;">
          <span><?= $row['code'] ?></span> - <span><?= $row['name'] ?></span>
        </button>
      <?php endwhile; ?>
    </div>
  </div>
  <!-- order cart -->
  <div id="orders">
    <h5>Order Cart</h5>
    <form id="order-form">
      <div id="order-items"></div>
      <div style="margin:12px 0;">
        <b>Total: ₱ <span id="order-total">0.00</span></b>
      </div>
      <div style="margin-bottom:7px;">
        <input type="number" name="tendered" id="tendered" placeholder="Tendered Amount" min="0" step="0.1" style="width:100%;padding:6px 10px;">
      </div>
      <button type="submit" style="width:100%;padding:8px 0;color:#fff;background:#e07b39;border:none;border-radius:19px;font-size:1.1em;">Place Order</button>
    </form>
  </div>
</div>
<script>
var orders = [];
function updateOrders() {
  var list = document.getElementById('order-items');
  list.innerHTML = '';
  var total = 0;
  orders.forEach(function(o,i){
    var item = document.createElement('div');
    item.className = 'order-item';
    item.innerHTML = '<span>' + o.name + ' x'+o.qty+'</span><span>₱ '+(o.price*o.qty).toFixed(2)+` <span class="order-remove" data-i="${i}">&times;</span></span>`;
    list.appendChild(item);
    total += o.price*o.qty;
  });
  document.getElementById('order-total').innerText = total.toFixed(2);
}
document.querySelectorAll('.menu-btn').forEach(function(btn){
  btn.onclick = function(){
    var name = btn.innerText;
    var price = parseFloat(btn.getAttribute('data-price'));
    var found = orders.find(function(o){return o.name==name&&o.price==price;});
    if(found)found.qty++;
    else orders.push({name:name,price:price,qty:1});
    updateOrders();
  };
});
document.getElementById('order-items').onclick = function(e){
  if(e.target.classList.contains('order-remove')){
    orders.splice(+e.target.getAttribute('data-i'),1);updateOrders();
  }
};
document.getElementById('order-form').onsubmit=function(e){e.preventDefault();if(!orders.length){alert('No items.');return;}alert('Order Placed!');orders=[];updateOrders();};
updateOrders();
</script>
<!-- RESTORED CLASSIC END -->

