<?php
require_once 'config.php';
requireLogin();
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $company = trim($_POST['company']);
        $stmt = $pdo->prepare('INSERT INTO suppliers (name, phone, company) VALUES (?, ?, ?)');
        $stmt->execute([$name, $phone, $company]);
        flash('Supplier added successfully.');
    }
    if ($action === 'delete') {
        $id = intval($_POST['supplier_id']);
        $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
        $stmt->execute([$id]);
        flash('Supplier deleted successfully.');
    }
    header('Location: suppliers.php');
    exit;
}

$flash = getFlash();
$suppliers = $pdo->query('SELECT * FROM suppliers ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suppliers — PharmaCare Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
:root {
    --navy: #0f172a;
    --navy-light: #1e293b;
    --navy-dark: #020617;
    --teal: #14b8a6;
    --teal-light: #5eead4;
    --teal-dark: #0f766e;
    --gold: #fbbf24;
    --gold-light: #fcd34d;
    --gold-dark: #f59e0b;
    --green: #10b981;
    --green-light: #34d399;
    --green-dark: #059669;
    --red: #ef4444;
    --red-light: #f87171;
    --red-dark: #dc2626;
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-300: #cbd5e1;
    --gray-400: #94a3b8;
    --gray-500: #64748b;
    --gray-600: #475569;
    --gray-700: #334155;
    --gray-800: #1e293b;
    --gray-900: #0f172a;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    --border-radius: 8px;
    --border-radius-sm: 4px;
    --border-radius-lg: 12px;
    --transition: all 0.2s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: var(--navy);
    color: var(--gray-100);
    line-height: 1.6;
    overflow-x: hidden;
}

/* ══ SIDEBAR ══ */
.pc-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background: var(--navy-light);
    border-right: 1px solid var(--navy);
    z-index: 1000;
    transform: translateX(-100%);
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
}

.pc-sidebar.open {
    transform: translateX(0);
}

.pc-sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--navy);
    background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
}

.pc-sidebar-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--teal);
    font-size: 1.25rem;
    font-weight: 600;
}

.pc-sidebar-logo i {
    font-size: 1.5rem;
}

.pc-sidebar-nav {
    flex: 1;
    padding: 1rem 0;
}

.pc-nav-item {
    margin: 0.25rem 0;
}

.pc-nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.5rem;
    color: var(--gray-400);
    text-decoration: none;
    transition: var(--transition);
    border-left: 3px solid transparent;
}

.pc-nav-link:hover {
    background: rgba(20, 184, 166, 0.1);
    color: var(--teal-light);
    border-left-color: var(--teal);
}

.pc-nav-link.active {
    background: rgba(20, 184, 166, 0.15);
    color: var(--teal-light);
    border-left-color: var(--teal);
}

.pc-nav-link i {
    width: 20px;
    font-size: 1.1rem;
}

.pc-sidebar-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--navy);
}

.pc-user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background: var(--navy);
    border-radius: var(--border-radius);
    margin-bottom: 1rem;
}

.pc-user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), var(--teal-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
}

.pc-user-details {
    flex: 1;
}

.pc-user-name {
    font-weight: 500;
    color: var(--gray-100);
    font-size: 0.9rem;
}

.pc-user-role {
    color: var(--gray-400);
    font-size: 0.8rem;
}

.pc-logout-btn {
    width: 100%;
    padding: 0.75rem;
    background: var(--red);
    color: white;
    border: none;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    text-decoration: none;
    font-size: 0.9rem;
}

.pc-logout-btn:hover {
    background: var(--red-dark);
    transform: translateY(-1px);
}

/* ══ OVERLAY ══ */
.pc-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
}

.pc-overlay.open {
    opacity: 1;
    visibility: visible;
}

/* ══ MAIN ══ */
.pc-main {
    margin-left: 0;
    transition: margin-left 0.3s ease;
    min-height: 100vh;
    background: var(--navy);
}

