<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');

$where = [];
$params = [];

if ($statusFilter && $statusFilter !== 'all') {
    $where[] = "status = :status";
    $params[':status'] = $statusFilter;
}

if ($search !== '') {
    $where[] = "(name LIKE :q OR email LIKE :q OR phone LIKE :q OR event_type LIKE :q OR event_location LIKE :q)";
    $params[':q'] = '%' . $search . '%';
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT * FROM bookings $whereClause ORDER BY created_at DESC");
$stmt->execute($params);
$bookings = $stmt->fetchAll();

// Count by status
$statusCounts = [
    'Pending' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Pending'")->fetchColumn(),
    'Approved' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Approved'")->fetchColumn(),
    'Rejected' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Rejected'")->fetchColumn(),
    'Converted' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Converted'")->fetchColumn(),
];
?>

<div class="dashboard-layout">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <aside class="sidebar" id="dashboardSidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Protocol Admin</span>
        </div>
        <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <i class="fa-solid fa-times"></i>
        </button>
        <nav class="sidebar-nav">
            <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="../clients/index.php"><i class="fa-solid fa-user-group"></i> Clients</a>
            <a href="../employees/index.php"><i class="fa-solid fa-users"></i> Employees</a>
            <a href="../events/index.php"><i class="fa-solid fa-calendar-check"></i> Events</a>
            <a href="../schedules/index.php"><i class="fa-solid fa-clock"></i> Schedules</a>
            <a href="../admin/calendar.php"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
            <a href="index.php" class="active"><i class="fa-solid fa-book"></i> Bookings</a>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (admin)</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <header class="dashboard-header">
            <h1>Booking Requests</h1>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <!-- Status Filter Cards -->
            <div class="bookings-status-grid">
                <div class="status-card status-pending" onclick="window.location.href='?status=Pending'">
                    <div class="status-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="status-info">
                        <div class="status-count"><?php echo $statusCounts['Pending']; ?></div>
                        <div class="status-label">Pending</div>
                    </div>
                </div>
                <div class="status-card status-approved" onclick="window.location.href='?status=Approved'">
                    <div class="status-icon"><i class="fa-solid fa-check-circle"></i></div>
                    <div class="status-info">
                        <div class="status-count"><?php echo $statusCounts['Approved']; ?></div>
                        <div class="status-label">Approved</div>
                    </div>
                </div>
                <div class="status-card status-rejected" onclick="window.location.href='?status=Rejected'">
                    <div class="status-icon"><i class="fa-solid fa-times-circle"></i></div>
                    <div class="status-info">
                        <div class="status-count"><?php echo $statusCounts['Rejected']; ?></div>
                        <div class="status-label">Rejected</div>
                    </div>
                </div>
                <div class="status-card status-converted" onclick="window.location.href='?status=Converted'">
                    <div class="status-icon"><i class="fa-solid fa-check-double"></i></div>
                    <div class="status-info">
                        <div class="status-count"><?php echo $statusCounts['Converted']; ?></div>
                        <div class="status-label">Converted</div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bookings-filters">
                <form method="get" class="search-bar">
                    <input type="text" name="q" placeholder="Search by name, email, phone, event type, or location" value="<?php echo htmlspecialchars($search); ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="all" <?php echo $statusFilter === '' || $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="Pending" <?php echo $statusFilter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo $statusFilter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="Rejected" <?php echo $statusFilter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                        <option value="Converted" <?php echo $statusFilter === 'Converted' ? 'selected' : ''; ?>>Converted</option>
                    </select>
                    <button type="submit" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    <?php if ($statusFilter || $search): ?>
                        <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-times"></i> Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Bookings Table -->
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Event Type</th>
                            <th>Event Date</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$bookings): ?>
                        <tr><td colspan="8" class="text-center">No bookings found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($booking['name']); ?></strong></td>
                                <td>
                                    <div style="font-size: 0.85rem;">
                                        <div><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($booking['email']); ?></div>
                                        <div><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($booking['phone']); ?></div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($booking['event_type']); ?></td>
                                <td><?php echo htmlspecialchars($booking['event_date']); ?></td>
                                <td><?php echo htmlspecialchars($booking['event_location']); ?></td>
                                <td>
                                    <span class="booking-status status-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                                <td>
                                    <a href="view.php?id=<?php echo (int)$booking['id']; ?>" class="table-action view" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo (int)$booking['id']; ?>" class="table-action edit" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo (int)$booking['id']; ?>" class="table-action delete" onclick="return confirmDelete();" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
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
?>
