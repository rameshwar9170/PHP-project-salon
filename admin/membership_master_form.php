<?php
// Include database connection and header
include("../db/db.php");
include("../customer/header.php");

$mobile_number = $_SESSION['mobile_number'];
$full_name = $_SESSION['full_name'];
$role = isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Customer';

try {
    $subscription_id_query = "SHOW TABLE STATUS LIKE 'subscriptions'";
    $subscription_id_result = $conn->query($subscription_id_query)->fetch(PDO::FETCH_ASSOC);
    $next_subscription_id = $subscription_id_result['Auto_increment'];
} catch (Exception $e) {
    echo "Error fetching next subscription ID: " . $e->getMessage();
    exit;
}

try {
    $membership_name_query = "SELECT * FROM membership_name";
    $membership_names = $conn->query($membership_name_query);
} catch (Exception $e) {
    echo "Error fetching membership names: " . $e->getMessage();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membership_id = filter_var($_POST['membership_id'], FILTER_SANITIZE_NUMBER_INT);
    
      $duration = $_POST['duration'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $amount_paid = filter_var($_POST['amount_paid'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    if (!$membership_id || !$start_date || !$amount_paid || !$end_date) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM membership_master WHERE membership_id = :membership_id");
        $stmt->bindParam(':membership_id', $membership_id, PDO::PARAM_INT);
        $stmt->execute();
        $membership = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        echo "Error fetching membership details: " . $e->getMessage();
        exit;
    }

    if ($membership) {
        $benefit = $membership['benefit'];
        $price = $membership['price'];
        $total_amount = $price;
        $balance_amount = $total_amount - $amount_paid;
        $status = (($amount_paid / $total_amount) * 100) . '% Paid';

        try {
            $insert_query = "INSERT INTO subscriptions 
                (mobile_number, membership_id, duration, start_date, end_date, total_amount, amount_paid, balance_amount, status) 
                VALUES (:mobile_number, :membership_id, :duration, :start_date, :end_date, :total_amount, :amount_paid, :balance_amount, :status)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->execute([
                ':mobile_number' => $mobile_number,
                ':membership_id' => $membership_id,
                
                  ':duration' => $duration,
                ':start_date' => $start_date,
                ':end_date' => $end_date,
                ':total_amount' => $total_amount,
                ':amount_paid' => $amount_paid,
                ':balance_amount' => $balance_amount,
                ':status' => $status,
            ]);
            echo "<script>alert('Subscription saved successfully.'); window.location.href='subscription_master.php';</script>";
        } catch (Exception $e) {
            echo "Error saving subscription: " . $e->getMessage();
            exit;
        }
    } else {
        echo "<script>alert('Invalid membership selected.'); window.history.back();</script>";
    }
}
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">


<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="margin-top: 20px;">
                <div class="card-header">
                    <h3 class="card-title">Membership Master</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Subscription ID:</label>
                                <input type="text" name="subscription_id" class="form-control" value="<?php echo $next_subscription_id; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Select Membership:</label>
                                <select id="membership_id" name="membership_id" class="form-control" onchange="fetchDuration()" required>
                                    <option value="">Select Membership</option>
                                    <?php while ($row = $membership_names->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <option value="<?php echo $row['name_id']; ?>"><?php echo $row['membership_name']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Duration:</label>
                                <select id="duration" name="duration" class="form-control" onchange="fetchDetails()" required>
                                    <option value="">Select Duration</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Benefit:</label>
                                <input type="text" id="benefit" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Start Date:</label>
                                <input type="date" id="start_date" name="start_date" class="form-control" required onchange="calculateEndDate()">
                            </div>
                            <div class="col-md-6">
                                <label>End Date:</label>
                                <input type="text" id="end_date" name="end_date" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Total Amount:</label>
                                <input type="text" id="total_amount" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Amount Paid:</label>
                                <input type="number" id="amount_paid" name="amount_paid" class="form-control" required oninput="updateBalanceAndStatus()">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Balance Amount:</label>
                                <input type="text" id="balance_amount" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Status:</label>
                                <div id="status" class="alert alert-info">No payment yet</div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Buy Now</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function fetchDuration() {
    const membershipId = document.getElementById('membership_id').value;
    if (membershipId) {
        fetch('fetch_duration.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `name_id=${membershipId}`
        })
        .then(response => response.json())
        .then(data => {
            const durationField = document.getElementById('duration');
            durationField.innerHTML = '<option value="">Select Duration</option>';

            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.duration;
                option.textContent = `${item.duration}`;
                option.dataset.benefit = item.benefit;
                option.dataset.price = item.price;
                durationField.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching durations:', error));
    }
}

function fetchDetails() {
    const durationOption = document.getElementById('duration').selectedOptions[0];
    if (durationOption) {
        document.getElementById('benefit').value = durationOption.dataset.benefit;
        document.getElementById('total_amount').value = durationOption.dataset.price;
    }
}
function calculateEndDate() { 
    const startDate = document.getElementById('start_date').value; // Get the selected start date
    const duration = document.getElementById('duration').value;   // Get the selected duration
    
    // Check if both start date and duration are provided
    if (startDate && duration) {
        const startDateObj = new Date(startDate); // Convert the start date to a Date object
        let durationInMonths = 0; // Initialize duration in months
        
        // Check the type of duration (year or month) and convert accordingly
        if (duration.toLowerCase().includes('year')) {
            // If the duration contains 'year', extract the number of years and convert to months
            durationInMonths = parseInt(duration) * 12;
        } else if (duration.toLowerCase().includes('month')) {
            // If the duration contains 'month', directly use the number as months
            durationInMonths = parseInt(duration);
        }

        // Add the calculated months to the start date
        startDateObj.setMonth(startDateObj.getMonth() + durationInMonths);

        // Format the updated date as YYYY-MM-DD (ISO format)
        const year = startDateObj.getFullYear();
        const month = startDateObj.getMonth() + 1; // Months are zero-indexed, so add 1
        const day = startDateObj.getDate();

        // Ensure month and day are two digits
        const formattedMonth = month < 10 ? '0' + month : month;
        const formattedDay = day < 10 ? '0' + day : day;

        // Set the calculated end date in the 'end_date' input field
        document.getElementById('end_date').value = `${year}-${formattedMonth}-${formattedDay}`;
    } else {
        // Handle the case where input values are missing
        alert("Please select both the start date and the duration.");
    }
}




function updateBalanceAndStatus() {
    const totalAmount = parseFloat(document.getElementById('total_amount').value) || 0;
    const amountPaid = parseFloat(document.getElementById('amount_paid').value) || 0;
    const balance = totalAmount - amountPaid;
    document.getElementById('balance_amount').value = balance.toFixed(2);

    const statusDiv = document.getElementById('status');
    if (amountPaid === 0) {
        statusDiv.className = 'alert alert-danger';
        statusDiv.textContent = 'No payment yet.';
    } else if (amountPaid < totalAmount) {
        statusDiv.className = 'alert alert-warning';
        statusDiv.textContent = `${((amountPaid / totalAmount) * 100).toFixed(2)}% Paid.`;
    } else {
        statusDiv.className = 'alert alert-success';
        statusDiv.textContent = 'Fully Paid.';
    }
}
</script>


<?php include("../customer/footer.php"); ?>