/* ══ TOPBAR ══ */
.pc-topbar {
    background: var(--navy-light);
    border-bottom: 1px solid var(--navy);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
}

.pc-topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.pc-menu-btn {
    background: var(--navy);
    border: 1px solid var(--navy);
    color: var(--gray-400);
    padding: 0.5rem;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    display: none;
}

.pc-menu-btn:hover {
    background: var(--navy);
    color: var(--teal);
    border-color: var(--teal);
}

.pc-page-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--gray-100);
}

.pc-page-sub {
    font-size: 0.9rem;
    color: var(--gray-400);
}

.pc-topbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.pc-topbar-date {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-400);
    font-size: 0.9rem;
}

/* ══ BODY ══ */
.pc-body {
    padding: 1.5rem;
    max-width: 1400px;
    margin: 0 auto;
}

/* ══ FLASH MESSAGES ══ */
.pc-flash {
    padding: 1rem 1.5rem;
    border-radius: var(--border-radius);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 500;
    animation: slideDown 0.3s ease;
}

.pc-flash.success {
    background: rgba(16, 185, 129, 0.15);
    color: var(--green-light);
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.pc-flash.danger {
    background: rgba(239, 68, 68, 0.15);
    color: var(--red-light);
    border: 1px solid rgba(239, 68, 68, 0.3);
}

.pc-flash i {
    font-size: 1.1rem;
}

/* ══ CARDS ══ */
.pc-card {
    background: var(--navy-light);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow);
}

.pc-card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--navy);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.pc-card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-100);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.pc-card-body {
    padding: 1.5rem;
}

/* ══ STATS ══ */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: var(--navy-light);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius-lg);
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: var(--transition);
    animation: fadeUp 0.5s ease both;
    animation-delay: var(--delay, 0s);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--sc-color, var(--teal));
}

.stat-card-top {
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--sc-bg, rgba(20, 184, 166, 0.15));
    color: var(--sc-color, var(--teal));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-100);
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.9rem;
    color: var(--gray-400);
    font-weight: 500;
}

/* ══ TABLES ══ */
.pc-table-wrap {
    overflow-x: auto;
}

.pc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.pc-table th {
    background: var(--navy);
    color: var(--gray-300);
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    border-bottom: 1px solid var(--navy);
    white-space: nowrap;
}

.pc-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--navy);
    color: var(--gray-200);
}

.pc-table tbody tr:hover {
    background: rgba(20, 184, 166, 0.05);
}

.pc-table-empty {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--gray-500);
    font-style: italic;
}

.pc-table-empty i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
    color: var(--gray-600);
}

/* ══ EMPLOYEE CELLS ══ */
.emp-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.emp-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.emp-name {
    font-weight: 500;
    color: var(--gray-100);
    font-size: 0.9rem;
}

.emp-sub {
    color: var(--gray-400);
    font-size: 0.8rem;
}

/* ══ ROLE BADGES ══ */
.role-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.rb-admin {
    background: rgba(239, 68, 68, 0.15);
    color: var(--red-light);
}

.rb-cashier {
    background: rgba(251, 191, 36, 0.15);
    color: var(--gold-light);
}

.rb-manager {
    background: rgba(20, 184, 166, 0.15);
    color: var(--teal-light);
}

.rb-pharmacist {
    background: rgba(16, 185, 129, 0.15);
    color: var(--green-light);
}

.rb-technician {
    background: rgba(129, 140, 248, 0.15);
    color: var(--gold);
}

.rb-default {
    background: rgba(100, 116, 139, 0.15);
    color: var(--gray-300);
}

/* ══ COUNT CHIP ══ */
.count-chip {
    background: var(--teal);
    color: var(--navy);
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-left: 0.5rem;
}

/* ══ SEARCH ══ */
.search-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.search-wrap i {
    position: absolute;
    left: 0.75rem;
    color: var(--gray-500);
    z-index: 1;
}

