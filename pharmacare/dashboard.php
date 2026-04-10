<?php
require_once 'config.php';
requireLogin();

$stats = [
    'medicines' => $pdo->query('SELECT COUNT(*) FROM medicines')->fetchColumn(),
    'suppliers' => $pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
    'employees' => $pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn(),
    'sales' => $pdo->query('SELECT COUNT(*) FROM sales')->fetchColumn(),
];

$lowStock = $pdo->prepare('SELECT COUNT(*) FROM medicines WHERE quantity <= low_stock_threshold');
$lowStock->execute();
$lowStockCount = $lowStock->fetchColumn();

$expiringSoon = $pdo->prepare('SELECT COUNT(*) FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)');
$expiringSoon->execute();
$expiryCount = $expiringSoon->fetchColumn();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — PharmaCare Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    :root {
        --teal:        #0d9488;
        --teal-light:  #14b8a6;
        --teal-dark:   #0f766e;
        --navy:        #0f1a2e;
        --navy-mid:    #162033;
        --navy-card:   #1a2744;
        --navy-border: rgba(255,255,255,0.08);
        --gold:        #f5a623;
        --gold-light:  #fbbf24;
        --text-main:   #e2e8f0;
        --text-muted:  rgba(255,255,255,0.45);
        --sidebar-w:   270px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Outfit', sans-serif;
        background: var(--navy);
        color: var(--text-main);
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* ════════════════════════════════
       SIDEBAR
    ════════════════════════════════ */
    .pc-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--navy-mid);
        border-right: 1px solid var(--navy-border);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        transition: transform .35s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
    }

    /* Brand */
    .pc-brand {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: 1.5rem 1.25rem 1.25rem;
        border-bottom: 1px solid var(--navy-border);
        flex-shrink: 0;
    }
    .pc-brand-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, var(--teal), var(--teal-dark));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1rem;
        box-shadow: 0 0 18px rgba(13,148,136,.45);
        flex-shrink: 0;
    }
    .pc-brand-text { flex: 1; min-width: 0; }
    .pc-brand-name {
        display: block;
        font-size: 1.05rem; font-weight: 700;
        color: white; letter-spacing: -.01em;
        white-space: nowrap;
    }
    .pc-brand-name em { color: var(--teal-light); font-style: normal; }
    .pc-brand-sub {
        display: block;
        font-size: .65rem; font-weight: 600;
        color: rgba(255,255,255,.3);
        text-transform: uppercase; letter-spacing: .1em;
        margin-top: .1rem;
    }
    .pc-close-btn {
        display: none;
        background: none; border: none;
        color: rgba(255,255,255,.4);
        font-size: 1rem; cursor: pointer;
        padding: .25rem;
        transition: color .2s;
    }
    .pc-close-btn:hover { color: white; }

    /* Nav */
    .pc-nav {
        flex: 1;
        padding: 1.25rem .85rem;
        overflow-y: auto;
        scrollbar-width: none;
    }
    .pc-nav::-webkit-scrollbar { display: none; }

    .pc-nav-label {
        font-size: .6rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .15em;
        color: rgba(255,255,255,.22);
        padding: 0 .5rem;
        margin-bottom: .5rem;
    }

    .pc-nav-link {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: .7rem .9rem;
        border-radius: 12px;
        text-decoration: none;
        color: rgba(255,255,255,.5);
        font-size: .875rem; font-weight: 500;
        margin-bottom: .2rem;
        position: relative;
        transition: all .25s ease;
    }
    .pc-nav-link:hover {
        background: rgba(255,255,255,.05);
        color: rgba(255,255,255,.85);
    }
    .pc-nav-link.active {
        background: rgba(13,148,136,.15);
        color: var(--teal-light);
        border: 1px solid rgba(13,148,136,.2);
    }
    .pc-nav-icon {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem;
        background: rgba(255,255,255,.05);
        flex-shrink: 0;
        transition: all .25s ease;
    }
    .pc-nav-link:hover .pc-nav-icon {
        background: rgba(255,255,255,.09);
    }
    .pc-nav-link.active .pc-nav-icon {
        background: rgba(13,148,136,.25);
        color: var(--teal-light);
    }
    .pc-nav-text { flex: 1; }
    .pc-nav-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--teal-light);
        box-shadow: 0 0 8px var(--teal-light);
        flex-shrink: 0;
    }

    /* User block */
    .pc-user {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: 1rem 1.1rem;
        border-top: 1px solid var(--navy-border);
        flex-shrink: 0;
        background: rgba(0,0,0,.15);
    }
    .pc-user-avatar {
        width: 38px; height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--teal), var(--teal-dark));
        display: flex; align-items: center; justify-content: center;
        font-size: .95rem; font-weight: 700; color: white;
        flex-shrink: 0;
    }
    .pc-user-info { flex: 1; min-width: 0; }
    .pc-user-name {
        font-size: .82rem; font-weight: 600;
        color: var(--text-main);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .pc-user-role {
        font-size: .68rem; color: var(--text-muted);
        text-transform: capitalize;
    }
    .pc-logout-btn {
        width: 34px; height: 34px;
        border-radius: 9px;
        background: rgba(239,68,68,.1);
        border: 1px solid rgba(239,68,68,.2);
        display: flex; align-items: center; justify-content: center;
        color: #f87171; font-size: .82rem;
        text-decoration: none;
        flex-shrink: 0;
        transition: all .25s ease;
    }
    .pc-logout-btn:hover {
        background: rgba(239,68,68,.25);
        color: #fca5a5;
        transform: translateX(2px);
    }

    /* Overlay */
    .pc-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.55);
        z-index: 999;
        backdrop-filter: blur(2px);
    }

    /* ════════════════════════════════
       MAIN CONTENT
    ════════════════════════════════ */
    .pc-main {
        margin-left: var(--sidebar-w);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background:
            radial-gradient(ellipse 700px 500px at 90% 0%, rgba(13,148,136,.07) 0%, transparent 60%),
            radial-gradient(ellipse 500px 400px at 5% 80%, rgba(13,148,136,.05) 0%, transparent 55%),
            var(--navy);
    }

    /* Top bar */
    .pc-topbar {
        position: sticky; top: 0;
        display: flex; align-items: center; justify-content: space-between;
        padding: 1rem 2rem;
        background: rgba(15,26,46,.85);
        backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--navy-border);
        z-index: 100;
    }
    .pc-topbar-left { display: flex; align-items: center; gap: 1rem; }
    .pc-menu-btn {
        display: none;
        width: 38px; height: 38px;
        border-radius: 10px;
        background: rgba(255,255,255,.06);
        border: 1px solid var(--navy-border);
        color: var(--text-main);
        align-items: center; justify-content: center;
        cursor: pointer; font-size: .95rem;
        transition: background .2s;
    }
    .pc-menu-btn:hover { background: rgba(255,255,255,.1); }
    .pc-page-title {
        font-size: 1.15rem; font-weight: 700;
        color: white; letter-spacing: -.01em;
    }
    .pc-page-sub { font-size: .78rem; color: var(--text-muted); }
    .pc-topbar-right { display: flex; align-items: center; gap: .75rem; }
    .pc-topbar-date {
        font-size: .78rem; color: var(--text-muted);
        padding: .4rem .85rem;
        background: rgba(255,255,255,.04);
        border: 1px solid var(--navy-border);
        border-radius: 8px;
    }
    .pc-topbar-date i { color: var(--teal-light); margin-right: .4rem; }
    .pc-notif {
        width: 36px; height: 36px;
        border-radius: 9px;
        background: rgba(255,255,255,.05);
        border: 1px solid var(--navy-border);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted); font-size: .85rem;
        cursor: pointer; position: relative;
        transition: all .2s;
    }
    .pc-notif:hover { background: rgba(255,255,255,.09); color: white; }
    .pc-notif-badge {
        position: absolute; top: -4px; right: -4px;
        width: 14px; height: 14px;
        background: #ef4444;
        border-radius: 50%;
        font-size: .55rem; font-weight: 700; color: white;
        display: flex; align-items: center; justify-content: center;
        border: 2px solid var(--navy);
    }

    /* Page body */
    .pc-body { padding: 2rem; flex: 1; }

    /* ── Stats cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: 18px;
        padding: 1.5rem 1.5rem 1.25rem;
        position: relative;
        overflow: hidden;
        transition: all .3s ease;
        animation: fadeUp .5s ease both;
    }
    .stat-card:nth-child(1) { animation-delay: .05s; }
    .stat-card:nth-child(2) { animation-delay: .1s; }
    .stat-card:nth-child(3) { animation-delay: .15s; }
    .stat-card:nth-child(4) { animation-delay: .2s; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        border-radius: 18px 18px 0 0;
        background: var(--sc-color, var(--teal));
        opacity: .7;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(255,255,255,.14);
        box-shadow: 0 16px 40px rgba(0,0,0,.25);
    }
    .stat-card-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 1rem; }
    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        background: var(--sc-bg, rgba(13,148,136,.15));
        color: var(--sc-color, var(--teal-light));
        flex-shrink: 0;
    }
    .stat-trend {
        font-size: .7rem; font-weight: 600;
        padding: .25rem .6rem;
        border-radius: 20px;
        background: rgba(16,185,129,.12);
        color: #34d399;
    }
    .stat-number {
        font-size: 2.2rem; font-weight: 800;
        color: white; line-height: 1;
        margin-bottom: .35rem;
        letter-spacing: -.03em;
    }
    .stat-label {
        font-size: .8rem; color: var(--text-muted); font-weight: 400;
    }

    /* ── Content grid ── */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }
    .pc-card {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: 18px;
        overflow: hidden;
        animation: fadeUp .5s .25s ease both;
        transition: border-color .3s;
    }
    .pc-card:hover { border-color: rgba(255,255,255,.13); }
    .pc-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--navy-border);
    }
    .pc-card-title {
        display: flex; align-items: center; gap: .6rem;
        font-size: .95rem; font-weight: 600; color: white;
    }
    .pc-card-title i { color: var(--teal-light); font-size: .85rem; }
    .pc-card-body { padding: 1.5rem; }

    /* Alert items */
    .alert-item {
        display: flex; align-items: flex-start; gap: 1rem;
        padding: 1rem 1.1rem;
        border-radius: 12px;
        margin-bottom: .85rem;
        border: 1px solid;
        transition: all .25s;
    }
    .alert-item:last-child { margin-bottom: 0; }
    .alert-item.warn {
        background: rgba(245,166,35,.07);
        border-color: rgba(245,166,35,.2);
    }
    .alert-item.danger {
        background: rgba(239,68,68,.07);
        border-color: rgba(239,68,68,.2);
    }
    .alert-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .alert-item.warn .alert-icon { background: rgba(245,166,35,.15); color: var(--gold-light); }
    .alert-item.danger .alert-icon { background: rgba(239,68,68,.15); color: #f87171; }
    .alert-title { font-size: .85rem; font-weight: 600; color: white; margin-bottom: .2rem; }
    .alert-desc { font-size: .78rem; color: var(--text-muted); }
    .alert-count {
        margin-left: auto;
        font-size: 1.1rem; font-weight: 800;
        flex-shrink: 0;
    }
    .alert-item.warn .alert-count { color: var(--gold-light); }
    .alert-item.danger .alert-count { color: #f87171; }

    /* Quick action buttons */
    .quick-actions { display: flex; flex-direction: column; gap: .75rem; }
    .qa-btn {
        display: flex; align-items: center; gap: 1rem;
        padding: .95rem 1.1rem;
        border-radius: 12px;
        text-decoration: none;
        border: 1px solid var(--navy-border);
        background: rgba(255,255,255,.03);
        color: var(--text-main);
        font-size: .875rem; font-weight: 500;
        transition: all .3s ease;
    }
    .qa-btn:hover {
        background: rgba(13,148,136,.12);
        border-color: rgba(13,148,136,.3);
        color: white;
        transform: translateX(4px);
    }
    .qa-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
        background: rgba(255,255,255,.06);
        color: var(--teal-light);
        transition: all .3s;
    }
    .qa-btn:hover .qa-icon { background: rgba(13,148,136,.2); }
    .qa-label { flex: 1; }
    .qa-label strong { display: block; font-size: .875rem; font-weight: 600; color: white; }
    .qa-label span { font-size: .72rem; color: var(--text-muted); }
    .qa-arrow { color: var(--text-muted); font-size: .75rem; transition: transform .3s; }
    .qa-btn:hover .qa-arrow { transform: translateX(3px); color: var(--teal-light); }

    /* Recent sales table */
    .pc-table-wrap { overflow-x: auto; }
    .pc-table { width: 100%; border-collapse: collapse; }
    .pc-table th {
        font-size: .7rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .1em;
        color: var(--text-muted);
        padding: .65rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--navy-border);
    }
    .pc-table td {
        padding: .85rem 1rem;
        font-size: .83rem; color: var(--text-main);
        border-bottom: 1px solid rgba(255,255,255,.04);
    }
    .pc-table tbody tr:last-child td { border-bottom: none; }
    .pc-table tbody tr { transition: background .2s; }
    .pc-table tbody tr:hover td { background: rgba(255,255,255,.025); }
    .badge-status {
        font-size: .65rem; font-weight: 600;
        padding: .25rem .65rem; border-radius: 20px;
        text-transform: uppercase; letter-spacing: .05em;
    }
    .badge-paid { background: rgba(16,185,129,.12); color: #34d399; border: 1px solid rgba(16,185,129,.2); }
    .badge-pending { background: rgba(245,166,35,.12); color: var(--gold-light); border: 1px solid rgba(245,166,35,.2); }
    .empty-row { text-align: center; padding: 2.5rem; color: var(--text-muted); font-size: .85rem; }
    .empty-row i { display: block; font-size: 1.5rem; margin-bottom: .5rem; color: rgba(255,255,255,.1); }

    /* Responsive */
    @media (max-width: 1200px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 900px) {
        .content-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .pc-sidebar { transform: translateX(-100%); }
        .pc-sidebar.open { transform: translateX(0); box-shadow: 8px 0 40px rgba(0,0,0,.4); }
        .pc-overlay.open { display: block; }
        .pc-close-btn { display: flex; }
        .pc-main { margin-left: 0; }
        .pc-menu-btn { display: flex; }
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .pc-body { padding: 1.25rem; }
        .pc-topbar { padding: .85rem 1.25rem; }
        .pc-topbar-date { display: none; }
    }
    @media (max-width: 480px) {
        .stat-grid { grid-template-columns: 1fr 1fr; gap: .85rem; }
        .stat-number { font-size: 1.7rem; }
    }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="pc-overlay"></div>
<div class="pc-main">

    <!-- Top bar -->
    <header class="pc-topbar">
        <div class="pc-topbar-left">
            <button class="pc-menu-btn" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
            <div>
                <div class="pc-page-title">Dashboard</div>
                <div class="pc-page-sub">Welcome back, <?php echo escape(currentUser()['fullname']); ?></div>
            </div>
        </div>
        <div class="pc-topbar-right">
            <div class="pc-topbar-date">
                <i class="fas fa-calendar-days"></i>
                <span id="todayDate"></span>
            </div>
            <div class="pc-notif">
                <i class="fas fa-bell"></i>
                <?php if($lowStockCount + $expiryCount > 0): ?>
                <span class="pc-notif-badge"><?php echo $lowStockCount + $expiryCount; ?></span>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Body -->
    <div class="pc-body">

        <!-- Stats -->
        <div class="stat-grid">
            <div class="stat-card" style="--sc-color:#14b8a6;--sc-bg:rgba(13,148,136,.15);">
                <div class="stat-card-top">
                    <div class="stat-icon"><i class="fas fa-boxes-stacked"></i></div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> Active</div>
                </div>
                <div class="stat-number"><?php echo escape($stats['medicines']); ?></div>
                <div class="stat-label">Total Medicines</div>
            </div>
            <div class="stat-card" style="--sc-color:#818cf8;--sc-bg:rgba(129,140,248,.12);">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(129,140,248,.15);color:#818cf8;"><i class="fas fa-handshake"></i></div>
                </div>
                <div class="stat-number"><?php echo escape($stats['suppliers']); ?></div>
                <div class="stat-label">Suppliers</div>
            </div>
            <div class="stat-card" style="--sc-color:#34d399;--sc-bg:rgba(16,185,129,.12);">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(16,185,129,.12);color:#34d399;"><i class="fas fa-user-tie"></i></div>
                </div>
                <div class="stat-number"><?php echo escape($stats['employees']); ?></div>
                <div class="stat-label">Employees</div>
            </div>
            <div class="stat-card" style="--sc-color:#fbbf24;--sc-bg:rgba(245,166,35,.12);">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(245,166,35,.12);color:#fbbf24;"><i class="fas fa-bag-shopping"></i></div>
                </div>
                <div class="stat-number"><?php echo escape($stats['sales']); ?></div>
                <div class="stat-label">Total Sales</div>
            </div>
        </div>

        <!-- Middle row: Alerts + Quick Actions -->
        <div class="content-grid">

            <!-- Alerts -->
            <div class="pc-card">
                <div class="pc-card-header">
                    <div class="pc-card-title">
                        <i class="fas fa-triangle-exclamation"></i> Active Alerts
                    </div>
                    <?php if($lowStockCount + $expiryCount > 0): ?>
                    <span style="font-size:.68rem;font-weight:600;background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.2);padding:.2rem .6rem;border-radius:20px;">
                        <?php echo $lowStockCount + $expiryCount; ?> issues
                    </span>
                    <?php endif; ?>
                </div>
                <div class="pc-card-body">
                    <div class="alert-item warn">
                        <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <div class="alert-title">Low Stock Alert</div>
                            <div class="alert-desc"><?php echo escape($lowStockCount); ?> medicines are running low</div>
                        </div>
                        <div class="alert-count"><?php echo escape($lowStockCount); ?></div>
                    </div>
                    <div class="alert-item danger">
                        <div class="alert-icon"><i class="fas fa-calendar-times"></i></div>
                        <div>
                            <div class="alert-title">Expiry Alert</div>
                            <div class="alert-desc"><?php echo escape($expiryCount); ?> medicines expiring soon</div>
                        </div>
                        <div class="alert-count"><?php echo escape($expiryCount); ?></div>
                    </div>
                </div>
            </div>
            <!-- Quick Actions -->
            <div class="pc-card">
                <div class="pc-card-header">
                    <div class="pc-card-title">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </div>
                </div>
                <div class="pc-card-body">
                    <div class="quick-actions">
                        <a href="inventory.php" class="qa-btn">
                            <span class="qa-icon"><i class="fas fa-boxes-stacked"></i></span>
                            <span class="qa-label">
                                <strong>Manage Inventory</strong>
                                <span>View and update stock levels</span>
                            </span>
                            <span class="qa-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <a href="sales.php" class="qa-btn">
                            <span class="qa-icon"><i class="fas fa-bag-shopping"></i></span>
                            <span class="qa-label">
                                <strong>Process Sales</strong>
                                <span>Record new transactions</span>
                            </span>
                            <span class="qa-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <a href="suppliers.php" class="qa-btn">
                            <span class="qa-icon"><i class="fas fa-handshake"></i></span>
                            <span class="qa-label">
                                <strong>Manage Suppliers</strong>
                                <span>Add or update supplier info</span>
                            </span>
                            <span class="qa-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set today's date
    const today = new Date();
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('todayDate').textContent = today.toLocaleDateString('en-US', options);
});

function openSidebar() {
    document.getElementById('pcSidebar').classList.add('open');
    document.querySelector('.pc-overlay').classList.add('open');
}

function closeSidebar() {
    document.getElementById('pcSidebar').classList.remove('open');
    document.querySelector('.pc-overlay').classList.remove('open');
}
</script>
</body>
</html>
