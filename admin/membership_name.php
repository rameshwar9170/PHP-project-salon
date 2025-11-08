
<?php
include("../db/db.php");
include("header.php");

if(isset($_POST["submit_delete"]))
{
  $name_id = $_POST['name_id'];
  $sql_update_field="DELETE FROM membership_name WHERE name_id='$name_id'";
  $update = $conn->query($sql_update_field);
  //echo '<script type="text/javascript"> alert("cataid-'.$cataid.' Deleted Successfully"); </script>';

   echo '<script type="text/javascript">alert(" deleted successfully.");
             
              </script>';
}

if(isset($_POST["UpdateCompanyData"]))
{
  $name_id   = $_POST['name_id'];
  $membership_name = $_POST['membership_name'];
  $sql_save="UPDATE membership_name SET membership_name='$membership_name' WHERE name_id = $name_id";
  
  $save = $conn->query($sql_save);
  //echo '<script type="text/javascript"> alert("Updated Successfully"); </script>';
  echo '<script type="text/javascript">alert(" updated successfully.");
             
              </script>';
  
}

if(isset($_POST["submit_edit"]))
{
  $name_id = $_POST['name_id'];
  //echo '<script type="text/javascript"> alert("Update Data Now '.$cataid.'"); </script>';

  echo '<script type="text/javascript">alert(" edited successfully.");
             
              </script>';
}

if(isset($_POST['submit']))
{

  $membership_name = $_POST['membership_name'];
  $add_date = date("Y-m-d H:i:s");
  $sql="SELECT * from membership_name WHERE membership_name='$membership_name'";
  $STH = $conn->query($sql);
  $STH->setFetchMode(PDO::FETCH_ASSOC);
  $row = $STH->fetch();

  if ($row>0) 
  {
    
    echo '<script type="text/javascript">alert("it is already Exists .");
             
              </script>';
  }

  else
      {  
       $sqlSave="INSERT INTO `membership_name` SET membership_name='$membership_name'";
      $STH =$conn->query($sqlSave);


      echo '<script type="text/javascript">alert(" added successfully.");
              </script>';
      }
}
?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Membership Name Master</h1>
          </div><!-- /.col -->
          
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
  <section class="content">
 <div class="row">
   <div class="col-md-9">
     <div class="card">
            <!-- /.card-header -->
       <div class="card-body">
    <form class="form-horizontal" action="#" method="POST" enctype="multipart/form-data" id="myForm">
      <?php
        if(isset($_POST["submit_edit"]))
        {
        $sql_gel_all="SELECT * FROM `membership_name` WHERE `name_id`=$name_id";
        //echo $sql_Qry;
        $STHAll = $conn->query($sql_gel_all);
        # setting the fetch mode
        $STHAll->setFetchMode(PDO::FETCH_ASSOC);
        $rowAll = $STHAll->fetch();
        }
      ?>

      <div class="form-group">
            <div class="row">
           <label for="inputPassword3" class="col-md-3 control-label">Name ID:</label>
            <div class="col-md-4">
            <input type="text" required readonly class="form-control" id="name_id" name="name_id" placeholder="dpt_id" value='<?php
            if(isset($_POST["submit_edit"]))
            {
              echo $comp="".$name_id;
            }
            else
            {
              $sql_Qry="SELECT MAX(`name_id`) FROM `membership_name`";
              //echo $sql_Qry;
              $STH = $conn->query($sql_Qry);
              # setting the fetch mode
              $STH->setFetchMode(PDO::FETCH_ASSOC);
              $row = $STH->fetch();
              $comp="";
              if($row['MAX(`name_id`)']=="")
              {
                $comp="1";
              }
              else
              {
                $comp="".($row['MAX(`name_id`)']+1);
              }
              echo $comp;
            }
            ?>'>
            </div>
          </div>
        </div>
        <div class="form-group">
            <div class="row">
            <label for="inputPassword3" class="col-md-3 control-label">Membership Name:</label>
            <div class="col-md-4">
            <input type="text" required class="form-control" id="membership_name" name="membership_name" placeholder="name"  value='<?php if(isset($_POST["submit_edit"])){ echo $rowAll['membership_name']; }?>'>
            </div>
          </div>
           </div>
          <?php 
        if(isset($_POST["submit_edit"]))
        { 
          echo "<button type='submit' name='UpdateCompanyData' class='btn btn-info'>Update</button>";
        }
        else
        {
          echo "<button type='submit' name='submit' class='btn btn-info'>Submit</button>";
        }
        
        ?>
          
        </form>
      </div>
    </div>
  </div>
</div>
</section>

<script>
      const form = document.getElementById('myForm');
      const nameInput = document.getElementById('membership_name');

    

      nameInput.addEventListener('keypress', (e) => {
        if (e.key.match(/[0-9]/)) {
          e.preventDefault();
           alert('Category Name should only contain letters');
        }
      });
    </script>

<!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-12">
            <!-- general form elements -->
            <!-- /.card -->

          <div class="card">
            <div class="card-header">
             
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Name ID </th>
                  <th>Membership Name</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                 <?php
              $sql="SELECT * from membership_name ORDER BY name_id desc";
              $STH = $conn->query($sql);
              $STH->setFetchMode(PDO::FETCH_ASSOC);
              while($row = $STH->fetch())
              {
                ?>

                <tr>
                  <form action='#' method='POST'>
                  <td><input type='text' hidden name='name_id' id='name_id' value='<?php echo $row['name_id'];?>'><?php echo $row['name_id'];?></td>
                  <td><?php echo $row['membership_name'];?></td>
                  <td><button type="submit" class="btn btn-primary" id="submit_edit" name="submit_edit">Edit</button>&nbsp; &nbsp;<button type="submit" class="btn btn-danger" id="submit_delete" name="submit_delete">Delete</button></td>

                 </form>
                </tr>
                <?php

                }
              ?>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
  </div>
</div>
</section>
</div>
<?php
include("footer.php");
?>