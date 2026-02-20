<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE name LIKE :q OR email LIKE :q OR phone LIKE :q ORDER BY created_at DESC");
    $stmt->execute([':q' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY created_at DESC");
}
$employees = $stmt->fetchAll();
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
            <a href="index.php" class="active"><i class="fa-solid fa-users"></i> Employees</a>
            <a href="../events/index.php"><i class="fa-solid fa-calendar-check"></i> Events</a>
            <a href="../schedules/index.php"><i class="fa-solid fa-clock"></i> Schedules</a>
            <a href="../admin/calendar.php"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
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
            <h1>Employees</h1>
            <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Employee</a>
        </header>

        <section class="dashboard-content">
            <?php displayFlashMessages(); ?>

            <form method="get" class="search-bar">
                <input type="text" name="q" placeholder="Search by name, email, or phone" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            </form>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Position</th>
                            <th>Availability</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$employees): ?>
                        <tr><td colspan="6" class="text-center">No employees found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($emp['name']); ?></td>
                                <td><?php echo htmlspecialchars($emp['phone']); ?></td>
                                <td><?php echo htmlspecialchars($emp['email']); ?></td>
                                <td><?php echo htmlspecialchars($emp['position']); ?></td>
                                <td><?php echo htmlspecialchars($emp['availability']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo (int)$emp['id']; ?>" class="table-action edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="delete.php?id=<?php echo (int)$emp['id']; ?>" class="table-action delete" onclick="return confirmDelete();"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
