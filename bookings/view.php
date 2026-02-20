<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid booking ID.');
}

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = :id");
$stmt->execute([':id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    redirectWithMessage('index.php', 'error', 'Booking not found.');
}

require_once __DIR__ . '/../includes/header.php';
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
            <h1>Booking Details</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Bookings</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <div class="booking-detail-card">
                <div class="booking-header">
                    <div>
                        <h2><?php echo htmlspecialchars($booking['name']); ?></h2>
                        <p class="booking-subtitle">Booking Request #<?php echo $booking['id']; ?></p>
                    </div>
                    <span class="booking-status-badge status-<?php echo strtolower($booking['status']); ?>">
                        <?php echo htmlspecialchars($booking['status']); ?>
                    </span>
                </div>

                <div class="booking-details-grid">
                    <div class="detail-section">
                        <h3><i class="fa-solid fa-user"></i> Contact Information</h3>
                        <div class="detail-item">
                            <strong>Email:</strong>
                            <span><?php echo htmlspecialchars($booking['email']); ?></span>
                        </div>
                        <div class="detail-item">
                            <strong>Phone:</strong>
                            <span><?php echo htmlspecialchars($booking['phone']); ?></span>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h3><i class="fa-solid fa-calendar"></i> Event Details</h3>
                        <div class="detail-item">
                            <strong>Event Type:</strong>
                            <span><?php echo htmlspecialchars($booking['event_type']); ?></span>
                        </div>
                        <div class="detail-item">
                            <strong>Event Date:</strong>
                            <span><?php echo date('F d, Y', strtotime($booking['event_date'])); ?></span>
                        </div>
                        <div class="detail-item">
                            <strong>Location:</strong>
                            <span><?php echo htmlspecialchars($booking['event_location']); ?></span>
                        </div>
                    </div>

                    <?php if ($booking['message']): ?>
                    <div class="detail-section full-width">
                        <h3><i class="fa-solid fa-comment"></i> Message</h3>
                        <div class="message-box">
                            <?php echo nl2br(htmlspecialchars($booking['message'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($booking['notes']): ?>
                    <div class="detail-section full-width">
                        <h3><i class="fa-solid fa-sticky-note"></i> Admin Notes</h3>
                        <div class="notes-box">
                            <?php echo nl2br(htmlspecialchars($booking['notes'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="detail-section full-width">
                        <h3><i class="fa-solid fa-info-circle"></i> Additional Information</h3>
                        <div class="detail-item">
                            <strong>Submitted:</strong>
                            <span><?php echo date('F d, Y g:i A', strtotime($booking['created_at'])); ?></span>
                        </div>
                        <?php if ($booking['updated_at']): ?>
                        <div class="detail-item">
                            <strong>Last Updated:</strong>
                            <span><?php echo date('F d, Y g:i A', strtotime($booking['updated_at'])); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="booking-actions">
                    <a href="edit.php?id=<?php echo $booking['id']; ?>" class="btn btn-primary">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Booking
                    </a>
                    <?php if ($booking['status'] === 'Approved'): ?>
                        <a href="../clients/create.php?booking_id=<?php echo $booking['id']; ?>" class="btn btn-primary">
                            <i class="fa-solid fa-user-plus"></i> Convert to Client
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
