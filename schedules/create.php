<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Fetch events and employees for dropdowns
$eventsStmt = $pdo->query("SELECT id, title, date FROM events ORDER BY date DESC");
$events = $eventsStmt->fetchAll();

$empStmt = $pdo->query("SELECT id, name FROM employees ORDER BY name ASC");
$employees = $empStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)($_POST['event_id'] ?? 0);
    $employee_id = (int)($_POST['employee_id'] ?? 0);
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;

    if ($event_id <= 0 || $employee_id <= 0 || !$start_time || !$end_time) {
        redirectWithMessage('create.php', 'error', 'All fields are required.');
    }

    $stmt = $pdo->prepare("INSERT INTO schedules (event_id, employee_id, start_time, end_time, created_at)
                           VALUES (:event_id, :employee_id, :start_time, :end_time, NOW())");
    $stmt->execute([
        ':event_id' => $event_id,
        ':employee_id' => $employee_id,
        ':start_time' => $start_time,
        ':end_time' => $end_time,
    ]);

    redirectWithMessage('index.php', 'success', 'Schedule assigned successfully.');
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
            <a href="index.php" class="active"><i class="fa-solid fa-clock"></i> Schedules</a>
        </nav>
        <div class="sidebar-footer">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Assign Employee to Event</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="form-group">
                    <label for="event_id">Event *</label>
                    <select id="event_id" name="event_id" required>
                        <option value="">-- Select Event --</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?php echo (int)$event['id']; ?>">
                                <?php echo htmlspecialchars($event['title'] . ' (' . $event['date'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="employee_id">Employee *</label>
                    <select id="employee_id" name="employee_id" required>
                        <option value="">-- Select Employee --</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?php echo (int)$emp['id']; ?>"><?php echo htmlspecialchars($emp['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="start_time">Start Time *</label>
                        <input type="datetime-local" id="start_time" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label for="end_time">End Time *</label>
                        <input type="datetime-local" id="end_time" name="end_time" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Assign Schedule</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

