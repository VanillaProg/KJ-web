<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if (currentUserRole() !== 'employee') {
    header('HTTP/1.1 403 Forbidden');
    echo 'Access denied.';
    exit;
}

$userEmail = $_SESSION['user_email'] ?? null;
if (!$userEmail) {
    // Load from DB to ensure email is available
    $stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = :id");
    $stmtUser->execute([':id' => $_SESSION['user_id']]);
    $u = $stmtUser->fetch();
    $userEmail = $u['email'] ?? null;
    $_SESSION['user_email'] = $userEmail;
}

// Find employee record for this user by matching email
$empStmt = $pdo->prepare("SELECT * FROM employees WHERE email = :email LIMIT 1");
$empStmt->execute([':email' => $userEmail]);
$employee = $empStmt->fetch();

if (!$employee) {
    $assignedEvents = [];
} else {
    $empId = $employee['id'];
    $stmt = $pdo->prepare("
        SELECT e.*, s.start_time, s.end_time, c.name AS client_name
        FROM schedules s
        INNER JOIN events e ON s.event_id = e.id
        LEFT JOIN clients c ON e.client_id = c.id
        WHERE s.employee_id = :emp_id
        ORDER BY e.date ASC, e.time ASC
    ");
    $stmt->execute([':emp_id' => $empId]);
    $assignedEvents = $stmt->fetchAll();
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Protocol Staff</span>
        </div>
        <nav class="sidebar-nav">
            <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="my_events.php" class="active"><i class="fa-solid fa-calendar-check"></i> My Events</a>
            <a href="my_schedule.php"><i class="fa-solid fa-clock"></i> My Schedule</a>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (employee)</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>My Assigned Events</h1>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Client</th>
                        <th>Shift</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($assignedEvents)): ?>
                        <tr><td colspan="8" class="text-center">No events assigned yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($assignedEvents as $e): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($e['title']); ?></td>
                                <td><?php echo htmlspecialchars($e['type']); ?></td>
                                <td><?php echo htmlspecialchars($e['date']); ?></td>
                                <td><?php echo htmlspecialchars($e['time']); ?></td>
                                <td><?php echo htmlspecialchars($e['location']); ?></td>
                                <td><?php echo htmlspecialchars($e['client_name'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($e['start_time'] . ' - ' . $e['end_time']); ?></td>
                                <td><?php echo htmlspecialchars($e['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

