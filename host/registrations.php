<?php
require_once('../includes/auth_check.php');
include('../includes/header.php');
include('../config/database.php');

$event_id = $_GET['event'] ?? 0;

// Fetch event name
$stmt = $pdo->prepare("SELECT event_name FROM events WHERE id = ? AND host_id = ?");
$stmt->execute([$event_name, $_SESSION['host_id']]);
$event = $stmt->fetch();

if(!$event){
    die("Event not found or you don't have permission.");
}

// Fetch registrants
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE event_id = ? ORDER BY created_at DESC");
$stmt->execute([$event_id]);
$registrations = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h3 class="mb-4">Registration for <?= htmlspecialchars($event['event_id']) ?></h3>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Expectations</th>
            </tr>
        </thead>
        <tbody>
            <?php if($registrations): ?>
                <?php foreach($registrations as $index => $reg): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($reg['full_name']) ?></td>
                        <td><?= htmlspecialchars($reg['email']) ?></td>
                        <td><?= htmlspecialchars($reg['gender']) ?></td>
                        <td><?= htmlspecialchars($reg['phone']) ?></td>
                        <td><?= htmlspecialchars($reg['location']) ?></td>
                        <td><?= htmlspecialchars($reg['expectations']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No registrants yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="view-event.php?event=<?= $event_id ?>" class="btn btn-secondary mt-3">Back to Event Details</a>
</div>
