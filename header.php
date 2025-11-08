<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch the logged-in user's details
$username = $_SESSION['username'];
$role = isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User'; // Default role to 'User' if not set
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salon System</title>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=health_and_beauty" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Additional Plugins -->
    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <style>
        /* Ensure the treeview is visible in mobile view */
        .sidebar-mini.sidebar-collapse .nav-treeview {
            display: none; /* Hide by default */
        }

        .sidebar-mini.sidebar-collapse .nav-item.menu-open > .nav-treeview {
            display: block !important; /* Show if the parent menu is open */
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

   

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="dashboard.php" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">Contact</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <!-- Profile Dropdown Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-expanded="false">
                    <i class="fas fa-user"></i>
                    <span class="ml-1"><?= ucfirst($username); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="profile.php" class="dropdown-item">
                        <i class="fas fa-user-circle mr-2"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="dashboard.php" class="brand-link">
            <img src="dist/img/salon1.png" alt="Salon Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">Salon System</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- SidebarSearch Form -->
            <div class="form-inline">
                <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Dashboard -->
                    <li class="nav-item menu-open">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                     <li class="nav-item">
    <a href="admin/attendance_report.php" class="nav-link">
        <i class="nav-icon fas fa-clipboard-list"></i> Attendance Report 
    </a>
</li>
                    <!-- Employee Section -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Employee
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="admin/employee_master.php" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Add Employee</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="admin/employee_master_table.php" class="nav-link">
                                    <i class="far fa-address-book nav-icon"></i>
                                    <p>View Employee Table</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Customer Section -->
                   
                     <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user-friends"></i>
                            <p>
                                Customer
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="admin/customer_master.php" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Add Customer</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="admin/customer_master_table.php" class="nav-link">
                                    <i class="far fa-address-book nav-icon"></i>
                                    <p>View Customer Table</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                      <li class="nav-item">
                        <a href="admin/attendance_master.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Attendance
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        
                    </li>
                    <li class="nav-item">
                        <a href="admin/service_master.php" class="nav-link">
                            <i class="material-symbols-outlined nav-icon">health_and_beauty</i> 
                            <p>Service</p>
                        </a>
                    </li>
                    <!-- Membership Section -->
                    <li class="nav-item">
                        <a href="admin/membership_master.php" class="nav-link">
                              <i class="nav-icon fas fa-spa"></i>
                            <p>Membership</p>
                        </a>
                    </li>

                    <!-- Services Section -->
                    <li class="nav-item">
                        <a href="admin/product_master.php" class="nav-link">
                            <i class="nav-icon fas fa-wine-bottle"></i>
                            <p>Product</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin/appointment_master.php" class="nav-link">
                            <i class="nav-icon fa fa-calendar-check"></i>
                            Appointment
                        </a>
                    </li>
                    <li class="nav-item" hidden>
                        <a href="admin/subscription_master.php" class="nav-link">
                           <i class="nav-icon fa fa-envelope"></i> 
                           Subscription 
                       </a>
                    </li>
                </ul>
            </nav>
        </div>
        <!-- /.sidebar -->
    </aside>


