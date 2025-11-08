<?php
include("../db/db.php");
include("header.php");


function check($DB_con,$mobile_number)
{
  $sql="SELECT * FROM customer_master WHERE mobile_number = '$mobile_number'";
  //echo $sql;
  $STH = $DB_con->query($sql);
  $STH->setFetchMode(PDO::FETCH_ASSOC);
  $row = $STH->fetch();
  if($row)
  {
    return 1;
  }
  else
  {
    return 0;
  }
  
}


if(isset($_POST['submit'])){
  if($_FILES['csv_data']['name'])
  {
    $flag = true;
    $arrFileName = explode('.',$_FILES['csv_data']['name']);
    $hours = 0;
    $mins = 0;
    $seconds = 0;
    if($arrFileName[1] == 'csv')
    {
      $handle = fopen($_FILES['csv_data']['tmp_name'], "r");
      while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) 
      {
        if($flag) { $flag = false; continue; }
       
       if($data[0]!="")
        {
        $add_date = date("Y-m-d");

      //  echo "<br/>New  is :".$datesConvert;
      //  echo "<br/>Add Date  is :".$add_date;
        //$add_date = ;
        $full_name= $data[0];
        $mobile_number= $data[1];
        $gender= $data[2];
        $address= $data[3];
        $city= $data[4];
        
    //   echo "<br/>";
      
       // $add_date=date('y-m-d');
            $check = check($conn,$mobile_number);
            $last_patient_id="";
            if($check=="0")
            {
               $sqlSave = "INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, password, anniversary_date, address, city, add_date) VALUES ('$full_name', '$mobile_number', '', '$gender', '','', '$address', '$city', '$add_date')";
            $STH = $conn->query($sqlSave);
            
            }
         }
      }

      fclose($handle);
      echo "<script type='text/javascript'>alert('CSV Uploaded Successfully...'); window.location.href='upload_csv.php';</script>";
         
    }//window.location = "add_lead_customer.php";
    else
    {
      echo "<script type='text/javascript'>alert('Upload Proper CSV File.'); window.location.href='upload_csv.php';</script>";
    }
  }
  else
  {
    echo "<script type='text/javascript'>alert('Failed To Upload'); window.location.href='upload_csv.php';</script>";
  }
}

?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Upload Customer CSV</h1><br>
            <a href="customer csv.csv" download="customer csv.csv">(Download CSV template Here)</a>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Upload CSV</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	<form action="#" method="POST" autocomplete="off" id="quickForm"  enctype="multipart/form-data">
	
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">
        
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">

              <div class="col-sm-4"  id="">
                    <label >Select File</label>
                      <div class="form-group">
                        <input  type="file" class="form-control" name="csv_data" name="csv_data"   required>
                   </div>
                  </div>
          				
              </div>
              <!-- /.col -->

            <!-- /.row -->
          </div>
            </div>
            <!-- /.card -->

			<div class="col-md-3">
                <div class="form-group" style="margin-left: -5px;">
             <button type="submit" name="submit" id="submit" class="btn btn-block btn-success">Upload CSV</button>
           </div>
         </div>
            <!-- /.row -->
          
         </div>
        
        <!-- /.card -->  
    </div>
      
  
      <!-- /.container-fluid -->
    </section>
   </form>
<?php
include("footer.php");
?>