<?php
require_once 'config.php';
requireLogin();

// Get date range from GET parameters or default to current month
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-t');

// Sales report
$salesStmt = $pdo->prepare('
    SELECT
        COUNT(*) as total_sales,
        SUM(total_price) as total_revenue,
        AVG(total_price) as avg_sale,
        SUM(quantity) as total_items_sold
    FROM sales
    WHERE created_at BETWEEN ? AND ?
');
$salesStmt->execute([$startDate, $endDate]);
$salesData = $salesStmt->fetch(PDO::FETCH_ASSOC);

// Top selling medicines
$topMedicines = $pdo->prepare('
    SELECT
        m.name,
        SUM(s.quantity) as total_quantity,
        SUM(s.total_price) as total_revenue
    FROM sales s
    JOIN medicines m ON s.medicine_id = m.id
    WHERE s.created_at BETWEEN ? AND ?
    GROUP BY m.id, m.name
    ORDER BY total_quantity DESC
    LIMIT 10
');
$topMedicines->execute([$startDate, $endDate]);
$topSelling = $topMedicines->fetchAll(PDO::FETCH_ASSOC);

// Low stock medicines
$lowStockMedicines = $pdo->query('
    SELECT name, quantity, low_stock_threshold
    FROM medicines
    WHERE quantity <= low_stock_threshold
    ORDER BY quantity ASC
')->fetchAll(PDO::FETCH_ASSOC);

// Expiring soon medicines
$expiringMedicines = $pdo->prepare('
    SELECT name, expiry_date, quantity
    FROM medicines
    WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY expiry_date ASC
');
$expiringMedicines->execute();
$expiringSoon = $expiringMedicines->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports — PharmaCare Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    /* ══════════════════════════════════════
       DESIGN TOKENS
    ══════════════════════════════════════ */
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
        --red:         #ef4444;
        --green:       #10b981;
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

    /* ══════════════════════════════════════
       SIDEBAR
    ══════════════════════════════════════ */
    .pc-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--navy-mid);
        border-right: 1px solid var(--navy-border);
        display: flex; flex-direction: column;
        z-index: 1000;
        transition: transform .35s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
    }
    .pc-brand {
        display: flex; align-items: center; gap: .85rem;
        padding: 1.5rem 1.25rem 1.25rem;
        border-bottom: 1px solid var(--navy-border); flex-shrink: 0;
    }
    .pc-brand-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, var(--teal), var(--teal-dark));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1rem;
        box-shadow: 0 0 18px rgba(13,148,136,.45); flex-shrink: 0;
    }
    .pc-brand-text { flex: 1; min-width: 0; }
    .pc-brand-name { display: block; font-size: 1.05rem; font-weight: 700; color: white; letter-spacing: -.01em; white-space: nowrap; }
    .pc-brand-name em { color: var(--teal-light); font-style: normal; }
    .pc-brand-sub  { display: block; font-size: .65rem; font-weight: 600; color: rgba(255,255,255,.3); text-transform: uppercase; letter-spacing: .1em; margin-top: .1rem; }
    .pc-close-btn  { display: none; background: none; border: none; color: rgba(255,255,255,.4); font-size: 1rem; cursor: pointer; padding: .25rem; transition: color .2s; }
    .pc-close-btn:hover { color: white; }

    .pc-nav { flex: 1; padding: 1.25rem .85rem; overflow-y: auto; scrollbar-width: none; }
    .pc-nav::-webkit-scrollbar { display: none; }
    .pc-nav-label { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .15em; color: rgba(255,255,255,.22); padding: .75rem .5rem .35rem; }
    .pc-nav-link {
        display: flex; align-items: center; gap: .85rem;
        padding: .7rem .9rem; border-radius: 12px; text-decoration: none;
        color: rgba(255,255,255,.5); font-size: .875rem; font-weight: 500;
        margin-bottom: .2rem; border: 1px solid transparent; transition: all .25s ease;
    }
    .pc-nav-link:hover { background: rgba(255,255,255,.05); color: rgba(255,255,255,.85); }
    .pc-nav-link.active { background: rgba(13,148,136,.15); color: var(--teal-light); border-color: rgba(13,148,136,.2); }
    .pc-nav-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: .85rem; background: rgba(255,255,255,.05); flex-shrink: 0; transition: all .25s; }
    .pc-nav-link:hover .pc-nav-icon { background: rgba(255,255,255,.09); }
    .pc-nav-link.active .pc-nav-icon { background: rgba(13,148,136,.25); color: var(--teal-light); }
    .pc-nav-text { flex: 1; }
    .pc-nav-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal-light); box-shadow: 0 0 8px var(--teal-light); flex-shrink: 0; }

    .pc-user { display: flex; align-items: center; gap: .85rem; padding: 1rem 1.1rem; border-top: 1px solid var(--navy-border); flex-shrink: 0; background: rgba(0,0,0,.15); }
    .pc-user-avatar { width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, var(--teal), var(--teal-dark)); display: flex; align-items: center; justify-content: center; font-size: .95rem; font-weight: 700; color: white; flex-shrink: 0; }
    .pc-user-info { flex: 1; min-width: 0; }
    .pc-user-name { font-size: .82rem; font-weight: 600; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pc-user-role { font-size: .68rem; color: var(--text-muted); text-transform: capitalize; }
    .pc-logout-btn { width: 34px; height: 34px; border-radius: 9px; background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.2); display: flex; align-items: center; justify-content: center; color: #f87171; font-size: .82rem; text-decoration: none; flex-shrink: 0; transition: all .25s; }
    .pc-logout-btn:hover { background: rgba(239,68,68,.25); color: #fca5a5; transform: translateX(2px); }

    /* ══════════════════════════════════════
       LAYOUT
    ══════════════════════════════════════ */
    .pc-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 999; backdrop-filter: blur(2px); }
    .pc-main {
        margin-left: var(--sidebar-w); min-height: 100vh;
        display: flex; flex-direction: column;
        background:
            radial-gradient(ellipse 700px 500px at 90% 0%, rgba(13,148,136,.07) 0%, transparent 60%),
            radial-gradient(ellipse 500px 400px at 5% 80%, rgba(13,148,136,.05) 0%, transparent 55%),
            var(--navy);
    }

    /* ══════════════════════════════════════
       TOPBAR
    ══════════════════════════════════════ */
    .pc-topbar {
        position: sticky; top: 0;
        display: flex; align-items: center; justify-content: space-between;
        padding: 1rem 2rem;
        background: rgba(15,26,46,.85); backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--navy-border); z-index: 100;
    }
    .pc-topbar-left { display: flex; align-items: center; gap: 1rem; }
    .pc-menu-btn { display: none; width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.06); border: 1px solid var(--navy-border); color: var(--text-main); align-items: center; justify-content: center; cursor: pointer; font-size: .95rem; transition: background .2s; }
    .pc-menu-btn:hover { background: rgba(255,255,255,.1); }
    .pc-page-title { font-size: 1.15rem; font-weight: 700; color: white; letter-spacing: -.01em; }
    .pc-page-sub   { font-size: .78rem; color: var(--text-muted); }
    .pc-topbar-right { display: flex; align-items: center; gap: .75rem; }
    .pc-topbar-date { font-size: .78rem; color: var(--text-muted); padding: .4rem .85rem; background: rgba(255,255,255,.04); border: 1px solid var(--navy-border); border-radius: 8px; }
    .pc-topbar-date i { color: var(--teal-light); margin-right: .4rem; }

    /* ══════════════════════════════════════
       BODY & CARDS
    ══════════════════════════════════════ */
    .pc-body { padding: 2rem; flex: 1; }

    .pc-card { background: var(--navy-card); border: 1px solid var(--navy-border); border-radius: 18px; overflow: hidden; transition: border-color .3s; }
    .pc-card:hover { border-color: rgba(255,255,255,.13); }
    .pc-card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--navy-border); }
    .pc-card-title  { display: flex; align-items: center; gap: .6rem; font-size: .95rem; font-weight: 600; color: white; }
    .pc-card-title i { color: var(--teal-light); font-size: .85rem; }
    .pc-card-body  { padding: 1.5rem; }

    /* ══════════════════════════════════════
       STAT CARDS
    ══════════════════════════════════════ */
    .stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.25rem; margin-bottom: 1.75rem; }
    .stat-card {
        background: var(--navy-card); border: 1px solid var(--navy-border);
        border-radius: 18px; padding: 1.5rem 1.5rem 1.25rem;
        position: relative; overflow: hidden; transition: all .3s ease;
        animation: fadeUp .5s ease both;
    }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 18px 18px 0 0; background: var(--sc-color, var(--teal)); opacity: .7; }
    .stat-card:hover  { transform: translateY(-4px); border-color: rgba(255,255,255,.14); box-shadow: 0 16px 40px rgba(0,0,0,.25); }
    .stat-card-top    { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 1rem; }
    .stat-icon        { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; background: var(--sc-bg, rgba(13,148,136,.15)); color: var(--sc-color, var(--teal-light)); flex-shrink: 0; }
    .stat-number      { font-size: 2.2rem; font-weight: 800; color: white; line-height: 1; margin-bottom: .35rem; letter-spacing: -.03em; }
    .stat-label       { font-size: .8rem; color: var(--text-muted); }
    @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

    /* ══════════════════════════════════════
       TABLE
    ══════════════════════════════════════ */
    .pc-table-wrap { overflow-x: auto; }
    .pc-table { width: 100%; border-collapse: collapse; }
    .pc-table th { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; color: var(--text-muted); padding: .65rem 1.25rem; text-align: left; border-bottom: 1px solid var(--navy-border); white-space: nowrap; }
    .pc-table td { padding: .9rem 1.25rem; font-size: .85rem; color: var(--text-main); border-bottom: 1px solid rgba(255,255,255,.04); vertical-align: middle; }
    .pc-table tbody tr:last-child td { border-bottom: none; }
    .pc-table tbody tr { transition: background .2s; animation: fadeUp .35s ease both; }
    .pc-table tbody tr:hover td { background: rgba(255,255,255,.025); }
    .pc-table-empty { text-align: center; padding: 3.5rem; color: var(--text-muted); font-size: .875rem; }
    .pc-table-empty i { display: block; font-size: 2.5rem; margin-bottom: .85rem; opacity: .2; }

    /* Content grid */
    .content-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }

    /* ══════════════════════════════════════
       EMPLOYEE CELLS
    ══════════════════════════════════════ */
    .emp-cell { display: flex; align-items: center; gap: .85rem; }
    .emp-avatar { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: .95rem; font-weight: 700; color: white; flex-shrink: 0; }
    .emp-name  { font-weight: 600; color: white; font-size: .875rem; }
    .emp-sub   { font-size: .75rem; color: var(--text-muted); margin-top: .1rem; }

    /* Role badges */
    .role-badge { font-size: .68rem; font-weight: 600; padding: .28rem .75rem; border-radius: 20px; text-transform: uppercase; letter-spacing: .06em; display: inline-flex; align-items: center; gap: .35rem; }
    .role-badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
    .rb-pharmacist  { background: rgba(13,148,136,.15);  color: #14b8a6; border: 1px solid rgba(13,148,136,.25); }
    .rb-cashier     { background: rgba(245,166,35,.12);  color: #fbbf24; border: 1px solid rgba(245,166,35,.2);  }
    .rb-manager     { background: rgba(129,140,248,.12); color: #818cf8; border: 1px solid rgba(129,140,248,.2); }
    .rb-technician  { background: rgba(52,211,153,.12);  color: #34d399; border: 1px solid rgba(52,211,153,.2);  }
    .rb-intern      { background: rgba(251,146,60,.12);  color: #fb923c; border: 1px solid rgba(251,146,60,.2);  }
    .rb-default     { background: rgba(255,255,255,.07); color: var(--text-muted); border: 1px solid rgba(255,255,255,.1); }

    /* ══════════════════════════════════════
       SEARCH BAR
    ══════════════════════════════════════ */
    .search-wrap { display: flex; align-items: center; gap: .65rem; background: rgba(255,255,255,.05); border: 1px solid var(--navy-border); border-radius: 10px; padding: .5rem 1rem; transition: all .25s; }
    .search-wrap:focus-within { border-color: var(--teal); background: rgba(13,148,136,.08); box-shadow: 0 0 0 3px rgba(13,148,136,.12); }
    .search-wrap i { color: rgba(255,255,255,.25); font-size: .8rem; }
    .search-wrap input { background: none; border: none; outline: none; color: white; font-family: 'Outfit', sans-serif; font-size: .855rem; width: 200px; }
    .search-wrap input::placeholder { color: rgba(255,255,255,.2); }

    /* Count chip */
    .count-chip { font-size: .68rem; font-weight: 700; background: rgba(13,148,136,.15); color: var(--teal-light); border: 1px solid rgba(13,148,136,.2); padding: .2rem .65rem; border-radius: 20px; letter-spacing: .04em; }

    /* ══════════════════════════════════════
       BUTTONS
    ══════════════════════════════════════ */
    .btn-pc { display: inline-flex; align-items: center; gap: .5rem; padding: .6rem 1.2rem; border-radius: 10px; font-family: 'Outfit', sans-serif; font-size: .855rem; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .25s; white-space: nowrap; }
    .btn-pc-primary { background: linear-gradient(135deg, var(--teal), var(--teal-dark)); color: white; box-shadow: 0 4px 14px rgba(13,148,136,.3); }
    .btn-pc-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(13,148,136,.45); color: white; }
    .btn-pc-danger  { background: rgba(239,68,68,.1); color: #f87171; border: 1px solid rgba(239,68,68,.2); }
    .btn-pc-danger:hover  { background: rgba(239,68,68,.2); color: #fca5a5; }
    .btn-pc-ghost   { background: rgba(255,255,255,.05); color: var(--text-main); border: 1px solid var(--navy-border); }
    .btn-pc-ghost:hover   { background: rgba(255,255,255,.1); color: white; }
    .btn-pc-sm { padding: .36rem .85rem; font-size: .78rem; border-radius: 8px; }

    /* ══════════════════════════════════════
       FLASH
    ══════════════════════════════════════ */
    .pc-flash { display: flex; align-items: center; gap: .75rem; padding: .9rem 1.1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: .855rem; font-weight: 500; border: 1px solid; animation: fadeUp .4s ease both; }
    .pc-flash.success { background: rgba(16,185,129,.08); border-color: rgba(16,185,129,.25); color: #34d399; }
    .pc-flash.danger  { background: rgba(239,68,68,.08);  border-color: rgba(239,68,68,.25);  color: #f87171; }

    /* ══════════════════════════════════════
       MODALS
    ══════════════════════════════════════ */
    .pc-modal-overlay { position: fixed; inset: 0; z-index: 2000; background: rgba(0,0,0,.72); backdrop-filter: blur(6px); display: none; align-items: center; justify-content: center; padding: 1.5rem; }
    .pc-modal-overlay.open { display: flex; }
    .pc-modal { background: var(--navy-card); border: 1px solid rgba(255,255,255,.12); border-radius: 22px; width: 100%; max-width: 500px; box-shadow: 0 40px 80px rgba(0,0,0,.5); animation: modalIn .3s cubic-bezier(.34,1.56,.64,1) both; }
    @keyframes modalIn { from{opacity:0;transform:scale(.88) translateY(24px)} to{opacity:1;transform:none} }
    .pc-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 1.5rem 1.75rem; border-bottom: 1px solid var(--navy-border); }
    .pc-modal-title  { font-size: 1.05rem; font-weight: 700; color: white; display: flex; align-items: center; gap: .65rem; }
    .pc-modal-title i { color: var(--teal-light); }
    .pc-modal-close  { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,.06); border: 1px solid var(--navy-border); color: var(--text-muted); cursor: pointer; font-size: .85rem; display: flex; align-items: center; justify-content: center; transition: all .2s; }
    .pc-modal-close:hover { background: rgba(255,255,255,.12); color: white; }
    .pc-modal-body   { padding: 1.75rem; }
    .pc-modal-footer { display: flex; gap: .75rem; justify-content: flex-end; padding: 1.25rem 1.75rem; border-top: 1px solid var(--navy-border); }

    /* Form fields inside modal */
    .pc-field-group { display: flex; flex-direction: column; gap: .5rem; margin-bottom: 1.15rem; }
    .pc-field-group:last-child { margin-bottom: 0; }
    .pc-field-label { font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.5); text-transform: uppercase; letter-spacing: .08em; }
    .pc-input-wrap  { position: relative; }
    .pc-input-icon  { position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,.22); font-size: .8rem; pointer-events: none; transition: color .3s; }
    .pc-field-input { width: 100%; background: rgba(255,255,255,.05); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; padding: .75rem .9rem .75rem 2.5rem; font-size: .875rem; color: white; font-family: 'Outfit', sans-serif; outline: none; transition: all .3s; }
    .pc-field-input::placeholder { color: rgba(255,255,255,.2); }
    .pc-field-input:focus { border-color: var(--teal); background: rgba(13,148,136,.08); box-shadow: 0 0 0 3px rgba(13,148,136,.15); }
    .pc-field-input:focus + .pc-input-icon { color: var(--teal-light); }
    select.pc-field-input { padding-left: .9rem; appearance: none; -webkit-appearance: none; cursor: pointer; }
    .select-wrap { position: relative; }
    .select-wrap::after { content: '\f107'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; right: .9rem; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,.3); pointer-events: none; font-size: .8rem; }

    /* Confirm-delete modal specifics */
    .confirm-icon { width: 68px; height: 68px; border-radius: 18px; background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.2); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; color: #f87171; margin: 0 auto 1.25rem; }
    .confirm-body  { text-align: center; }
    .confirm-body h3 { font-size: 1rem; font-weight: 700; color: white; margin-bottom: .5rem; }
    .confirm-body p  { font-size: .83rem; color: var(--text-muted); }
    .confirm-body strong { color: var(--teal-light); }

    /* ════════════════════════════════
       MAIN CONTENT
    ════════════════════════════════ */
    .pc-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 999; backdrop-filter: blur(2px); }
    .pc-main {
        margin-left: var(--sidebar-w); min-height: 100vh;
        display: flex; flex-direction: column;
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
        background: rgba(15,26,46,.85); backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--navy-border);
        z-index: 100;
    }
    .pc-topbar-left { display: flex; align-items: center; gap: 1rem; }
    .pc-menu-btn {
        display: none; width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.06); border: 1px solid var(--navy-border); color: var(--text-main); align-items: center; justify-content: center; cursor: pointer; font-size: .95rem; transition: background .2s;
    }
    .pc-menu-btn:hover { background: rgba(255,255,255,.1); }
    .pc-page-title { font-size: 1.15rem; font-weight: 700; color: white; letter-spacing: -.01em; }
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
    .stat-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 1rem; }
    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        background: var(--sc-bg, rgba(13,148,136,.15));
        color: var(--sc-color, var(--teal-light));
        flex-shrink: 0;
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

    /* Table */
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
    .pc-table-empty { text-align: center; padding: 2.5rem; color: var(--text-muted); font-size: .85rem; }
    .pc-table-empty i { display: block; font-size: 1.5rem; margin-bottom: .5rem; color: rgba(255,255,255,.1); }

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
                <div class="pc-page-title">Reports</div>
                <div class="pc-page-sub">Generate and view pharmacy reports</div>
            </div>
        </div>
        <div class="pc-topbar-right">
            <div class="pc-topbar-date">
                <i class="fas fa-calendar-days"></i>
                <span id="todayDate"></span>
            </div>
        </div>
    </header>

    <!-- Body -->
    <div class="pc-body">

        <!-- Date Filter -->
        <div class="pc-card" style="margin-bottom: 1.5rem;">
            <div class="pc-card-header">
                <div class="pc-card-title">
                    <i class="fas fa-calendar"></i>
                    Report Period
                </div>
            </div>
            <div class="pc-card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label" style="color: var(--text-muted); font-size: .85rem;">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo escape($startDate); ?>" style="background: rgba(255,255,255,.05); border: 1px solid var(--navy-border); color: white;">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label" style="color: var(--text-muted); font-size: .85rem;">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo escape($endDate); ?>" style="background: rgba(255,255,255,.05); border: 1px solid var(--navy-border); color: white;">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2" style="background: var(--teal); border-color: var(--teal);">
                            <i class="fas fa-search me-2"></i>Generate Report
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="printReport()" style="border-color: var(--navy-border); color: var(--text-main);">
                            <i class="fas fa-print me-2"></i>Print
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sales Summary -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon" style="--sc-color: var(--teal); --sc-bg: rgba(13,148,136,.15);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo escape($salesData['total_sales'] ?? 0); ?></div>
                <div class="stat-label">Total Sales</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon" style="--sc-color: var(--gold); --sc-bg: rgba(245,166,35,.15);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="stat-number">$<?php echo number_format($salesData['total_revenue'] ?? 0, 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon" style="--sc-color: var(--teal-light); --sc-bg: rgba(20,184,166,.15);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-number">$<?php echo number_format($salesData['avg_sale'] ?? 0, 2); ?></div>
                <div class="stat-label">Avg Sale</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon" style="--sc-color: var(--gold-light); --sc-bg: rgba(251,191,36,.15);">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo escape($salesData['total_items_sold'] ?? 0); ?></div>
                <div class="stat-label">Items Sold</div>
            </div>
        </div>

        <div class="content-grid">

            <!-- Top Selling Medicines -->
            <div class="pc-card">
                <div class="pc-card-header">
                    <div class="pc-card-title">
                        <i class="fas fa-chart-bar"></i>
                        Top Selling Medicines
                    </div>
                </div>
                <div class="pc-card-body">
                    <?php if (empty($topSelling)): ?>
                        <div class="pc-table-empty">
                            <i class="fas fa-chart-bar"></i>
                            <p>No sales data available for the selected period.</p>
                        </div>
                    <?php else: ?>
                        <div class="pc-table-wrap">
                            <table class="pc-table">
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Quantity Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topSelling as $medicine): ?>
                                        <tr>
                                            <td><?php echo escape($medicine['name']); ?></td>
                                            <td><?php echo escape($medicine['total_quantity']); ?></td>
                                            <td>$<?php echo number_format($medicine['total_revenue'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <div class="pc-card">
                <div class="pc-card-header">
                    <div class="pc-card-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Low Stock Alert
                    </div>
                </div>
                <div class="pc-card-body">
                    <?php if (empty($lowStockMedicines)): ?>
                        <div class="pc-table-empty">
                            <i class="fas fa-check-circle"></i>
                            <p>All medicines are sufficiently stocked.</p>
                        </div>
                    <?php else: ?>
                        <div class="pc-table-wrap">
                            <table class="pc-table">
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Current Stock</th>
                                        <th>Threshold</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($lowStockMedicines as $medicine): ?>
                                        <tr>
                                            <td><?php echo escape($medicine['name']); ?></td>
                                            <td><?php echo escape($medicine['quantity']); ?></td>
                                            <td><?php echo escape($medicine['low_stock_threshold']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Expiring Soon -->
        <div class="pc-card" style="margin-top: 1.25rem;">
            <div class="pc-card-header">
                <div class="pc-card-title">
                    <i class="fas fa-clock"></i>
                    Expiring Soon (30 days)
                </div>
            </div>
            <div class="pc-card-body">
                <?php if (empty($expiringSoon)): ?>
                    <div class="pc-table-empty">
                        <i class="fas fa-calendar-check"></i>
                        <p>No medicines expiring in the next 30 days.</p>
                    </div>
                <?php else: ?>
                    <div class="pc-table-wrap">
                        <table class="pc-table">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Expiry Date</th>
                                    <th>Current Stock</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expiringSoon as $medicine): ?>
                                    <tr>
                                        <td><?php echo escape($medicine['name']); ?></td>
                                        <td><?php echo escape($medicine['expiry_date']); ?></td>
                                        <td><?php echo escape($medicine['quantity']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openSidebar() {
    document.querySelector('.pc-sidebar').classList.add('open');
    document.querySelector('.pc-overlay').classList.add('open');
}
function closeSidebar() {
    document.querySelector('.pc-sidebar').classList.remove('open');
    document.querySelector('.pc-overlay').classList.remove('open');
}

document.getElementById('todayDate').textContent = new Date().toLocaleDateString('en-US', { 
    weekday: 'short', 
    year: 'numeric', 
    month: 'short', 
    day: 'numeric' 
});

function printReport() {
    window.print();
}
</script>
</body>
</html>