.search-wrap input {
    padding-left: 2.5rem;
    background: var(--navy);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius);
    color: var(--gray-100);
    padding: 0.5rem 0.75rem;
    width: 250px;
    transition: var(--transition);
}

.search-wrap input:focus {
    outline: none;
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
}

/* ══ BUTTONS ══ */
.btn-pc {
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    font-size: 0.9rem;
}

.btn-pc-primary {
    background: var(--teal);
    color: var(--navy);
}

.btn-pc-primary:hover {
    background: var(--teal-light);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-pc-ghost {
    background: transparent;
    color: var(--gray-400);
    border: 1px solid var(--gray-600);
}

.btn-pc-ghost:hover {
    background: var(--navy);
    color: var(--gray-100);
    border-color: var(--gray-400);
}

.btn-pc-danger {
    background: var(--red);
    color: white;
}

.btn-pc-danger:hover {
    background: var(--red-dark);
    transform: translateY(-1px);
}

/* ══ MODALS ══ */
.pc-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
}

.pc-modal-overlay.open {
    opacity: 1;
    visibility: visible;
}

.pc-modal {
    background: var(--navy-light);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius-lg);
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: var(--shadow-2xl);
    transform: scale(0.9);
    transition: var(--transition);
}

.pc-modal-overlay.open .pc-modal {
    transform: scale(1);
}

.pc-modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--navy);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.pc-modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-100);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.pc-modal-close {
    background: none;
    border: none;
    color: var(--gray-400);
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: var(--border-radius);
    transition: var(--transition);
}

.pc-modal-close:hover {
    background: var(--navy);
    color: var(--gray-100);
}

.pc-modal-body {
    padding: 1.5rem;
    max-height: 60vh;
    overflow-y: auto;
}

.pc-modal-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--navy);
    display: flex;
    gap: 0.75rem;
    justify-content: flex-end;
}

/* ══ FORM FIELDS ══ */
.pc-field-group {
    margin-bottom: 1.5rem;
}

.pc-field-label {
    display: block;
    font-weight: 500;
    color: var(--gray-200);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.pc-field-input {
    width: 100%;
    padding: 0.75rem;
    background: var(--navy);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius);
    color: var(--gray-100);
    transition: var(--transition);
    font-size: 0.9rem;
}

.pc-field-input:focus {
    outline: none;
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
}

.pc-field-input::placeholder {
    color: var(--gray-500);
}

.pc-input-wrap {
    position: relative;
}

.pc-input-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-500);
    z-index: 1;
}

.pc-input-wrap .pc-field-input {
    padding-left: 2.5rem;
}

.select-wrap::after {
    content: '\f107';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-500);
    pointer-events: none;
}

.select-wrap {
    position: relative;
}

.select-wrap select {
    appearance: none;
    background: var(--navy);
    border: 1px solid var(--navy);
    border-radius: var(--border-radius);
    color: var(--gray-100);
    padding: 0.75rem;
    width: 100%;
    cursor: pointer;
    transition: var(--transition);
}

.select-wrap select:focus {
    outline: none;
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
}

/* ══ UTILITIES ══ */
.row {
    display: flex;
    gap: 1rem;
    margin: 0 -0.5rem;
}

