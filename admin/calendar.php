<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

if ($month < 1 || $month > 12) {
    $month = (int)date('n');
}
if ($year < 1970 || $year > 2100) {
    $year = (int)date('Y');
}

$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = (int)date('t', $firstDay);
$startWeekDay = (int)date('w', $firstDay); // 0 (Sun) - 6 (Sat)

// Fetch events for this month
$startDate = sprintf('%04d-%02d-01', $year, $month);
$endDate = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

$stmt = $pdo->prepare("
    SELECT e.*, c.name AS client_name
    FROM events e
    LEFT JOIN clients c ON e.client_id = c.id
    WHERE e.date BETWEEN :start AND :end
    ORDER BY e.date ASC, e.time ASC
");
$stmt->execute([
    ':start' => $startDate,
    ':end' => $endDate,
]);
$events = $stmt->fetchAll();

// Group events by date
$eventsByDate = [];
foreach ($events as $event) {
    $eventsByDate[$event['date']][] = $event;
}

// Prev/next month
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}
$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}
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
            <a href="../bookings/index.php"><i class="fa-solid fa-book"></i> Bookings</a>
            <a href="../clients/index.php"><i class="fa-solid fa-user-group"></i> Clients</a>
            <a href="../employees/index.php"><i class="fa-solid fa-users"></i> Employees</a>
            <a href="../events/index.php"><i class="fa-solid fa-calendar-check"></i> Events</a>
            <a href="../schedules/index.php"><i class="fa-solid fa-clock"></i> Schedules</a>
            <a href="calendar.php" class="active"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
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
            <h1>Event Calendar</h1>
            <div class="calendar-nav-controls">
                <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn btn-outline calendar-nav-btn">
                    <i class="fa-solid fa-chevron-left"></i> Previous
                </a>
                <div class="calendar-month-year">
                    <span class="calendar-month"><?php echo date('F', $firstDay); ?></span>
                    <span class="calendar-year"><?php echo date('Y', $firstDay); ?></span>
                </div>
                <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn btn-outline calendar-nav-btn">
                    Next <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </header>

        <section class="dashboard-content calendar-section">
            <?php displayFlashMessages(); ?>

            <div class="calendar-container">
                <div class="calendar-grid">
                    <div class="calendar-header-cell">Sunday</div>
                    <div class="calendar-header-cell">Monday</div>
                    <div class="calendar-header-cell">Tuesday</div>
                    <div class="calendar-header-cell">Wednesday</div>
                    <div class="calendar-header-cell">Thursday</div>
                    <div class="calendar-header-cell">Friday</div>
                    <div class="calendar-header-cell">Saturday</div>

                <?php
                // Empty cells before first day
                for ($i = 0; $i < $startWeekDay; $i++) {
                    echo '<div class="calendar-cell empty"></div>';
                }

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $currentDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
                    $isToday = $currentDate === date('Y-m-d');
                    $cellClasses = 'calendar-cell';
                    if ($isToday) {
                        $cellClasses .= ' today';
                    }

                    echo '<div class="' . $cellClasses . '">';
                    echo '<div class="calendar-date-number">' . $day . '</div>';

                    if (!empty($eventsByDate[$currentDate])) {
                        $eventCount = count($eventsByDate[$currentDate]);
                        $displayCount = min($eventCount, 3); // Show max 3 events
                        foreach (array_slice($eventsByDate[$currentDate], 0, $displayCount) as $e) {
                            echo '<div class="calendar-event-item" title="' . htmlspecialchars($e['title'] . ' - ' . substr($e['time'], 0, 5)) . '">';
                            echo '<span class="calendar-event-time">' . htmlspecialchars(substr($e['time'], 0, 5)) . '</span>';
                            echo '<span class="calendar-event-title">' . htmlspecialchars($e['title']) . '</span>';
                            echo '</div>';
                        }
                        if ($eventCount > 3) {
                            echo '<div class="calendar-event-more">+' . ($eventCount - 3) . ' more</div>';
                        }
                    }

                    echo '</div>';
                }
                ?>
                </div>
            </div>
            
            <?php if (!empty($events)): ?>
            <div class="calendar-legend">
                <h3>Events This Month</h3>
                <div class="calendar-events-list">
                    <?php foreach ($events as $event): ?>
                    <div class="calendar-event-card">
                        <div class="event-date-badge">
                            <span class="event-day"><?php echo date('d', strtotime($event['date'])); ?></span>
                            <span class="event-month"><?php echo date('M', strtotime($event['date'])); ?></span>
                        </div>
                        <div class="event-details">
                            <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                            <p><i class="fa-solid fa-clock"></i> <?php echo htmlspecialchars($event['time']); ?></p>
                            <p><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($event['location'] ?? 'TBA'); ?></p>
                            <?php if ($event['client_name']): ?>
                            <p><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($event['client_name']); ?></p>
                            <?php endif; ?>
                            <span class="event-status status-<?php echo strtolower($event['status']); ?>"><?php echo htmlspecialchars($event['status']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

