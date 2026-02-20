<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Fetch clients for dropdown
$clientsStmt = $pdo->query("SELECT id, name FROM clients ORDER BY name ASC");
$clients = $clientsStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $date = $_POST['date'] ?? null;
    $time = $_POST['time'] ?? null;
    $location = trim($_POST['location'] ?? '');
    $client_id = (int)($_POST['client_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'Planned');

    if ($title === '' || !$date || !$time) {
        redirectWithMessage('create.php', 'error', 'Title, date, and time are required.');
    }

    $stmt = $pdo->prepare("INSERT INTO events (title, type, date, time, location, client_id, status, created_at)
                           VALUES (:title, :type, :date, :time, :location, :client_id, :status, NOW())");
    $stmt->execute([
        ':title' => $title,
        ':type' => $type,
        ':date' => $date,
        ':time' => $time,
        ':location' => $location,
        ':client_id' => $client_id ?: null,
        ':status' => $status,
    ]);

    redirectWithMessage('index.php', 'success', 'Event created successfully.');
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
            <a href="index.php" class="active"><i class="fa-solid fa-calendar-check"></i> Events</a>
        </nav>
        <div class="sidebar-footer">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Create Event</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="type">Type</label>
                        <input type="text" id="type" name="type" placeholder="Wedding, Conference, VIP, etc.">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="date">Date *</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Time *</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location">
                    </div>
                    <div class="form-group">
                        <label for="client_id">Client</label>
                        <select id="client_id" name="client_id">
                            <option value="">-- None --</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?php echo (int)$client['id']; ?>"><?php echo htmlspecialchars($client['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Planned">Planned</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Event</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

