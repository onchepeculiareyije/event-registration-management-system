<?php
require_once('../includes/auth_check.php');
include('../config/database.php');
include('../includes/header.php');


$event_id = $_GET['id'] ?? 0;

// Fetch event
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND host_id = ?");
$stmt->execute([$event_id, $_SESSION['host_id']]);
$event = $stmt->fetch();

if (!$event) {
    die("Event not found or you don't have permission.");
}

// Fetch registrants stats
$stmt = $pdo->prepare("SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN gender='Male' THEN 1 ELSE 0 END) AS male,
    SUM(CASE WHEN gender='Female' THEN 1 ELSE 0 END) AS female
    FROM registrants WHERE event_id = ?");
$stmt->execute([$event_id]);
$stats = $stmt->fetch();

// Handle registration end date update
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_end_date = $_POST['reg_end'] ?? $event['reg_end'];
    if ($new_end_date) {
        $stmt = $pdo->prepare("UPDATE events SET reg_end = ? WHERE id = ? AND host_id = ?");
        $stmt->execute([$new_end_date, $event_id, $_SESSION['host_id']]);
        $success = "Registration end date updated successfully!";
        $event['reg_end'] = $new_end_date;
    }
}
?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/dashboard.css">
<link rel="stylesheet" href="/event-registration-management-system/assets/css/event.css">

<div class="dashboard-container">
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <h3 class="mb-3"><?= htmlspecialchars($event['name']) ?> Details</h3>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <!-- Event Info Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <p><strong>Event Date:</strong> <?= $event['event_date'] ?></p>
                <p><strong>Event Time:</strong> <?= $event['event_time'] ?></p>
                <p><strong>Registration Status:</strong>
                    <span class="badge <?= (date('Y-m-d') <= $event['reg_end']) ? 'bg-success' : 'bg-secondary' ?>">
                        <?= (date('Y-m-d') <= $event['reg_end']) ? 'Open' : 'Closed' ?>
                    </span>
                </p>
                <p><strong>Maximum Participants:</strong> <?= $event['max_participants'] ?></p>

                <?php
                    $available_slots = $event['max_participants'] - ($stats['total'] ?? 0);
                ?>
                <p><strong>Available Slots:</strong> <?= max($available_slots, 0) ?></p>

                <p class="mt-3">
                    <strong>Registration Link:</strong><br>
                    <input type="text" class="form-control" value="<?= $event['registration_link'] ?>" readonly>
                </p>

                <a href="my-events.php" class="btn btn-secondary mt-3">Back to My Events</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <h6>Total Registrants</h6>
                        <h2><?= $stats['total'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <h6>Male</h6>
                        <h2><?= $stats['male'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <h6>Female</h6>
                        <h2><?= $stats['female'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Control -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Registration Control</h5>

                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Extend Registration End Date</label>
                            <input type="date" name="reg_end" class="form-control" value="<?= $event['reg_end'] ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Registration Date</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include('../includes/footer.php'); ?>
