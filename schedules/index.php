<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$stmt = $pdo->query("
    SELECT s.*, e.title AS event_title, e.date AS event_date, e.time AS event_time,
           emp.name AS employee_name
    FROM schedules s
    LEFT JOIN events e ON s.event_id = e.id
    LEFT JOIN employees emp ON s.employee_id = emp.id
    ORDER BY e.date DESC, e.time DESC, s.start_time ASC
");
$schedules = $stmt->fetchAll();
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Protocol Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="../bookings/index.php"><i class="fa-solid fa-book"></i> Bookings</a>
            <a href="../clients/index.php"><i class="fa-solid fa-user-group"></i> Clients</a>
            <a href="../employees/index.php"><i class="fa-solid fa-users"></i> Employees</a>
            <a href="../events/index.php"><i class="fa-solid fa-calendar-check"></i> Events</a>
            <a href="index.php" class="active"><i class="fa-solid fa-clock"></i> Schedules</a>
            <a href="../admin/calendar.php"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (admin)</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Schedules</h1>
            <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Assign Schedule</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Event</th>
                        <th>Employee</th>
                        <th>Event Date</th>
                        <th>Event Time</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$schedules): ?>
                        <tr><td colspan="7" class="text-center">No schedules found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['event_title'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($s['employee_name'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($s['event_date']); ?></td>
                                <td><?php echo htmlspecialchars($s['event_time']); ?></td>
                                <td><?php echo htmlspecialchars($s['start_time']); ?></td>
                                <td><?php echo htmlspecialchars($s['end_time']); ?></td>
                                <td>
                                    <a href="delete.php?id=<?php echo (int)$s['id']; ?>" class="table-action delete" onclick="return confirmDelete();"><i class="fa-solid fa-trash"></i></a>
                                </td>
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

