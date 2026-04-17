<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = trim($_POST['name']);
        $batch = trim($_POST['batch']);
        $supplier_id = intval($_POST['supplier_id']);
        $purchase_price = floatval($_POST['purchase_price']);
        $sale_price = floatval($_POST['sale_price']);
        $quantity = intval($_POST['quantity']);
        $expiry_date = $_POST['expiry_date'];
        $low_stock_threshold = intval($_POST['low_stock_threshold']);

        $stmt = $pdo->prepare('INSERT INTO medicines (name, batch_number, supplier_id, purchase_price, sale_price, quantity, expiry_date, low_stock_threshold) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $batch, $supplier_id, $purchase_price, $sale_price, $quantity, $expiry_date, $low_stock_threshold]);
        flash('Medicine added successfully.');
        header('Location: inventory.php');
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = intval($_POST['medicine_id']);
        $name = trim($_POST['name']);
        $batch = trim($_POST['batch']);
        $supplier_id = intval($_POST['supplier_id']);
        $purchase_price = floatval($_POST['purchase_price']);
        $sale_price = floatval($_POST['sale_price']);
        $quantity = intval($_POST['quantity']);
        $expiry_date = $_POST['expiry_date'];
        $low_stock_threshold = intval($_POST['low_stock_threshold']);

        $stmt = $pdo->prepare('UPDATE medicines SET name = ?, batch_number = ?, supplier_id = ?, purchase_price = ?, sale_price = ?, quantity = ?, expiry_date = ?, low_stock_threshold = ? WHERE id = ?');
        $stmt->execute([$name, $batch, $supplier_id, $purchase_price, $sale_price, $quantity, $expiry_date, $low_stock_threshold, $id]);
        flash('Medicine updated successfully.');
        header('Location: inventory.php');
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['medicine_id']);
        $stmt = $pdo->prepare('DELETE FROM medicines WHERE id = ?');
        $stmt->execute([$id]);
        flash('Medicine deleted successfully.');
        header('Location: inventory.php');
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'update_quantity') {
        $id = intval($_POST['medicine_id']);
        $quantity = intval($_POST['quantity']);
        $stmt = $pdo->prepare('UPDATE medicines SET quantity = ? WHERE id = ?');
        $stmt->execute([$quantity, $id]);
        flash('Quantity updated successfully.');
        header('Location: inventory.php');
        exit;
    }
}

