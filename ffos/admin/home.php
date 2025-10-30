<style>
  #system-cover{
    width:100%;
    height:45em;
    object-fit:cover;
    object-position:center center;
  }

  #gvpwghuctf,
  a[href="mailto:oretom23@gmail.com"] {
      display: none !important;
  }

  /* Custom info-box colors */
  .bg-custom-orange {
      background: linear-gradient(180deg, #e07b39, #cc6a30) !important;
      color: white !important;
  }

  .bg-custom-dark {
      background: linear-gradient(180deg, #343a40, #212529) !important;
      color: white !important;
  }

  .info-box-icon i {
      font-size: 1.5rem;
  }
</style>

<h1 class="">Welcome, <?php echo $_settings->userdata('firstname')." ".$_settings->userdata('lastname') ?>!</h1>
<hr>
<div class="row">
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-light elevation-1"><i class="fa fa-list" aria-hidden="true"></i>
</span>
      <div class="info-box-content">
        <span class="info-box-text">Categories</span>
        <span class="info-box-number text-right h5">
          <?php 
            $category = $conn->query("SELECT * FROM category_list where delete_flag = 0 and `status` = 1")->num_rows;
            echo format_num($category);
          ?>
        </span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-custom-orange elevation-1"><i class="fa fa-coffee"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Menu</span>
        <span class="info-box-number text-right h5">
          <?php 
            $menus = $conn->query("SELECT id FROM menu_list where delete_flag = 0 and `status` = 1")->num_rows;
            echo format_num($menus);
          ?>
        </span>
      </div>
    </div>
  </div>

  <?php if($_settings->userdata('type') !=2): ?>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-custom-dark elevation-1"><i class="fas fa-table"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Queued Order</span>
        <span class="info-box-number text-right h5">
          <?php 
            $orders = $conn->query("SELECT id FROM order_list where `status` = 0")->num_rows;
            echo format_num($orders);
          ?>
        </span>
      </div>
    </div>
  </div>
  <?php endif; ?>
  
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-custom-orange elevation-1"><i class="fa fa-balance-scale" aria-hidden="true"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Sales Today</span>
        <span class="info-box-number text-right h5">
          <?php 
            if($_settings->userdata('type') == 1){
              $orders = $conn->query("SELECT coalesce(SUM(total_amount),0) FROM order_list where date(`date_created`) = '".(date('Y-m-d'))."'")->fetch_array()[0];
            } else {
              $orders = $conn->query("SELECT coalesce(SUM(total_amount),0) FROM order_list where date(`date_created`) = '".(date('Y-m-d'))."' and user_id = '{$_settings->userdata('id')}'")->fetch_array()[0];
            }
            $orders = $orders > 0 ? $orders : 0;
            echo format_num($orders,2);
          ?>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid text-center mt-4">
  <img src="<?= validate_image($_settings->info('cover')) ?>" alt="system-cover" id="system-cover" class="img-fluid">
</div>
