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
    $stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = :id");
    $stmtUser->execute([':id' => $_SESSION['user_id']]);
    $u = $stmtUser->fetch();
    $userEmail = $u['email'] ?? null;
    $_SESSION['user_email'] = $userEmail;
}

$empStmt = $pdo->prepare("SELECT * FROM employees WHERE email = :email LIMIT 1");
$empStmt->execute([':email' => $userEmail]);
$employee = $empStmt->fetch();

if (!$employee) {
    $schedules = [];
} else {
    $empId = $employee['id'];
    $stmt = $pdo->prepare("
        SELECT s.*, e.title AS event_title, e.date AS event_date, e.time AS event_time, e.location
        FROM schedules s
        INNER JOIN events e ON s.event_id = e.id
        WHERE s.employee_id = :emp_id
        ORDER BY s.start_time ASC
    ");
    $stmt->execute([':emp_id' => $empId]);
    $schedules = $stmt->fetchAll();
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
            <a href="my_events.php"><i class="fa-solid fa-calendar-check"></i> My Events</a>
            <a href="my_schedule.php" class="active"><i class="fa-solid fa-clock"></i> My Schedule</a>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (employee)</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>My Schedule</h1>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Event Time</th>
                        <th>Location</th>
                        <th>Start</th>
                        <th>End</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr><td colspan="6" class="text-center">No schedule assigned yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['event_title']); ?></td>
                                <td><?php echo htmlspecialchars($s['event_date']); ?></td>
                                <td><?php echo htmlspecialchars($s['event_time']); ?></td>
                                <td><?php echo htmlspecialchars($s['location']); ?></td>
                                <td><?php echo htmlspecialchars($s['start_time']); ?></td>
                                <td><?php echo htmlspecialchars($s['end_time']); ?></td>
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

