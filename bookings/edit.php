<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid booking ID.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = trim($_POST['status'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (!in_array($status, ['Pending', 'Approved', 'Rejected', 'Converted'])) {
        redirectWithMessage('edit.php?id=' . $id, 'error', 'Invalid status.');
    }

    $stmt = $pdo->prepare("UPDATE bookings SET status = :status, notes = :notes, updated_at = NOW() WHERE id = :id");
    $stmt->execute([
        ':status' => $status,
        ':notes' => $notes,
        ':id' => $id,
    ]);

    redirectWithMessage('view.php?id=' . $id, 'success', 'Booking updated successfully.');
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
            <h1>Edit Booking</h1>
            <a href="view.php?id=<?php echo $id; ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <div class="form-card">
                <div class="booking-info-summary">
                    <h3>Booking Information</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
                    <p><strong>Event:</strong> <?php echo htmlspecialchars($booking['event_type']); ?> on <?php echo date('F d, Y', strtotime($booking['event_date'])); ?></p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($booking['event_location']); ?></p>
                </div>

                <form method="post" class="booking-edit-form">
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="Pending" <?php echo $booking['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Approved" <?php echo $booking['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="Rejected" <?php echo $booking['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                            <option value="Converted" <?php echo $booking['status'] === 'Converted' ? 'selected' : ''; ?>>Converted</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes">Admin Notes</label>
                        <textarea id="notes" name="notes" rows="6" placeholder="Add notes about this booking..."><?php echo htmlspecialchars($booking['notes'] ?? ''); ?></textarea>
                        <small>These notes are only visible to admins.</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save"></i> Update Booking
                        </button>
                        <a href="view.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
