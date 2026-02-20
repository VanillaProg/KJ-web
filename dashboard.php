<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$role = currentUserRole();

// Fetch dashboard metrics for admin
$totals = [
    'clients' => 0,
    'employees' => 0,
    'events' => 0,
    'schedules' => 0,
];

if ($role === 'admin') {
    $totals['clients'] = (int)$pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
    $totals['employees'] = (int)$pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
    $totals['events'] = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $totals['schedules'] = (int)$pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
    $totals['bookings'] = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Pending'")->fetchColumn();
}

require_once __DIR__ . '/includes/header.php';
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
            <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <?php if ($role === 'admin'): ?>
                <a href="bookings/index.php"><i class="fa-solid fa-book"></i> Bookings</a>
                <a href="clients/index.php"><i class="fa-solid fa-user-group"></i> Clients</a>
                <a href="employees/index.php"><i class="fa-solid fa-users"></i> Employees</a>
                <a href="events/index.php"><i class="fa-solid fa-calendar-check"></i> Events</a>
                <a href="schedules/index.php"><i class="fa-solid fa-clock"></i> Schedules</a>
                <a href="admin/calendar.php"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
            <?php else: ?>
                <a href="employees/my_events.php"><i class="fa-solid fa-calendar-check"></i> My Events</a>
                <a href="employees/my_schedule.php"><i class="fa-solid fa-clock"></i> My Schedule</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <span><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?> (<?php echo htmlspecialchars($role); ?>)</span>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <header class="dashboard-header">
            <h1>Dashboard</h1>
        </header>

        <section class="dashboard-content">
            <?php if ($role === 'admin'): ?>
                <div class="cards-grid">
                    <div class="stat-card stat-card-lg">
                        <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                        <div>
                            <div class="stat-number"><?php echo $totals['bookings']; ?></div>
                            <div class="stat-label">Pending Bookings</div>
                        </div>
                    </div>
                    <div class="stat-card stat-card-lg">
                        <div class="stat-icon"><i class="fa-solid fa-user-group"></i></div>
                        <div>
                            <div class="stat-number"><?php echo $totals['clients']; ?></div>
                            <div class="stat-label">Total Clients</div>
                        </div>
                    </div>
                    <div class="stat-card stat-card-lg">
                        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                        <div>
                            <div class="stat-number"><?php echo $totals['employees']; ?></div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>
                    <div class="stat-card stat-card-lg">
                        <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                        <div>
                            <div class="stat-number"><?php echo $totals['events']; ?></div>
                            <div class="stat-label">Total Events</div>
                        </div>
                    </div>
                    <div class="stat-card stat-card-lg">
                        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                        <div>
                            <div class="stat-number"><?php echo $totals['schedules']; ?></div>
                            <div class="stat-label">Total Schedules</div>
                        </div>
                    </div>
                </div>
                <div class="dashboard-note">
                    <p>Use the sidebar to manage clients, employees, events, and schedules. All operations are secured with role-based access control.</p>
                </div>
            <?php else: ?>
                <div class="dashboard-note">
                    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></h2>
                    <p>Use the sidebar to view your assigned events and personal schedule.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
