<?php
require_once 'ContactManager.php';
require_once 'WhatsAppService.php';

$contactManager = new ContactManager();
$whatsappService = new WhatsAppService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $result = $contactManager->addContact($_POST['name'], $_POST['phone'], $_POST['birthday']);
                if ($result) {
                    $message = "Contact added successfully!";
                    $messageType = "success";
                } else {
                    $message = "Failed to add contact. Please check the data.";
                    $messageType = "error";
                }
                break;
                
            case 'update':
                $result = $contactManager->updateContact($_POST['id'], $_POST['name'], $_POST['phone'], $_POST['birthday']);
                if ($result) {
                    $message = "Contact updated successfully!";
                    $messageType = "success";
                } else {
                    $message = "Failed to update contact.";
                    $messageType = "error";
                }
                break;
                
            case 'delete':
                $result = $contactManager->deleteContact($_POST['id']);
                if ($result) {
                    $message = "Contact deleted successfully!";
                    $messageType = "success";
                } else {
                    $message = "Failed to delete contact.";
                    $messageType = "error";
                }
                break;
                
            case 'test_message':
                $contact = $contactManager->getContact($_POST['contact_id']);
                if ($contact) {
                    $result = $whatsappService->sendBirthdayMessage($contact);
                    if ($result['success']) {
                        $message = "Test message sent successfully to {$contact['name']}!";
                        $messageType = "success";
                    } else {
                        $message = "Failed to send test message: " . $result['error'];
                        $messageType = "error";
                    }
                }
                break;
        }
    }
}

// Get contacts for display
$contacts = $contactManager->getAllContacts();
$upcomingBirthdays = $contactManager->getUpcomingBirthdays(30);
$todaysBirthdays = $whatsappService->getTodaysBirthdays();

// Get contact for editing if requested
$editContact = null;
if (isset($_GET['edit'])) {
    $editContact = $contactManager->getContact($_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Birthday Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .birthday-card {
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .today-birthday {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 100%);
        }
        .upcoming-birthday {
            border-left-color: #ffc107;
            background: linear-gradient(135deg, #fffbf0 0%, #fff3cd 100%);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-birthday-cake text-primary"></i>
                    WhatsApp Birthday Manager
                </h1>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <h3><?php echo count($contacts); ?></h3>
                        <p class="mb-0">Total Contacts</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <h3><?php echo count($todaysBirthdays); ?></h3>
                        <p class="mb-0">Today's Birthdays</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3><?php echo count($upcomingBirthdays); ?></h3>
                        <p class="mb-0">Upcoming (30 days)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h3>4:30 PM</h3>
                        <p class="mb-0">Daily Check Time</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Add/Edit Contact Form -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-user-plus"></i> <?php echo $editContact ? 'Edit Contact' : 'Add New Contact'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?php echo $editContact ? 'update' : 'add'; ?>">
                            <?php if ($editContact): ?>
                                <input type="hidden" name="id" value="<?php echo $editContact['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required 
                                       value="<?php echo $editContact ? htmlspecialchars($editContact['name']) : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" required 
                                       value="<?php echo $editContact ? htmlspecialchars($editContact['phone']) : ''; ?>"
                                       placeholder="919876543210">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" name="birthday" class="form-control" required 
                                       value="<?php echo $editContact ? $editContact['birthday'] : ''; ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> <?php echo $editContact ? 'Update Contact' : 'Add Contact'; ?>
                            </button>
                            
                            <?php if ($editContact): ?>
                                <a href="index.php" class="btn btn-secondary w-100 mt-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-tools"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="scheduler.php?force=true" class="btn btn-warning w-100 mb-2" target="_blank">
                            <i class="fas fa-play"></i> Run Birthday Check Now
                        </a>
                        <a href="logs/" class="btn btn-info w-100" target="_blank">
                            <i class="fas fa-file-alt"></i> View Logs
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contacts List -->
            <div class="col-md-8">
                <!-- Today's Birthdays -->
                <?php if (!empty($todaysBirthdays)): ?>
                <div class="card mb-3">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-birthday-cake"></i> Today's Birthdays</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($todaysBirthdays as $contact): ?>
                        <div class="birthday-card today-birthday p-3 mb-2 rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($contact['name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($contact['phone']); ?></small>
                                </div>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="test_message">
                                    <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-paper-plane"></i> Send Wish
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- All Contacts -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-users"></i> All Contacts</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($contacts)): ?>
                            <p class="text-muted text-center">No contacts added yet. Add your first contact using the form on the left.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Birthday</th>
                                            <th>Days Until</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($contacts as $contact): ?>
                                        <?php
                                        // Calculate days until birthday
                                        $today = new DateTime();
                                        $birthday = new DateTime($contact['birthday']);
                                        $thisYear = $birthday->setDate($today->format('Y'), $birthday->format('m'), $birthday->format('d'));
                                        if ($thisYear < $today) {
                                            $thisYear->add(new DateInterval('P1Y'));
                                        }
                                        $daysUntil = $today->diff($thisYear)->days;
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                            <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($contact['birthday'])); ?></td>
                                            <td>
                                                <?php if ($daysUntil == 0): ?>
                                                    <span class="badge bg-danger">Today!</span>
                                                <?php elseif ($daysUntil <= 7): ?>
                                                    <span class="badge bg-warning"><?php echo $daysUntil; ?> days</span>
                                                <?php else: ?>
                                                    <?php echo $daysUntil; ?> days
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="?edit=<?php echo $contact['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="action" value="test_message">
                                                    <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
