<?php
// Start session and include auth check
session_start();
require_once('../includes/auth_check.php'); // Protect page
require_once('../config/database.php');      // Database connection
include('../includes/header.php');

// Ensure host_id and host_name exist in session
$host_id = $_SESSION['host_id'] ?? 0;
$host_name = $_SESSION['host_name'] ?? 'Host';

// Total Events
$stmt = $pdo->prepare("SELECT COUNT(*) as total_events FROM events WHERE host_id = ?");
$stmt->execute([$host_id]);
$total_events = $stmt->fetch(PDO::FETCH_ASSOC)['total_events'] ?? 0;

// Total Registrations
$stmt = $pdo->prepare("
    SELECT COUNT(r.id) as total_registrations 
    FROM registrations r 
    JOIN events e ON r.event_id = e.id 
    WHERE e.host_id = ?
");
$stmt->execute([$host_id]);
$total_registrations = $stmt->fetch(PDO::FETCH_ASSOC)['total_registrations'] ?? 0;

// Active Events (registration still open)
$stmt = $pdo->prepare("
    SELECT COUNT(*) as active_events 
    FROM events 
    WHERE host_id = ? AND reg_end >= CURDATE()
");
$stmt->execute([$host_id]);
$active_events = $stmt->fetch(PDO::FETCH_ASSOC)['active_events'] ?? 0;

// Recent Events (latest 5)
$stmt = $pdo->prepare("
    SELECT * FROM events 
    WHERE host_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$host_id]);
$recent_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/dashboard.css">

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <?php include('../includes/sidebar.php'); ?>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2>Welcome, <?= htmlspecialchars($host_name); ?>!</h2>
            </div>

            <!-- Dashboard Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Events</h5>
                            <h2><?= $total_events ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Registrations</h5>
                            <h2><?= $total_registrations ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Active Events</h5>
                            <h2><?= $active_events ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Events Table -->
            <div class="mt-5">
                <h5>Recent Events</h5>
                <table class="table table-bordered mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_events)): ?>
                            <?php foreach ($recent_events as $event): ?>
                                <tr>
                                    <td><?= htmlspecialchars($event['event_name']); ?></td>
                                    <td><?= htmlspecialchars($event['event_date']); ?></td>
                                    <td>
                                        <?php if ($event['reg_end'] >= date('Y-m-d')): ?>
                                            <span class="badge bg-success">Open</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Closed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/event-registration-management-system/host/view-event.php?id=<?= $event['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                        <a href="/event-registration-management-system/host/registrations.php?event=<?= $event['id']; ?>" class="btn btn-sm btn-secondary">Registrants</a>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No events created yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
