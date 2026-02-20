<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirectWithMessage('index.php', 'error', 'Invalid employee ID.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $availability = trim($_POST['availability'] ?? '');

    if ($name === '' || $phone === '' || $email === '') {
        redirectWithMessage('edit.php?id=' . $id, 'error', 'Please fill in all required fields.');
    }

    $stmt = $pdo->prepare("UPDATE employees SET name = :name, phone = :phone, email = :email, position = :position, availability = :availability WHERE id = :id");
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':position' => $position,
        ':availability' => $availability,
        ':id' => $id,
    ]);

    redirectWithMessage('index.php', 'success', 'Employee updated successfully.');
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = :id");
$stmt->execute([':id' => $id]);
$emp = $stmt->fetch();

if (!$emp) {
    redirectWithMessage('index.php', 'error', 'Employee not found.');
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
            <h1>Edit Employee</h1>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>
            <form method="post" class="form-card">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($emp['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="text" id="phone" name="phone" required value="<?php echo htmlspecialchars($emp['phone']); ?>">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($emp['email']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position" value="<?php echo htmlspecialchars($emp['position']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="availability">Availability</label>
                    <input type="text" id="availability" name="availability" value="<?php echo htmlspecialchars($emp['availability']); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Update Employee</button>
            </form>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