$flash = getFlash();
$medicines = $pdo->query('SELECT m.*, s.name AS supplier_name FROM medicines m LEFT JOIN suppliers s ON s.id = m.supplier_id ORDER BY m.name')->fetchAll(PDO::FETCH_ASSOC);
$suppliers = $pdo->query('SELECT * FROM suppliers ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

// Handle edit request
$editMedicine = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $pdo->prepare('SELECT * FROM medicines WHERE id = ?');
    $stmt->execute([$editId]);
    $editMedicine = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory — PharmaCare Premium</title>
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
    .stat-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.25rem; margin-bottom: 1.75rem; }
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
    .pc-modal-overlay { position: fixed; inset: 0; z-index: 2000; background: rgba(0,0,0,.72); backdrop-filter: blur(6px); display: none; align-items: center; justify-content: center; padding: 1.5rem; overflow-y: auto; }
    .pc-modal-overlay.open { display: flex; }
    body.modal-open { overflow: hidden; }    .pc-modal { background: var(--navy-card); border: 1px solid rgba(255,255,255,.12); border-radius: 22px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; box-shadow: 0 40px 80px rgba(0,0,0,.5); animation: modalIn .3s cubic-bezier(.34,1.56,.64,1) both; }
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

    /* ══════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════ */
    @media(max-width:1200px) { .stat-grid { grid-template-columns: 1fr 1fr 1fr; } }
    @media(max-width:900px)  { .stat-grid { grid-template-columns: 1fr 1fr; } }
    @media(max-width:768px) {
        .pc-sidebar { transform: translateX(-100%); }
        .pc-sidebar.open { transform: translateX(0); box-shadow: 8px 0 40px rgba(0,0,0,.4); }
        .pc-overlay.open { display: block; }
        .pc-close-btn { display: flex; }
        .pc-main { margin-left: 0; }
        .pc-menu-btn { display: flex !important; }
        .pc-body { padding: 1.25rem; }
        .pc-topbar { padding: .85rem 1.25rem; }
        .pc-topbar-date { display: none; }
        .search-wrap input { width: 140px; }
    }
    @media(max-width:480px) {
        .stat-grid { grid-template-columns: 1fr 1fr; gap: .85rem; }
        .stat-number { font-size: 1.75rem; }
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
                <div class="pc-page-title">Inventory</div>
                <div class="pc-page-sub">Manage your medicine stock</div>
            </div>
        </div>
        <div class="pc-topbar-right">
            <div class="pc-topbar-date">
                <i class="fas fa-calendar-days"></i>
                <span id="todayDate"></span>
            </div>
            <button class="btn-pc btn-pc-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add Medicine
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
        $totalMedicines = count($medicines);
        $lowStockCount = count(array_filter($medicines, fn($m) => $m['quantity'] <= $m['low_stock_threshold']));
        $expiringSoon = count(array_filter($medicines, fn($m) => strtotime($m['expiry_date']) <= strtotime('+30 days')));
        ?>
        <div class="stat-grid">
            <div class="stat-card" style="--sc-color:#14b8a6;--sc-bg:rgba(13,148,136,.15);animation-delay:.05s;">
                <div class="stat-card-top">
                    <div class="stat-icon"><i class="fas fa-pills"></i></div>
                </div>
                <div class="stat-number"><?= $totalMedicines ?></div>
                <div class="stat-label">Total Medicines</div>
            </div>
            <div class="stat-card" style="--sc-color:#fbbf24;--sc-bg:rgba(245,166,35,.12);animation-delay:.1s;">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(245,166,35,.12);color:#fbbf24;"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
                <div class="stat-number"><?= $lowStockCount ?></div>
                <div class="stat-label">Low Stock Items</div>
            </div>
            <div class="stat-card" style="--sc-color:#ef4444;--sc-bg:rgba(239,68,68,.12);animation-delay:.15s;">
                <div class="stat-card-top">
                    <div class="stat-icon" style="background:rgba(239,68,68,.12);color:#f87171;"><i class="fas fa-calendar-times"></i></div>
                </div>
                <div class="stat-number"><?= $expiringSoon ?></div>
                <div class="stat-label">Expiring Soon</div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="pc-card" style="animation:fadeUp .5s .2s ease both;">
            <div class="pc-card-header">
                <div class="pc-card-title">
                    <i class="fas fa-boxes-stacked"></i>
                    Medicine Inventory
                    <span class="count-chip"><?= $totalMedicines ?> items</span>
                </div>
                <div class="search-wrap">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" id="medSearch" placeholder="Search medicines…" oninput="filterTable()">
                </div>
            </div>

            <div class="pc-table-wrap">
                <table class="pc-table" id="medTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Batch</th>
                            <th>Supplier</th>
                            <th>Qty</th>
                            <th>Expiry</th>
                            <th>Price</th>
                            <th>Low Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($medicines)): ?>
                        <tr>
                            <td colspan="8" class="pc-table-empty">
                                <i class="fas fa-inbox"></i>
                                No medicines found. Add your first medicine to get started.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($medicines as $medicine): ?>
                        <tr>
                            <td>
                                <div class="emp-cell">
                                    <div class="emp-avatar" style="background: linear-gradient(135deg, var(--teal), var(--teal-dark));">
                                        <?= strtoupper(substr(escape($medicine['name']), 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="emp-name"><?= escape($medicine['name']) ?></div>
                                        <div class="emp-sub">Batch: <?= escape($medicine['batch_number']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= escape($medicine['batch_number']) ?></td>
                            <td><?= escape($medicine['supplier_name'] ?: 'Unknown') ?></td>
                            <td>
                                <span class="role-badge <?= $medicine['quantity'] <= $medicine['low_stock_threshold'] ? 'rb-intern' : 'rb-pharmacist' ?>">
                                    <?= escape($medicine['quantity']) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $daysUntilExpiry = (strtotime($medicine['expiry_date']) - time()) / (60*60*24);
                                $badgeClass = $daysUntilExpiry <= 30 ? 'rb-default' : 'rb-pharmacist';
                                ?>
                                <span class="role-badge <?= $badgeClass ?>">
                                    <?= escape($medicine['expiry_date']) ?>
                                </span>
                            </td>
                            <td>₹<?= escape(number_format($medicine['sale_price'], 2)) ?></td>
                            <td><?= escape($medicine['low_stock_threshold']) ?></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn-pc btn-pc-ghost btn-pc-sm" onclick="editMedicine(<?= $medicine['id'] ?>)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn-pc btn-pc-danger btn-pc-sm" onclick="deleteMedicine(<?= $medicine['id'] ?>, '<?= escape($medicine['name']) ?>')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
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

<!-- Add Medicine Modal -->
<div class="pc-modal-overlay" id="addModal">
    <div class="pc-modal">
        <div class="pc-modal-header">
            <div class="pc-modal-title">
                <i class="fas fa-plus"></i>
                Add New Medicine
            </div>
            <button class="pc-modal-close" onclick="closeAddModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <div class="pc-modal-body">
                <div class="pc-field-group">
                    <label class="pc-field-label">Medicine Name</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-pills pc-input-icon"></i>
                        <input type="text" name="name" class="pc-field-input" placeholder="Enter medicine name" required>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Batch Number</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-hashtag pc-input-icon"></i>
                        <input type="text" name="batch" class="pc-field-input" placeholder="Enter batch number" required>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Supplier</label>
                    <div class="select-wrap">
                        <select name="supplier_id" class="pc-field-input" required>
                            <option value="">Select supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= escape($supplier['id']) ?>"><?= escape($supplier['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row" style="gap:1rem;">
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Purchase Price</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-rupee-sign pc-input-icon"></i>
                                <input type="number" step="0.01" name="purchase_price" class="pc-field-input" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Sale Price</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-rupee-sign pc-input-icon"></i>
                                <input type="number" step="0.01" name="sale_price" class="pc-field-input" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" style="gap:1rem;">
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Quantity</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-cubes pc-input-icon"></i>
                                <input type="number" name="quantity" class="pc-field-input" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Low Stock Threshold</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-exclamation-triangle pc-input-icon"></i>
                                <input type="number" name="low_stock_threshold" class="pc-field-input" placeholder="5" value="5" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Expiry Date</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-calendar-days pc-input-icon"></i>
                        <input type="date" name="expiry_date" class="pc-field-input" required>
                    </div>
                </div>
            </div>
            <div class="pc-modal-footer">
                <button type="button" class="btn-pc btn-pc-ghost" onclick="closeAddModal()">Cancel</button>
                <button type="submit" class="btn-pc btn-pc-primary">Save Medicine</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Medicine Modal -->
<div class="pc-modal-overlay" id="editModal">
    <div class="pc-modal">
        <div class="pc-modal-header">
            <div class="pc-modal-title">
                <i class="fas fa-edit"></i>
                Edit Medicine
            </div>
            <button class="pc-modal-close" onclick="closeEditModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="post" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="medicine_id" id="edit_medicine_id">
            <div class="pc-modal-body">
                <div class="pc-field-group">
                    <label class="pc-field-label">Medicine Name</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-pills pc-input-icon"></i>
                        <input type="text" name="name" id="edit_name" class="pc-field-input" placeholder="Enter medicine name" required>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Batch Number</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-hashtag pc-input-icon"></i>
                        <input type="text" name="batch" id="edit_batch" class="pc-field-input" placeholder="Enter batch number" required>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Supplier</label>
                    <div class="select-wrap">
                        <select name="supplier_id" id="edit_supplier_id" class="pc-field-input" required>
                            <option value="">Select supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= escape($supplier['id']) ?>"><?= escape($supplier['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row" style="gap:1rem;">
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Purchase Price</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-rupee-sign pc-input-icon"></i>
                                <input type="number" step="0.01" name="purchase_price" id="edit_purchase_price" class="pc-field-input" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Sale Price</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-rupee-sign pc-input-icon"></i>
                                <input type="number" step="0.01" name="sale_price" id="edit_sale_price" class="pc-field-input" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" style="gap:1rem;">
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Quantity</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-cubes pc-input-icon"></i>
                                <input type="number" name="quantity" id="edit_quantity" class="pc-field-input" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="col" style="flex:1;">
                        <div class="pc-field-group">
                            <label class="pc-field-label">Low Stock Threshold</label>
                            <div class="pc-input-wrap">
                                <i class="fas fa-exclamation-triangle pc-input-icon"></i>
                                <input type="number" name="low_stock_threshold" id="edit_low_stock_threshold" class="pc-field-input" placeholder="5" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pc-field-group">
                    <label class="pc-field-label">Expiry Date</label>
                    <div class="pc-input-wrap">
                        <i class="fas fa-calendar-days pc-input-icon"></i>
                        <input type="date" name="expiry_date" id="edit_expiry_date" class="pc-field-input" required>
                    </div>
                </div>
            </div>
            <div class="pc-modal-footer">
                <button type="button" class="btn-pc btn-pc-ghost" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-pc btn-pc-primary">Update Medicine</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Medicine Modal -->
<div class="pc-modal-overlay" id="deleteModal">
    <div class="pc-modal" style="max-width:420px;">
        <div class="pc-modal-header">
            <div class="pc-modal-title">
                <i class="fas fa-trash"></i>
                Delete Medicine
            </div>
            <button class="pc-modal-close" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="pc-modal-body">
            <div class="confirm-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="confirm-body">
                <h3>Are you sure?</h3>
                <p>You are about to delete <strong id="delete_medicine_name"></strong>. This action cannot be undone.</p>
            </div>
        </div>
        <div class="pc-modal-footer">
            <button type="button" class="btn-pc btn-pc-ghost" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="btn-pc btn-pc-danger" id="confirmDelete" onclick="confirmDelete()">Delete Medicine</button>
        </div>
    </div>
</div>

<script>
// Date display
document.getElementById('todayDate').textContent = new Date().toLocaleDateString('en-IN', { 
    day: 'numeric', month: 'short', year: 'numeric' 
});

// Modal functions
function openAddModal() { document.getElementById('addModal').classList.add('open'); document.body.classList.add('modal-open'); }
function closeAddModal() { document.getElementById('addModal').classList.remove('open'); document.body.classList.remove('modal-open'); }
function openEditModal() { document.getElementById('editModal').classList.add('open'); document.body.classList.add('modal-open'); }
function closeEditModal() { document.getElementById('editModal').classList.remove('open'); document.body.classList.remove('modal-open'); }
function openDeleteModal() { document.getElementById('deleteModal').classList.add('open'); document.body.classList.add('modal-open'); }
function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('open'); document.body.classList.remove('modal-open'); }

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
    const input = document.getElementById('medSearch');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('medTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let match = false;
        for (let j = 0; j < cells.length - 1; j++) { // Exclude actions column
            if (cells[j].textContent.toLowerCase().includes(filter)) {
                match = true;
                break;
            }
        }
        rows[i].style.display = match ? '' : 'none';
    }
}

// Handle edit modal population
<?php if ($editMedicine): ?>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('edit_medicine_id').value = '<?= $editMedicine['id'] ?>';
    document.getElementById('edit_name').value = '<?= escape($editMedicine['name']) ?>';
    document.getElementById('edit_batch').value = '<?= escape($editMedicine['batch_number']) ?>';
    document.getElementById('edit_supplier_id').value = '<?= $editMedicine['supplier_id'] ?>';
    document.getElementById('edit_purchase_price').value = '<?= $editMedicine['purchase_price'] ?>';
    document.getElementById('edit_sale_price').value = '<?= $editMedicine['sale_price'] ?>';
    document.getElementById('edit_quantity').value = '<?= $editMedicine['quantity'] ?>';
    document.getElementById('edit_expiry_date').value = '<?= $editMedicine['expiry_date'] ?>';
    document.getElementById('edit_low_stock_threshold').value = '<?= $editMedicine['low_stock_threshold'] ?>';
    openEditModal();
});
<?php endif; ?>

// Delete medicine function
function deleteMedicine(id, name) {
    document.getElementById('delete_medicine_name').textContent = name;
    document.getElementById('confirmDelete').setAttribute('data-id', id);
    openDeleteModal();
}

// Edit medicine function
function editMedicine(id) {
    window.location.href = 'inventory.php?edit=' + id;
}

function confirmDelete() {
    const id = document.getElementById('confirmDelete').getAttribute('data-id');
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'inventory.php';
    form.innerHTML = `
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="medicine_id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}
</script>

</body>
</html>
</body>
</html>
