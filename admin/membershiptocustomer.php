<?php
include("../db/db.php");
include("header.php");

$cust_id = $_GET['cust_id'];


if (isset($_GET['delete_membership_submit'])) 
{
    $cust_id = $_GET['cust_id'];
    $adddate = date("Y-m-d");
    $balance = getWalletBalance($conn,$cust_id);

    $sqlSave = "INSERT INTO wallets (cust_id, details, debitcredit, date, amount , balance) 
                VALUES ('$cust_id', 'Deleting Membership', '0', '$adddate', '$balance', '0')";

    $STH = $conn->query($sqlSave);

    echo '<script type="text/javascript">
        window.location.href = "customer_master_table.php";
        </script>';
}

// Insert membership
if (isset($_POST['submit'])) 
{
    $cust_id = $_POST['cust_id'];
    $membership_id = $_POST['membership_id'];
    $price = $_POST['price'];
    $mainPrice = $_POST['mainPrice'];
    
    $startdate = $_POST['startdate'];
    $enddate = $_POST['enddate'];
    $adddate = date("Y-m-d");

    $sqlSave = "INSERT INTO custmembership (cust_id, membership_id, amount, mainprice, startdate, enddate , adddate) 
                VALUES ('$cust_id', '$membership_id', '$price', '$mainPrice', '$startdate', '$enddate', '$adddate')";
    $STH = $conn->query($sqlSave);

    if ($STH) {
        echo '<script type="text/javascript">alert("Membership added successfully.");</script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add membership.");</script>';
    }

    $balance = getWalletBalance($conn,$cust_id);
    $details = "Membership Added ".getmembership_name($conn, $membership_id) ;
    $newbalance = $balance + $price;

    $sqlSave = "INSERT INTO wallets (cust_id, details, debitcredit, date, amount , balance) 
                VALUES ('$cust_id', '$details', '1', '$adddate', '$price', '$newbalance')";
    $STH = $conn->query($sqlSave);


}


$sqlRetrive="SELECT * from customer_master WHERE  id = '".$cust_id."'";
$STHRetrive = $conn->query($sqlRetrive);
$STHRetrive->setFetchMode(PDO::FETCH_ASSOC);
$rowMembers = $STHRetrive->fetch();


?>

