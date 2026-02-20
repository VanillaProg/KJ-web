<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$bookingId = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$booking = null;

if ($bookingId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = :id");
    $stmt->execute([':id' => $bookingId]);
    $booking = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $event_type = trim($_POST['event_type'] ?? '');
    $event_date = $_POST['event_date'] ?? null;
    $event_location = trim($_POST['event_location'] ?? '');

    if ($name === '' || $phone === '' || $email === '') {
        redirectWithMessage('create.php' . ($bookingId ? '?booking_id=' . $bookingId : ''), 'error', 'Please fill in all required fields.');
    }

    $stmt = $pdo->prepare("INSERT INTO clients (name, phone, email, event_type, event_date, event_location, created_at) VALUES (:name, :phone, :email, :event_type, :event_date, :event_location, NOW())");
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':event_type' => $event_type,
        ':event_date' => $event_date ?: null,
        ':event_location' => $event_location,
    ]);

    // Update booking status to Converted if converting from booking
    if ($bookingId > 0) {
        $updateStmt = $pdo->prepare("UPDATE bookings SET status = 'Converted', updated_at = NOW() WHERE id = :id");
        $updateStmt->execute([':id' => $bookingId]);
    }

    redirectWithMessage('index.php', 'success', 'Client added successfully.' . ($bookingId ? ' Booking marked as converted.' : ''));
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Protocol Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="index.php" class="active"><i class="fa-solid fa-user-group"></i> Clients</a>
        </nav>
        <div class="sidebar-footer">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Add Client</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Client Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo $booking ? htmlspecialchars($booking['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="text" id="phone" name="phone" required value="<?php echo $booking ? htmlspecialchars($booking['phone']) : ''; ?>">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo $booking ? htmlspecialchars($booking['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="event_type">Event Type</label>
                        <input type="text" id="event_type" name="event_type" value="<?php echo $booking ? htmlspecialchars($booking['event_type']) : ''; ?>">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="event_date">Event Date</label>
                        <input type="date" id="event_date" name="event_date" value="<?php echo $booking ? htmlspecialchars($booking['event_date']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="event_location">Event Location</label>
                        <input type="text" id="event_location" name="event_location" value="<?php echo $booking ? htmlspecialchars($booking['event_location']) : ''; ?>">
                    </div>
                </div>
                <?php if ($booking): ?>
                <div class="alert alert-success" style="margin-bottom: 1rem;">
                    <i class="fa-solid fa-info-circle"></i> Converting booking #<?php echo $booking['id']; ?> to client. Fields pre-filled from booking data.
                </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">Save Client</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
