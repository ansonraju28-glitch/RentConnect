<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Admin</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="adminstyle/img/kaiadmin/tenantologo.jpg"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="adminstyle/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["adminstyle/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="adminstyle/css/bootstrap.min.css" />
    <link rel="stylesheet" href="adminstyle/css/plugins.min.css" />
    <link rel="stylesheet" href="adminstyle/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="adminstyle/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img
                src="adminstyle/img/kaiadmin/tenantologo.jpg"
                alt="navbar brand"
                class="navbar-brand"
                height="70"
                width="180"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          
          <div class="sidebar-content">
          <ul class="nav nav-secondary">
          <li class="nav-item active">
                <a

                  href="#dashboard"
                  class="collapsed"
                  aria-expanded="false"
                >
                <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                  <span class="caret"></span>
                </a>
                </li>
                <div>
                  <ul class="nav nav-collapse">
                    <li class="nav-item active">
                    <a data-bs-toggle="collapse" href="#sidebarLayouts">
                  <i class="fas fa-th-list"></i>
                  <p>Owner</p>
                  <span class="jo"></span>
                </a>
                <div class="collapse" id="sidebarLayouts">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="Admin_Home.php?page=Pending">
                        <span class="sub-item">Pending</span>
                      </a>
                    </li>
                    <li>
                      <a href="Admin_Home.php?page=Approve">
                        <span class="sub-item">Approved</span>
                      </a>
                    </li>
                  </ul>
                </div>
                    </li>
                  </ul>
                </div>
                <div>
                  <ul class="nav nav-collapse">
                    <li class="nav-item active">
                    <a data-bs-toggle="collapse" href="#sidebarLayouts">
                  <i class="fas fa-th-list"></i>
                  <p>House</p>
                  <span class="jo"></span>
                </a>
                <div class="collapse" id="sidebarLayouts">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="Admin_Home.php?page=viewhouse">
                        <span class="sub-item">View House</span>
                      </a>
                    </li>
                    <li>
                      <a href="Admin_Home.php?page=viewbook">
                        <span class="sub-item">View Booking</span>
                      </a>
                    </li>
                   <!-- <li>
                      <a href="Admin_Home.php?page=Approve">
                        <span class="sub-item">Approved</span>
                      </a>
                    </li>-->
                  </ul>
                </div>
                    </li>
                  </ul>
                </div>
          </div>
        </div>
    </ul>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="adminstyle/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <!--<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">-->
            <div class="container-fluid">
                <div class="input-group">
                  <div class="input-group-prepend">
                  </div>
                </div>

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="adminstyle/img/pin1.jpg"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold">Admin</span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="adminstyle/img/profile.jpg"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
                          <div class="u-text">
                            <h4>Admin</h4>
                            <p class="text-muted">tenanto1980@gmail.com</p>

                          </div>
                        </div>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>
        <div class="container">
              <?php if(isset($_GET['page'])){

$page=$_GET['page'];

switch($page){

  case 'Pending':
  include('Admin_ApproveOwner.php');
    break;
    case 'Approve':
      include('Admin_ApprovedOwner.php');
        break;
        case 'viewhouse':
          include('Admin_OwnerHouse.php');
            break;
            case 'viewbook':
              include('Admin_OwnerHouseBook.php');
                break;
    default:
    include('connection.php');
      break;
}

}else{
include('connection.php');
}?>
        </div>

        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="http://www.themekita.com">
                    ThemeKita
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Help </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Licenses </a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              2024, made with <i class="fa fa-heart heart text-danger"></i> by
              <a href="http://www.themekita.com">ThemeKita</a>
            </div>
            <div>
              Distributed by
              <a target="_blank" href="https://themewagon.com/">ThemeWagon</a>.
            </div>
          </div>
        </footer>
      </div>

    </div>
    <!--   Core JS Files   -->
    <script src="adminstyle/js/core/jquery-3.7.1.min.js"></script>
    <script src="adminstyle/js/core/popper.min.js"></script>
    <script src="adminstyle/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="adminstyle/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="adminstyle/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="adminstyle/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="adminstyle/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="adminstyle/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify 
    <script src="adminstyle/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script> -->

    <!-- jQuery Vector Maps -->
    <script src="adminstyle/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="adminstyle/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="adminstyle/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="adminstyle/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="adminstyle/js/setting-demo.js"></script>
    <script src="adminstyle/js/demo.js"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
  </body>
</html>
