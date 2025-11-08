<?php
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

$username = $_SESSION['username'];
$role = isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salon System</title>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <!-- iCheck -->
    <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- JQVMap -->
    <link rel="stylesheet" href="../plugins/jqvmap/jqvmap.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- AdminLTE Theme -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <!-- Select2 -->
  <link rel="stylesheet" href="../plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <!-- Additional Styles -->
    <style>
        .sidebar-mini.sidebar-collapse .nav-treeview {
            display: none;
        }

        .sidebar-mini.sidebar-collapse .nav-item.menu-open > .nav-treeview {
            display: block !important;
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
                    <a hidden href="profile.php" class="dropdown-item">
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
        <a href="" class="brand-link">
            <img src="../c3logo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">C3 Salon System</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Search Form -->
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
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                     <li class="nav-item" hidden>
                        <a href="attendance_report.php" class="nav-link">
                            <i class="nav-icon fas fa-clipboard-list"></i> Attendance Report 
                        </a>
                    </li>
                    <!-- Employee Section -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Employee
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="employee_master.php" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i> Add Employee
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="employee_master_table.php" class="nav-link">
                                    <i class="far fa-address-book nav-icon"></i> View Employee Table
                                </a>
                            </li>
                        </ul>
                    </li>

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
                                <a href="customer_master.php" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Add Customer</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="customer_master_table.php" class="nav-link">
                                    <i class="far fa-address-book nav-icon"></i>
                                    <p>View Customer Table</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item" hidden>
                        <a href="attendance_master.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Attendance
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        
                    </li>
                    <li class="nav-item">
                        <a href="service_master.php" class="nav-link">
                       <i class="nav-icon fas fa-home"></i>
                       <p>Service</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="membership_master.php" class="nav-link">
                            <i class="nav-icon fas fa-spa"></i> Membership
                        </a>
                    </li>
                   <li class="nav-item">
                        <a href="product_master.php" class="nav-link">
                           <i class="nav-icon fas fa-wine-bottle"></i>

                            <p>Product</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="purchase_quote.php" class="nav-link">
                           <i class="nav-icon fas fa-wine-bottle"></i>
                            <p>Purchase Order</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="stockreports.php" class="nav-link">
                           <i class="nav-icon fas fa-wine-bottle"></i>
                            <p>Stock Report</p>
                        </a>
                    </li>

                    
                     <li class="nav-item">
                        <a href="invoice.php" class="nav-link">
                            <i class="nav-icon fa fa-calendar-check"></i>New Invoice
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="appointment_master.php" class="nav-link">
                            <i class="nav-icon fa fa-calendar-check"></i>Appointment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="invoice_list.php" class="nav-link">
                            <i class="nav-icon fa fa-list"></i>Invoice List
                        </a>
                    </li>

                     <li class="nav-item">
                        <a href="add_expenses.php" class="nav-link">
                            <i class="nav-icon fa fa-rupee-sign"></i>Add Daily Expenses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="showemployeecomission.php" class="nav-link">
                            <i class="nav-icon fa fa-rupee-sign"></i>Comission
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="order_report.php" class="nav-link">
                            <i class="nav-icon fa fa-rupee-sign"></i>Order Report
                        </a>
                    </li>

                     <li class="nav-item" hidden>
                        <a href="subscription_master.php" class="nav-link">
                           <i class="nav-icon fa fa-envelope"></i> Subscription 
                       </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>