.col {
    flex: 1;
    padding: 0 0.5rem;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ══ RESPONSIVE ══ */
@media (max-width: 768px) {
    .pc-sidebar {
        width: 100%;
        z-index: 1001;
    }

    .pc-main {
        margin-left: 0;
    }

    .pc-menu-btn {
        display: flex !important;
    }

    .pc-topbar {
        padding: 1rem;
    }

    .pc-topbar-left {
        gap: 0.75rem;
    }

    .pc-page-title {
        font-size: 1.25rem;
    }

    .pc-body {
        padding: 1rem;
    }

    .stat-grid {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .pc-card-header {
        padding: 1rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .pc-card-title {
        font-size: 1.1rem;
    }

    .search-wrap input {
        width: 200px;
    }

    .pc-table {
        font-size: 0.8rem;
    }

    .pc-table th,
    .pc-table td {
        padding: 0.75rem 0.5rem;
    }

    .emp-cell {
        gap: 0.5rem;
    }

    .emp-avatar {
        width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }

    .emp-name {
        font-size: 0.8rem;
    }

    .emp-sub {
        font-size: 0.7rem;
    }

    .pc-modal {
        width: 95%;
        margin: 1rem;
    }

    .pc-modal-body {
        padding: 1rem;
    }

    .pc-modal-footer {
        padding: 1rem;
        flex-direction: column;
    }

    .btn-pc {
        width: 100%;
        justify-content: center;
    }
}

@media (min-width: 769px) {
    .pc-sidebar {
        transform: translateX(0);
    }

    .pc-main {
        margin-left: 280px;
    }

    .pc-overlay {
        display: none;
    }
}
    </style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<?php include 'sidebar.php'; ?>
<div class="pc-overlay" id="pcOverlay" onclick="closeSidebar()"></div>

<!-- ══ MAIN ══ -->
<div class="pc-main">

    <!-- Topbar -->
    <header class="pc-topbar">
        <div class="pc-topbar-left">
            <button class="pc-menu-btn" style="display:flex" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <div class="pc-page-title">Suppliers</div>
                <div class="pc-page-sub">Manage supplier information and contacts</div>
            </div>
        </div>
        <div class="pc-topbar-right">
            <div class="pc-topbar-date">
                <i class="fas fa-calendar-days"></i>
                <span id="todayDate"></span>
            </div>
            <button class="btn-pc btn-pc-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add Supplier
            </button>
        </div>
    </header>

    <!-- Body -->
    <div class="pc-body">

        <!-- Flash message -->
        <?php if ($flash): ?>
        <div class="pc-flash <?= escape($flash['type']) ?>">
            <i class="fas fa-<?= $flash['type']==='success' ? 'circle-check' : 'circle-exclamation' ?>"></i>
            <?= escape($flash['message']) ?>
        </div>
        <?php endif; ?>

        <!-- Stats -->
        <?php
        $totalSuppliers = count($suppliers);
        $companies = array_unique(array_column($suppliers, 'company'));
        $totalCompanies = count(array_filter($companies));
        $suppliersWithPhone = count(array_filter($suppliers, fn($s) => !empty($s['phone'])));
        ?>
        <div class="stat-grid">
            <div class="stat-card" style="--sc-color:#14b8a6;--sc-bg:rgba(13,148,136,.15);animation-delay:.05s;">
                <div class="stat-card-top">
                    <div class="stat-icon"><i class="fas fa-truck"></i></div>
                </div>
                <div class="stat-number"><?= $totalSuppliers ?></div>
                <div class="stat-label">Total Suppliers</div>
            </div>
            <div class="stat-card" style="--sc-color:#fbbf24;--sc-bg:rgba(245,166,35,.12);animation-delay:.1s;">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(245,166,35,.12);color:#fbbf24;"><i class="fas fa-building"></i></div>
                </div>
                <div class="stat-number"><?= $totalCompanies ?></div>
                <div class="stat-label">Companies</div>
            </div>
            <div class="stat-card" style="--sc-color:#818cf8;--sc-bg:rgba(129,140,248,.12);animation-delay:.15s;">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(129,140,248,.12);color:#818cf8;"><i class="fas fa-phone"></i></div>
                </div>
                <div class="stat-number"><?= $suppliersWithPhone ?></div>
                <div class="stat-label">With Contact</div>
            </div>
        </div>

        <!-- Suppliers Table Card -->
        <div class="pc-card" style="animation:fadeUp .5s .2s ease both;">
            <div class="pc-card-header">
                <div class="pc-card-title">
                    <i class="fas fa-address-book"></i>
                    Supplier Directory
                    <span class="count-chip"><?= $totalSuppliers ?> suppliers</span>
                </div>
                <div class="search-wrap">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" id="supplierSearch" placeholder="Search suppliers…" oninput="filterTable()">
                </div>
            </div>

            <div class="pc-table-wrap">
                <table class="pc-table" id="suppliersTable">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Company</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($suppliers)): ?>
                        <tr>
                            <td colspan="4" class="pc-table-empty">
                                <i class="fas fa-users"></i>
                                No suppliers added yet. Add your first supplier to get started.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($suppliers as $supplier): ?>
                        <tr>
                            <td>
                                <div class="emp-cell">
                                    <div class="emp-avatar" style="background: linear-gradient(135deg, var(--teal), var(--teal-dark));">
                                        <?= strtoupper(substr(escape($supplier['name']), 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="emp-name"><?= escape($supplier['name']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="role-badge rb-default">
                                    <?= escape($supplier['company'] ?: 'Individual') ?>
                                </span>
                            </td>
                            <td>
                                <div class="emp-cell">
                                    <div class="emp-avatar" style="background: linear-gradient(135deg, var(--green), #10b981);">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <div class="emp-name"><?= escape($supplier['phone'] ?: 'No phone') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button class="btn-pc btn-pc-danger btn-sm" onclick="deleteSupplier(<?= $supplier['id'] ?>, '<?= escape($supplier['name']) ?>')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<!-- Add Supplier Modal -->
<div class="pc-modal-overlay" id="addModal">
    <div class="pc-modal">
        <div class="pc-modal-header">
            <div class="pc-modal-title">
                <i class="fas fa-plus"></i>
                Add New Supplier
            </div>
            <button class="pc-modal-close" onclick="closeAddModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <div class="pc-modal-body">
                <div class="pc-field-group">
                    <label class="pc-field-label">Supplier Name</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-user-tie pc-input-icon"></i>
                        <input type="text" name="name" class="pc-field-input" placeholder="Enter supplier name" required>
                    </div>
                </div>
                <div class="row" style="gap:1rem;">
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Phone Number</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-phone pc-input-icon"></i>
                                <input type="tel" name="phone" class="pc-field-input" placeholder="Enter phone number">
                            </div>
                        </div>
                    </div>
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Company (Optional)</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-building pc-input-icon"></i>
                                <input type="text" name="company" class="pc-field-input" placeholder="Enter company name">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pc-modal-footer">
                <button type="button" class="btn-pc btn-pc-ghost" onclick="closeAddModal()">Cancel</button>
                <button type="submit" class="btn-pc btn-pc-primary">Add Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Form (Hidden) -->
<form id="deleteForm" method="post" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="supplier_id" id="deleteSupplierId">
</form>

<script>
// Date display
document.getElementById('todayDate').textContent = new Date().toLocaleDateString('en-IN', { 
    day: 'numeric', month: 'short', year: 'numeric' 
});

// Modal functions
function openAddModal() { document.getElementById('addModal').classList.add('open'); }
function closeAddModal() { document.getElementById('addModal').classList.remove('open'); }

// Sidebar functions
function openSidebar() { 
    document.querySelector('.pc-sidebar').classList.add('open'); 
    document.getElementById('pcOverlay').classList.add('open'); 
}
function closeSidebar() { 
    document.querySelector('.pc-sidebar').classList.remove('open'); 
    document.getElementById('pcOverlay').classList.remove('open'); 
}

// Table filter
function filterTable() {
    const input = document.getElementById('supplierSearch');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('suppliersTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let match = false;
        for (let j = 0; j < cells.length; j++) {
            if (cells[j].textContent.toLowerCase().includes(filter)) {
                match = true;
                break;
            }
        }
        rows[i].style.display = match ? '' : 'none';
    }
}

// Delete supplier
function deleteSupplier(id, name) {
    if (confirm(`Delete supplier "${name}"? This action cannot be undone.`)) {
        document.getElementById('deleteSupplierId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

</body>
</html>
