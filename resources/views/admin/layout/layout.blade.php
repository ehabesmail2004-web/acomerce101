<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>AdminLTE 2 | Dashboard</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('admin/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="http://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/dist/css/AdminLTE.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/dist/css/skins/_all-skins.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/iCheck/flat/blue.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/morris/morris.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/jvectormap/jquery-jvectormap-1.2.2.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/datepicker/datepicker3.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/daterangepicker/daterangepicker-bs3.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="skin-blue">
    <div class="wrapper">

      <header class="main-header">
        <a href="{{ route('admin.dashboard') }}" class="logo"><b>Admin</b>M&W</a>
        <nav class="navbar navbar-static-top" role="navigation">
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <li class="dropdown messages-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-envelope-o"></i>
                  <span class="label label-success">4</span>
                </a>
                <ul class="dropdown-menu">
                  <li class="header">You have 4 messages</li>
                  <li>
                    <ul class="menu">
                      <li>
                        <a href="#">
                          <div class="pull-left">
                            <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image"/>
                          </div>
                          <h4>Support Team <small><i class="fa fa-clock-o"></i> 5 mins</small></h4>
                          <p>Why not buy a new awesome theme?</p>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="footer"><a href="#">See All Messages</a></li>
                </ul>
              </li>
              <li class="dropdown notifications-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-bell-o"></i>
                  <span class="label label-warning">10</span>
                </a>
                <ul class="dropdown-menu">
                  <li class="header">You have 10 notifications</li>
                  <li>
                    <ul class="menu">
                      <li><a href="#"><i class="fa fa-users text-aqua"></i> 5 new members joined today</a></li>
                      <li><a href="#"><i class="fa fa-shopping-cart text-green"></i> 25 sales made</a></li>
                      <li><a href="#"><i class="fa fa-user text-red"></i> You changed your username</a></li>
                    </ul>
                  </li>
                  <li class="footer"><a href="#">View all</a></li>
                </ul>
              </li>
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="dist/img/" class="user-image" alt="User Image"/>
                  <span class="hidden-xs">M&W 3D-Clothes</span>
                </a>
                <ul class="dropdown-menu">
                  <li class="user-header">
                    <img src="dist/img/" class="img-circle" alt="User Image" />
                    <p>M&W 3D-Clothes <small>{{ auth()->user()->email }}</small></p>
                  </li>
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="#" class="btn btn-default btn-flat">Profile</a>
                    </div>
                    <div class="pull-right">
                      <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                      </form>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>

      <aside class="main-sidebar">
        <section class="sidebar">
          <div class="user-panel">
            <div class="pull-left image">
              <img src="dist/img/" class="img-circle" alt="User Image" />
            </div>
            <div class="pull-left info">
              <p>M&W 3D-Clothes</p>
              <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
          </div>

          <ul class="sidebar-menu">

            {{-- Categories --}}
            <li class="treeview">
              <a href="#">
                <i class="fa fa-dashboard"></i> <span>Categories</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="{{ route('admin.categories.create') }}"><i class="fa fa-circle-o"></i> Add Categories</a></li>
                <li><a href="{{ route('admin.categories.index') }}"><i class="fa fa-circle-o"></i> All Categories</a></li>
              </ul>
            </li>

            {{-- Products --}}
            <li class="treeview">
              <a href="#">
                <i class="fa fa-shopping-bag"></i> <span>Products</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="{{ route('admin.products.create') }}"><i class="fa fa-circle-o"></i> Add Product</a></li>
                <li><a href="{{ route('admin.products.index') }}"><i class="fa fa-circle-o"></i> All Products</a></li>
              </ul>
            </li>

            {{-- Orders --}}
            <li>
              <a href="{{ route('admin.orders.index') }}">
                <i class="fa fa-shopping-cart"></i> <span>Orders</span>
              </a>
            </li>
{{-- Settings --}}
<li>
    <a href="{{ route('admin.settings') }}">
        <i class="fa fa-cog"></i> <span>Settings</span>
    </a>
</li>
          </ul>
        </section>
      </aside>

      <div class="content-wrapper">
        @yield('content')
      </div>

      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 2.0
        </div>
        <strong>M&W &copy; 2026-2027 <a href="http://almsaeedstudio.com">Almsaeed Studio</a>.</strong> All rights reserved.
      </footer>

    </div>

    <script src="{{ asset('admin/plugins/jQuery/jQuery-2.1.3.min.js')}}"></script>
    <script src="http://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <script>$.widget.bridge('uibutton', $.ui.button);</script>
    <script src="{{ asset('admin/bootstrap/js/bootstrap.min.js')}}" type="text/javascript"></script>
    <script src="http://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="{{ asset('admin/plugins/morris/morris.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/sparkline/jquery.sparkline.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/jvectormap/jquery-jvectormap-world-mill-en.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/knob/jquery.knob.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/daterangepicker/daterangepicker.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/datepicker/bootstrap-datepicker.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/iCheck/icheck.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/plugins/slimScroll/jquery.slimscroll.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('plugins/fastclick/fastclick.min.js') }}"></script>
    <script src="{{ asset('admin/dist/js/app.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/dist/js/pages/dashboard.js')}}" type="text/javascript"></script>
    <script src="{{ asset('admin/dist/js/demo.js')}}" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    <script>
      document.querySelectorAll('.delete-btn').forEach(button => {
          button.addEventListener('click', function (e) {
              const form = this.closest('.delete-form');
              Swal.fire({
                  title: 'Are you sure?',
                  text: "This will be deleted permanently!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#d33',
                  cancelButtonColor: '#6c757d',
                  confirmButtonText: 'Yes, delete it!',
                  reverseButtons: true
              }).then((result) => {
                  if (result.isConfirmed) {
                      form.submit();
                  }
              });
          });
      });
    </script>

  </body>
</html>