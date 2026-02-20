<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid event ID.');
}

// Also delete related schedules to maintain integrity
$stmtSchedules = $pdo->prepare("DELETE FROM schedules WHERE event_id = :id");
$stmtSchedules->execute([':id' => $id]);

$stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
$stmt->execute([':id' => $id]);

redirectWithMessage('index.php', 'success', 'Event deleted successfully.');

