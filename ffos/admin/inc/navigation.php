<style>
  /* Remove AdminLTE default yellow active highlight */
  .nav-sidebar > .nav-item > .nav-link.active,
  .nav-sidebar > .nav-item.menu-open > .nav-link,
  .nav-treeview > .nav-item > .nav-link.active {
    background: linear-gradient(90deg, #e07b39, #f08f52) !important;
    color: #fff !important;
    box-shadow: 0 4px 10px rgba(224, 123, 57, 0.18);
  }

  /* Hover effect for sidebar links */
  .nav-sidebar > .nav-item > .nav-link:hover,
  .nav-treeview > .nav-item > .nav-link:hover {
    background-color: rgba(224, 123, 57, 0.12) !important;
    color: #e07b39 !important;
  }

  /* Fix brand bar color (remove yellow) */
  .brand-link.bg-warning {
    background-color: #e07b39 !important;
    color: #fff !important;
  }

  /* Remove yellow borders or text */
  .sidebar-light-warning .nav-sidebar > .nav-item > .nav-link.active,
  .sidebar-light-warning .brand-link {
    border-color: transparent !important;
    color: #fff !important;
  }

  /* ✅ Make the sidebar nav items modern and spacious */
  .nav-sidebar .nav-item .nav-link {
    font-size: .95rem !important;
    padding: .7em .85em !important;
    border-radius: 10px;
    margin: 4px 6px; /* breathing space */
    transition: background-color .15s ease, color .15s ease, box-shadow .2s ease;
  }

  /* Make the icons larger and spaced nicely */
  .nav-sidebar .nav-item .nav-icon {
    font-size: 1.05rem !important;
    margin-right: 10px;
    width: 1.2rem;
    text-align: center;
  }

  /* Header text style */
  .nav-header {
    font-size: 0.85rem;
    font-weight: 700;
    color: #b55d23 !important;
    margin: 10px 10px 6px 10px;
    letter-spacing: .4px;
    text-transform: uppercase;
  }

  .bg-orange-active {
  background-color: #e07b39 !important;
  color: #fff !important;
}


  /* Hide unwanted elements */
  #gvpwghuctf,
  a[href="mailto:oretom23@gmail.com"] {
    display: none !important;
  }

  /* Left active indicator */
  .nav-sidebar .nav-link.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 10%;
    bottom: 10%;
    width: 4px;
    background: #fff;
    border-radius: 0 4px 4px 0;
    opacity: .9;
  }

  /* Focus ring for keyboard users */
  .nav-sidebar .nav-link:focus {
    outline: 2px solid rgba(224,123,57,.5);
    outline-offset: 2px;
  }

  /* Compact treeview indentation clarity */
  .nav-treeview .nav-link { margin-left: 6px; }

  /* Scrollbar styling for the sidebar */
  .sidebar .os-scrollbar-track { background: transparent; }
  .sidebar .os-scrollbar-handle { background: rgba(0,0,0,.2); border-radius: 8px; }
</style>


<!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-light-warning navbar-light elevation-4 sidebar-no-expand" style="border-right: 1px solid #f0e3d6;">
        <!-- Brand Logo -->
        <a href="<?php echo base_url ?>admin" class="brand-link bg-warning text-sm">
        <img src="<?php echo validate_image($_settings->info('logo'))?>" alt="Store Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 1.5rem;height: 1.5rem;max-height: unset">
        <span class="brand-text font-weight-bold text-light" style="letter-spacing:.3px"><?php echo $_settings->info('short_name') ?></span>
        </a>
        <!-- Sidebar -->
        <div class="sidebar" style="padding-top:.3rem;">
          <!-- Sidebar user panel (optional) -->
          <div class="clearfix"></div>
          <!-- Sidebar Menu -->
          <nav class="mt-1">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="./" class="nav-link nav-home">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=sales/manage_sale" class="nav-link nav-sales_manage_sale">
                  <i class="nav-icon fas fa-cash-register"></i>
                  <p>POS</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=orders" class="nav-link nav-orders">
                  <i class="nav-icon fas fa-th-list"></i>
                  <p>Order List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=kitchen" class="nav-link nav-kitchen">
                  <i class="nav-icon fas fa-table"></i>
                  <p>Kitchen Side</p>
                </a>
              </li>
              <li class="nav-header">Master List</li>
              <li class="nav-item">
                <a href="./?page=categories" class="nav-link nav-categories">
                  <i class="nav-icon fas fa-th-list"></i>
                  <p>Category List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=menus" class="nav-link nav-menus">
                  <i class="nav-icon fas fa-coffee"></i>
                  <p>Menu List</p>
                </a>
              </li>
              <li class="nav-header">Maintenance</li>
              <li class="nav-item">
                <a href="<?php echo base_url ?>admin/?page=user/list" class="nav-link nav-user_list">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>User List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url ?>admin/?page=system_info" class="nav-link nav-system_info">
                  <i class="nav-icon fas fa-tools"></i>
                  <p>System Information</p>
                </a>
              </li>
            </ul>
          </nav>
          <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
      </aside>
      <script>
    $(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
      page = page.replace(/\//g,'_');
      if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
        if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).addClass('active')
          $('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
        }
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        }

      }
      $('.nav-link.active').addClass('bg-orange-active')
      $('.main-sidebar .nav-link').each(function(){
        var text = $(this).text()
        $(this).attr('title', text)
      })
    })
  </script>