<?php
require_once('../includes/auth_check.php');// Protect page
include('../includes/header.php');
include('../config/database.php');

$host_id = $_SESSION['host_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize inputs
    $event_name = isset($_POST['event_name']) ? trim($_POST['event_name']) : '';
    $event_date = isset($_POST['event_date']) ? $_POST['event_date'] : '';
    $event_time = isset($_POST['event_time']) ? $_POST['event_time'] : '';
    $max_participant = isset($_POST['max_participant']) ? (int)$_POST['max_participant'] : 0;
    $reg_start = isset($_POST['reg_start']) ? $_POST['reg_start'] : '';
    $reg_end = isset($_POST['reg_end']) ? $_POST['reg_end'] : '';

    // Validate inputs
    if (!$event_name || !$event_date || !$event_time || !$max_participant || !$reg_start || !$reg_end) {
        $error = "All fields are required.";
    } else {
        // Generate unique registration link token
        $token = bin2hex(random_bytes(8)); // 16 characters
        $registration_link = "http://localhost/event-registration-management-system/auth/register.php?token=$token";

        // Insert event into database
        $stmt = $pdo->prepare("INSERT INTO events (host_id, event_name, event_date, event_time, max_participant, reg_start, reg_end, registration_link, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$host_id, $event_name, $event_date, $event_time, $max_participant, $reg_start, $reg_end, $token]);

        $success = "Event created successfully! Registration Link: <a href='$token' target='_blank'>$token</a>";
    }
}
?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/dashboard.css">
<link rel="stylesheet" href="/event-registration-management-system/assets/css/event.css">

<div class="dashboard-container">
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <h3 class="mb-4">Create New Event</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Event Name</label>
                        <input type="text" name="event_name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event Date</label>
                            <input type="date" name="event_date" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event Time</label>
                            <input type="time" name="event_time" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Maximum Participants</label>
                        <input type="number" name="max_participant" class="form-control" min="1" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration Start Date</label>
                            <input type="date" name="reg_start" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration End Date</label>
                            <input type="date" name="reg_end" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Event</button>
                    <a href="/event-registration-management-system/host/index.php" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
