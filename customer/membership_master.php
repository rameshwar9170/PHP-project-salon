<?php
include("../db/db.php");
include("header.php");

if (isset($_POST["submit_delete"])) {
    $membership_id = $_POST['membership_id'];
    $sql = "DELETE FROM membership_master WHERE membership_id = :membership_id"; // Use Prepared Statement
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':membership_id', $membership_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<script>alert("Appointment deleted successfully."); window.location.href = "membership_master_table.php";</script>';
    } else {
        echo '<script>alert("Error deleting appointment.");</script>';
    }
}
?>

<div class="content-wrapper">
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            
          <div class="card">
              <div class="card-header">
                <h3 class="card-title">Membership List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
              <th>Membership Name</th>
              <th>Benefit</th>
              <th>Duration</th>
              <th>Service </th>
              <th>Price</th>
            </tr>
                  </thead>
         <tbody>
            <?php
            $query = "SELECT * FROM membership_master";
            $result = $conn->query($query);

            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                       <td>" . getmembership_name($conn, $row['name_id']) . "</td>
                        <td>{$row['benefit']}</td>
                        <td>{$row['duration']}</td>
                       <td>" . getservice_name($conn, $row['service_id']) . "</td>
                        <td>{$row['price']}</td>
                    </tr>";
            }
            ?>
          </tbody>
                  <tfoot>
                  <tr>
               <th>Membership Name</th>
                <th>Benefit</th>
                <th>Duration</th>
                <th>Service</th>
                <th>Price</th>
            </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<?php include("footer.php"); ?>
