<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $availability = trim($_POST['availability'] ?? '');

    if ($name === '' || $phone === '' || $email === '') {
        redirectWithMessage('create.php', 'error', 'Please fill in all required fields.');
    }

    $stmt = $pdo->prepare("INSERT INTO employees (name, phone, email, position, availability, created_at) VALUES (:name, :phone, :email, :position, :availability, NOW())");
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':position' => $position,
        ':availability' => $availability,
    ]);

    redirectWithMessage('index.php', 'success', 'Employee added successfully.');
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
            <a href="index.php" class="active"><i class="fa-solid fa-users"></i> Employees</a>
        </nav>
        <div class="sidebar-footer">
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h1>Add Employee</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position">
                    </div>
                </div>
                <div class="form-group">
                    <label for="availability">Availability</label>
                    <input type="text" id="availability" name="availability" placeholder="e.g. Weekends, Weekdays, Evenings">
                </div>
                <button type="submit" class="btn btn-primary">Save Employee</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

