<?php include("customer_header.php");
include('db/db.php'); ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->
<!-- Main Content -->
<section class="content">
  <div class="container-fluid">
    <!-- Small Boxes Section -->
    <div class="row">
      <!-- Memberships Box -->
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="small-box bg-info">
          <div class="inner">
            <?php
            $query_memberships = "SELECT COUNT(*) AS total_memberships FROM membership_master";
            $result = $conn->query($query_memberships);
            $data = $result->fetch(PDO::FETCH_ASSOC);
            $total_memberships = $data['total_memberships'];
            ?>
            <h3><?= $total_memberships; ?></h3>
            <p>Memberships</p>
          </div>
          <div class="icon">
            <i class="ion ion-bag"></i>
          </div>
          <a href="customer/membership_master.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Appointments Box -->
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>Book</h3> <!-- Optional: Add a counter here -->
            <p>Take Appointment</p>
          </div>
          <div class="icon">
            <i class="ion ion-stats-bars"></i>
          </div>
          <a href="customer/appointment_master.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>
    <!-- /.row -->
  </div>
</section>

  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include("customer_footer.php"); ?>
