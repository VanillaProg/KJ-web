<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid client ID.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $event_type = trim($_POST['event_type'] ?? '');
    $event_date = $_POST['event_date'] ?? null;
    $event_location = trim($_POST['event_location'] ?? '');

    if ($name === '' || $phone === '' || $email === '') {
        redirectWithMessage('edit.php?id=' . $id, 'error', 'Please fill in all required fields.');
    }

    $stmt = $pdo->prepare("UPDATE clients SET name = :name, phone = :phone, email = :email, event_type = :event_type, event_date = :event_date, event_location = :event_location WHERE id = :id");
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':event_type' => $event_type,
        ':event_date' => $event_date ?: null,
        ':event_location' => $event_location,
        ':id' => $id,
    ]);

    redirectWithMessage('index.php', 'success', 'Client updated successfully.');
}

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = :id");
$stmt->execute([':id' => $id]);
$client = $stmt->fetch();

if (!$client) {
    redirectWithMessage('index.php', 'error', 'Client not found.');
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
            <h1>Edit Client</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Client Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($client['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="text" id="phone" name="phone" required value="<?php echo htmlspecialchars($client['phone']); ?>">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($client['email']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="event_type">Event Type</label>
                        <input type="text" id="event_type" name="event_type" value="<?php echo htmlspecialchars($client['event_type']); ?>">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="event_date">Event Date</label>
                        <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($client['event_date']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="event_location">Event Location</label>
                        <input type="text" id="event_location" name="event_location" value="<?php echo htmlspecialchars($client['event_location']); ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Client</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
