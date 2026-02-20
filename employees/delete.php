<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid employee ID.');
}

$stmt = $pdo->prepare("DELETE FROM employees WHERE id = :id");
$stmt->execute([':id' => $id]);

redirectWithMessage('index.php', 'success', 'Employee deleted successfully.');

