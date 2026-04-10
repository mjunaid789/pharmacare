<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name']);
        $role = trim($_POST['role']);
        $phone = trim($_POST['phone']);
        $stmt = $pdo->prepare('INSERT INTO employees (name, role, phone) VALUES (?, ?, ?)');
        $stmt->execute([$name, $role, $phone]);
        flash('Employee added successfully.');
    }
    if ($action === 'delete') {
        $id = intval($_POST['employee_id']);
        $stmt = $pdo->prepare('DELETE FROM employees WHERE id = ?');
        $stmt->execute([$id]);
        flash('Employee deleted successfully.');
    }
    header('Location: employees.php');
    exit;
}

$flash = getFlash();
$employees = $pdo->query('SELECT * FROM employees ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employees - Pharmacy Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/premium.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/chart.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
    <h1 class="h4 mb-4">Employee Management</h1>
    <?php if ($flash): ?>
        <div class="alert alert-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Add Employee</h5>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="add">
                <div class="col-md-4"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Role</label><input name="role" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
                <div class="col-md-12"><button class="btn btn-success">Save Employee</button></div>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light"><tr><th>Name</th><th>Role</th><th>Phone</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= escape($employee['name']) ?></td>
                    <td><?= escape($employee['role']) ?></td>
                    <td><?= escape($employee['phone']) ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this employee?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="employee_id" value="<?= escape($employee['id']) ?>">
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
