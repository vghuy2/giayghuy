 <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../../index3.html" class="brand-link">
      <img src="assets/dist/img/Logo HG Shop.jpg" alt="Vu Gia Huy" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">HG Shop</span>
    </a>
<script src="https://kit.fontawesome.com/f081052a6b.js" crossorigin="anonymous"></script>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="https://scontent.fhan19-1.fna.fbcdn.net/v/t39.30808-6/481502733_691275486643735_5380451181378697979_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=a5f93a&_nc_eui2=AeFSDqxyQ8oHebc2fo6MJRHJ_lJ7a5u85sX-Untrm7zmxVfbgrpohV2Tw5kuObkJ2nvzd92O4UARx9AEis3bOEic&_nc_ohc=teWuQAa0NdAQ7kNvwFWs6-5&_nc_oc=Adl8psD3YM7WLs3ZkkT3GRWELPfW19z66JHzjV2KfpLVdPfZ5JRspFx6lQdUtsjhq40&_nc_zt=23&_nc_ht=scontent.fhan19-1.fna&_nc_gid=p2OIXzMAO9Cs9ZkML6r2wg&oh=00_AfWrLD7GhL1hkb7q6OEnW7IkBCgps_jO5vb9CWhDarSZbw&oe=68A20DE5" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Vu Gia Huy</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
  

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="<?=BASE_URL_ADMIN?>" class="nav-link">
               <i class="fa-solid fa-house"></i>
              <p>
                Trang chủ
              </p>
            </a>
          </li>
          <li class="nav-item">

          <li class="nav-item">
            <a href="<?=BASE_URL_ADMIN .'?act=danh-muc' ?>" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Danh mục sản phẩm
              
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=BASE_URL_ADMIN .'?act=san-pham' ?>" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
               Sản phẩm
              
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=BASE_URL_ADMIN .'?act=don-hang' ?>" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
               Đơn hàng
              </p>
            </a>
          </li>
          <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user"></i>
                <p>Quản lí tài khoản</p>
                <i class="fas fa-angle-left right"></i>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?=BASE_URL_ADMIN .'?act=list-tai-khoan-quan-tri' ?>" class="nav-link">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Tài khoản Admin</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?=BASE_URL_ADMIN .'?act=list-tai-khoan-khach-hang' ?>" class="nav-link">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Tài khoản Khách hàng</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?=BASE_URL_ADMIN .'?act=form-sua-thong-tin-ca-nhan-quan-tri' ?>" class="nav-link">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Tài khoản cá nhân</p>
                  </a>
                </li>
               
              </ul>
           </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  