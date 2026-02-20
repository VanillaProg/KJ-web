<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT e.*, c.name AS client_name
        FROM events e
        LEFT JOIN clients c ON e.client_id = c.id
        WHERE e.title LIKE :q OR e.type LIKE :q OR c.name LIKE :q
        ORDER BY e.date DESC, e.time DESC
    ");
    $stmt->execute([':q' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("
        SELECT e.*, c.name AS client_name
        FROM events e
        LEFT JOIN clients c ON e.client_id = c.id
        ORDER BY e.date DESC, e.time DESC
    ");
}
$events = $stmt->fetchAll();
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
            <a href="index.php" class="active"><i class="fa-solid fa-calendar-check"></i> Events</a>
            <a href="../schedules/index.php"><i class="fa-solid fa-clock"></i> Schedules</a>
            <a href="../admin/calendar.php"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (admin)</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Events</h1>
            <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Create Event</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <form method="get" class="search-bar">
                <input type="text" name="q" placeholder="Search by title, type, or client" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            </form>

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
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$events): ?>
                        <tr><td colspan="8" class="text-center">No events found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo htmlspecialchars($event['type']); ?></td>
                                <td><?php echo htmlspecialchars($event['date']); ?></td>
                                <td><?php echo htmlspecialchars($event['time']); ?></td>
                                <td><?php echo htmlspecialchars($event['location']); ?></td>
                                <td><?php echo htmlspecialchars($event['client_name'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo (int)$event['id']; ?>" class="table-action edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="delete.php?id=<?php echo (int)$event['id']; ?>" class="table-action delete" onclick="return confirmDelete();"><i class="fa-solid fa-trash"></i></a>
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

