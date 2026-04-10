<?php
require_once 'config.php';
requireLogin();
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="pc-sidebar" id="pcSidebar">

    <!-- Brand -->
    <div class="pc-brand">
        <div class="pc-brand-icon">
            <i class="fas fa-pills"></i>
        </div>
        <div class="pc-brand-text">
            <span class="pc-brand-name">Pharma<em>Care</em></span>
            <span class="pc-brand-sub">Premium Edition</span>
        </div>
        <button class="pc-close-btn" id="sidebarCloseBtn" onclick="closeSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Nav -->
    <nav class="pc-nav">
        <div class="pc-nav-label">Main Menu</div>
        <a href="dashboard.php" class="pc-nav-link <?php if($currentPage=='dashboard.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-gauge-high"></i></span>
            <span class="pc-nav-text">Dashboard</span>
            <?php if($currentPage=='dashboard.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="inventory.php" class="pc-nav-link <?php if($currentPage=='inventory.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-boxes-stacked"></i></span>
            <span class="pc-nav-text">Inventory</span>
            <?php if($currentPage=='inventory.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="sales.php" class="pc-nav-link <?php if($currentPage=='sales.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-bag-shopping"></i></span>
            <span class="pc-nav-text">Sales</span>
            <?php if($currentPage=='sales.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="reports.php" class="pc-nav-link <?php if($currentPage=='reports.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-chart-line"></i></span>
            <span class="pc-nav-text">Reports</span>
            <?php if($currentPage=='reports.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="change_password.php" class="pc-nav-link <?php if($currentPage=='change_password.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-user-edit"></i></span>
            <span class="pc-nav-text">Change Profile</span>
            <?php if($currentPage=='change_password.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>

        <?php if(userRole()==='admin'): ?>
        <div class="pc-nav-label" style="margin-top:1rem;">Administration</div>
        <a href="purchase.php" class="pc-nav-link <?php if($currentPage=='purchase.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-truck"></i></span>
            <span class="pc-nav-text">Purchase</span>
            <?php if($currentPage=='purchase.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="suppliers.php" class="pc-nav-link <?php if($currentPage=='suppliers.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-handshake"></i></span>
            <span class="pc-nav-text">Suppliers</span>
            <?php if($currentPage=='suppliers.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="employees.php" class="pc-nav-link <?php if($currentPage=='employees.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-user-tie"></i></span>
            <span class="pc-nav-text">Employees</span>
            <?php if($currentPage=='employees.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <a href="signup.php" class="pc-nav-link <?php if($currentPage=='signup.php') echo 'active'; ?>">
            <span class="pc-nav-icon"><i class="fas fa-user-plus"></i></span>
            <span class="pc-nav-text">Add User</span>
            <?php if($currentPage=='signup.php'): ?><span class="pc-nav-dot"></span><?php endif; ?>
        </a>
        <?php endif; ?>
    </nav>

    <!-- User profile at bottom -->
    <div class="pc-user">
        <div class="pc-user-avatar">
            <?php echo strtoupper(substr(escape($user['fullname']), 0, 1)); ?>
        </div>
        <div class="pc-user-info">
            <div class="pc-user-name"><?php echo escape($user['fullname']); ?></div>
            <div class="pc-user-role"><?php echo ucfirst(escape($user['role'])); ?></div>
        </div>
        <a href="logout.php" class="pc-logout-btn" title="Logout">
            <i class="fas fa-arrow-right-from-bracket"></i>
        </a>
    </div>

</aside>

<!-- Overlay for mobile -->
<div class="pc-overlay" id="pcOverlay" onclick="closeSidebar()"></div>