<script src="css/select2.min.css"></script>
<script src="js/select2.min.js"></script>
<!-- Membership Registration Form -->
<div class="content-wrapper">
    <div class="container-fluid" style="margin-top: 10px;">
     <div class="d-flex justify-content-end" style="margin-bottom: 10px;">
        <a hidden href="membership_name.php" class="btn btn-primary">Customer Membership Name</a>
    </div>
     <a align="right" href="membershiptocustomer.php?cust_id=<?php echo $cust_id; ?>&delete_membership_submit=1" class="btn btn-danger">Delete Current Membership</a>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Customer Membership Name Subscriptions</h3>
            </div>
            <div class="card-header">
                <h3 class="card-title">Wallet Balance is : <b style="color: red;">Rs. <?php echo number_format(getWalletBalance($conn,$cust_id));?></b></h3>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <div class="form-group row mb-3">
                        <label for="membership_name" class="col-sm-2 col-form-label">Customer Name</label>
                        <div class="col-sm-9">
                            <input hidden type="text" class="form-control" name="cust_id" id="cust_id" value="<?php echo $rowMembers['id'] ?? ''; ?>"  required />
                            <input readonly type="text" class="form-control" name="full_name" id="full_name" value="<?php echo $rowMembers['full_name'] ?? ''; ?>"  required /> 
                        </div>
                    </div>

                  
                    <div class="form-group row mb-3">
                        <label for="services" class="col-sm-2 col-form-label">Membership List</label>
                        <div class="col-sm-9">
                            <select name="membership_id" required class="form-control" id="membership_id" onchange="onchangeMembershipList()" >
                                <option value="">Select Membership Plan</option>
                                <?php
                                $sql = "SELECT * FROM membership_master";
                                $result = $conn->query($sql);
                                while ($row = $result->fetch()) {
                                    echo "<option value='" . $row['membership_id'] . "'>" . $row['membership_name'] . " - " . $row['benefit'] . " - days" . $row['duration'] . " - Rs." . $row['mainPrice'] . " </option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <script type="text/javascript">
                        function onchangeMembershipList()
                        {
                              var membership_id=document.getElementById("membership_id").value;
                             // alert(membership_id);
                              var xhttp = new XMLHttpRequest();
                              xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                  //alert(this.responseText);
                                  const myArray = this.responseText.split("-");
                                  document.getElementById("durations").value = myArray[0];
                                  document.getElementById("price").value = myArray[1];
                                  document.getElementById("mainPrice").value = myArray[2];
                                  onchangeDate();

                                //  document.getElementById("staff_id").innerHTML = this.responseText;
                                }
                                };
                              var plinks="getInfo.php?getdataOfMembership=1&membership_id="+membership_id;
                             // alert(plinks);
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                        }

                    </script>

                    <div class="form-group row mb-3">
                        <label for="price" class="col-sm-2 col-form-label">Membership Price</label>
                        <div class="col-sm-2">
                            <input readonly type="number" class="form-control" name="mainPrice" id="mainPrice" value="0" placeholder="" required />
                        </div>
                         <label for="price" class="col-sm-2 col-form-label">Wallet Price</label>
                        <div class="col-sm-2">
                            <input readonly type="number" class="form-control" name="price" id="price" value="0" placeholder="Enter Price" required />
                        </div>
                        <label for="price" class="col-sm-2 col-form-label">Duration In Days</label>
                        <div class="col-sm-1">
                            <input readonly type="number" class="form-control" name="durations" id="durations" placeholder="Enter Price" required value="0" />
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="price" class="col-sm-2 col-form-label">Start Date</label>
                        <div class="col-sm-3">
                            <input type="date" class="form-control" name="startdate" id="startdate" value="<?php echo date("Y-m-d");?>" placeholder="Enter Price" required onchange="onchangeDate();" />
                        </div>
                        <label for="price" class="col-sm-3 col-form-label">End Date</label>
                        <div class="col-sm-3">
                            <input readonly type="date" class="form-control" name="enddate" id="enddate" placeholder="Enter Price" required value="<?php echo date("Y-m-d");?>"/>
                        </div>
                    </div>

                    <script type="text/javascript">
                        function onchangeDate()
                        {
                            var startdate = document.getElementById("startdate").value;
                            document.getElementById("enddate").value = startdate;
                            var durations = document.getElementById("durations").value;
                            document.getElementById("enddate").stepUp(durations);

                           // document.getElementById("enddate").value = date;
                        }
                    </script>

                    <div class="form-group row justify-content-end">
                        <div class="col-sm-6" align="left">
                            <button type="submit" name="submit" class="btn btn-primary">Submit Membership Subscription</button>
                        </div>
                       
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Membership Master Table -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Customer Wallet History</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th>Details</th>
                                        <th>Debit/Credit</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    
                                    $sqlGetCust = "SELECT * FROM wallets WHERE cust_id = '".$cust_id."' order by walletid desc";
                                   //echo $sqlGetCust;
                                   // $sqlGetCust = "SELECT * FROM membership_master";
                                    $result = $conn->query($sqlGetCust);
                                    while ($rowCustInfo = $result->fetch(PDO::FETCH_ASSOC)) 
                                    {
                                        $creditdebit="Credit";
                                        if ($rowCustInfo['debitcredit']=='1') 
                                        {
                                           $creditdebit="Debit";
                                        }
                                            echo "<tr>
                                                    <td>".$rowCustInfo['details']."</td>
                                                    <td>".$creditdebit."</td>
                                                    <td>".$rowCustInfo['date']."</td>
                                                    <td>".$rowCustInfo['amount']."</td>
                                                    <td>".$rowCustInfo['balance']."</td>
                                                </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</div>

<?php include("footer.php"); ?>
