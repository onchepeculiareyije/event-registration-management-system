<?php
require_once('../includes/auth_check.php'); // Protect page
include('../includes/header.php');
include('../config/database.php');

// Ensure $pdo exists
if (!isset($pdo)) {
    die("Database connection not found.");
}

// Ensure host is logged in
$host_id = $_SESSION['host_id'] ?? null;
if (!$host_id) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch events created by this host
try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE host_id = ? ORDER BY event_date DESC");
    $stmt->execute([$host_id]);
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Event Name</th>
                    <th>Event Date</th>
                    <th>Registration Status</th>
                    <th>Slots</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $index => $event): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($event['name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($event['event_date'] ?? 'N/A') ?></td>
                            <td>
                                <?php
                                    $reg_end = $event['reg_end'] ?? null;
                                    if ($reg_end && date('Y-m-d') <= $reg_end) {
                                        $status = 'Open';
                                        $badge = 'bg-success';
                                    } else {
                                        $status = 'Closed';
                                        $badge = 'bg-secondary';
                                    }
                                ?>
                                <span class="badge <?= $badge ?>"><?= $status ?></span>
                            </td>
                            <td><?= htmlspecialchars($event['max_participants'] ?? 0) ?></td>
                            <td>
                                <a href="/event-registration-management-system/host/view-events.php?id=<?= $event['id'] ?? 0 ?>" class="btn btn-sm btn-primary">View</a>
                                <a href="/event-registration-management-system/host/registrations.php?event=<?= $event['id'] ?? 0 ?>" class="btn btn-sm btn-secondary">Registrants</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No events created yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
