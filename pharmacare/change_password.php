<?php
require_once 'config.php';
requireLogin();
// Allow both admin and cashier to access this page
$user = currentUser();
if ($user['role'] !== 'admin' && $user['role'] !== 'cashier') {
    header('Location: dashboard.php');
    exit;
}

$flash = getFlash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $new_username = trim($_POST['new_username'] ?? '');
    $new_fullname = trim($_POST['new_fullname'] ?? '');

    $user = currentUser();

    // Validate current password
    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$user['id']]);
    $stored_password = $stmt->fetchColumn();

    if (!password_verify($current_password, $stored_password)) {
        flash('Current password is incorrect.', 'danger');
        header('Location: change_password.php');
        exit;
    }

    // Check if username is being changed and if it's unique
    if ($new_username !== '' && $new_username !== $user['username']) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
        $stmt->execute([$new_username, $user['id']]);
        if ($stmt->fetch()) {
            flash('Username already exists. Please choose a different username.', 'danger');
            header('Location: change_password.php');
            exit;
        }
    }

    // Validate new password if provided
    if ($new_password !== '') {
        if ($new_password !== $confirm_password) {
            flash('New passwords do not match.', 'danger');
            header('Location: change_password.php');
            exit;
        }
        if (strlen($new_password) < 6) {
            flash('New password must be at least 6 characters long.', 'danger');
            header('Location: change_password.php');
            exit;
        }
    }

    // Update user information
    $updateFields = [];
    $updateValues = [];

    if ($new_username !== '' && $new_username !== $user['username']) {
        $updateFields[] = 'username = ?';
        $updateValues[] = $new_username;
    }

    if ($new_fullname !== '' && $new_fullname !== $user['fullname']) {
        $updateFields[] = 'fullname = ?';
        $updateValues[] = $new_fullname;
    }

    if ($new_password !== '') {
        $updateFields[] = 'password = ?';
        $updateValues[] = password_hash($new_password, PASSWORD_DEFAULT);
    }

    if (!empty($updateFields)) {
        $updateValues[] = $user['id'];
        $stmt = $pdo->prepare('UPDATE users SET ' . implode(', ', $updateFields) . ' WHERE id = ?');
        $stmt->execute($updateValues);

        // Update session data
        if ($new_username !== '' && $new_username !== $user['username']) {
            $_SESSION['user']['username'] = $new_username;
        }
        if ($new_fullname !== '' && $new_fullname !== $user['fullname']) {
            $_SESSION['user']['fullname'] = $new_fullname;
        }

        flash('Profile updated successfully.', 'success');
    } else {
        flash('No changes were made.', 'info');
    }

    header('Location: change_password.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password — PharmaCare Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        display: block; font-size: 1.05rem; font-weight: 700; color: white; letter-spacing: -.01em; white-space: nowrap;
    }
    .pc-brand-name em { color: var(--teal-light); font-style: normal; }
    .pc-brand-sub {
        display: block; font-size: .65rem; font-weight: 600; color: rgba(255,255,255,.3); text-transform: uppercase; letter-spacing: .1em; margin-top: .1rem;
    }
    .pc-close-btn {
        display: none; background: none; border: none; color: rgba(255,255,255,.4); font-size: 1rem; cursor: pointer; padding: .25rem; transition: color .2s;
    }
    .pc-close-btn:hover { color: white; }

    .pc-nav { flex: 1; padding: 1.25rem .85rem; overflow-y: auto; scrollbar-width: none; }
    .pc-nav::-webkit-scrollbar { display: none; }
    .pc-nav-label {
        font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .15em; color: rgba(255,255,255,.22); padding: .75rem .5rem .35rem;
    }
    .pc-nav-link {
        display: flex; align-items: center; gap: .85rem; padding: .7rem .9rem; border-radius: 12px; text-decoration: none; color: rgba(255,255,255,.5); font-size: .875rem; font-weight: 500; margin-bottom: .2rem; position: relative; transition: all .25s ease;
    }
    .pc-nav-link:hover { background: rgba(255,255,255,.05); color: rgba(255,255,255,.85); }
    .pc-nav-link.active { background: rgba(13,148,136,.15); color: var(--teal-light); border: 1px solid rgba(13,148,136,.2); }
    .pc-nav-icon {
        width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: .85rem; background: rgba(255,255,255,.05); flex-shrink: 0; transition: all .25s;
    }
    .pc-nav-link:hover .pc-nav-icon { background: rgba(255,255,255,.09); }
    .pc-nav-link.active .pc-nav-icon { background: rgba(13,148,136,.25); color: var(--teal-light); }
    .pc-nav-text { flex: 1; }
    .pc-nav-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal-light); box-shadow: 0 0 8px var(--teal-light); flex-shrink: 0; }

    .pc-user {
        display: flex; align-items: center; gap: .85rem; padding: 1rem 1.1rem; border-top: 1px solid var(--navy-border); flex-shrink: 0; background: rgba(0,0,0,.15);
    }
    .pc-user-avatar {
        width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, var(--teal), var(--teal-dark)); display: flex; align-items: center; justify-content: center; font-size: .95rem; font-weight: 700; color: white; flex-shrink: 0;
    }
    .pc-user-info { flex: 1; min-width: 0; }
    .pc-user-name {
        font-size: .82rem; font-weight: 600; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .pc-user-role {
        font-size: .68rem; color: var(--text-muted); text-transform: capitalize;
    }
    .pc-logout-btn {
        width: 34px; height: 34px; border-radius: 9px; background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.2); display: flex; align-items: center; justify-content: center; color: #f87171; font-size: .82rem; text-decoration: none; flex-shrink: 0; transition: all .25s;
    }
    .pc-logout-btn:hover { background: rgba(239,68,68,.25); color: #fca5a5; transform: translateX(2px); }

    .pc-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 999; backdrop-filter: blur(2px); }
    .pc-main {
        margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; background: radial-gradient(ellipse 700px 500px at 90% 0%, rgba(13,148,136,.07) 0%, transparent 60%), radial-gradient(ellipse 500px 400px at 5% 80%, rgba(13,148,136,.05) 0%, transparent 55%), var(--navy);
    }

    .pc-topbar {
        position: sticky; top: 0; display: flex; align-items: center; justify-content: space-between; padding: 1rem 2rem; background: rgba(15,26,46,.85); backdrop-filter: blur(16px); border-bottom: 1px solid var(--navy-border); z-index: 100;
    }
    .pc-topbar-left { display: flex; align-items: center; gap: 1rem; }
    .pc-menu-btn {
        display: none; width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.06); border: 1px solid var(--navy-border); color: var(--text-main); align-items: center; justify-content: center; cursor: pointer; font-size: .95rem; transition: background .2s;
    }
    .pc-menu-btn:hover { background: rgba(255,255,255,.1); }
    .pc-page-title { font-size: 1.15rem; font-weight: 700; color: white; letter-spacing: -.01em; }
    .pc-page-sub { font-size: .78rem; color: var(--text-muted); }
    .pc-topbar-right { display: flex; align-items: center; gap: .75rem; }

    .pc-body { padding: 2rem; flex: 1; }

    .pc-card {
        background: var(--navy-card); border: 1px solid var(--navy-border); border-radius: 18px; overflow: hidden; transition: border-color .3s;
    }
    .pc-card:hover { border-color: rgba(255,255,255,.13); }
    .pc-card-header {
        display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--navy-border);
    }
    .pc-card-title {
        display: flex; align-items: center; gap: .6rem; font-size: .95rem; font-weight: 600; color: white;
    }
    .pc-card-title i { color: var(--teal-light); font-size: .85rem; }
    .pc-card-body { padding: 1.5rem; }

    .pc-field-group { display: flex; flex-direction: column; gap: .5rem; margin-bottom: 1.15rem; }
    .pc-field-group:last-child { margin-bottom: 0; }
    .pc-field-label { font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.5); text-transform: uppercase; letter-spacing: .08em; }
    .pc-input-wrap { position: relative; }
    .pc-input-icon {
        position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,.22); font-size: .8rem; pointer-events: none; transition: color .3s;
    }
    .pc-field-input {
        width: 100%; background: rgba(255,255,255,.05); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; padding: .75rem .9rem .75rem 2.5rem; font-size: .875rem; color: white; font-family: 'Outfit', sans-serif; outline: none; transition: all .3s;
    }
    .pc-field-input::placeholder { color: rgba(255,255,255,.2); }
    .pc-field-input:focus { border-color: var(--teal); background: rgba(13,148,136,.08); box-shadow: 0 0 0 3px rgba(13,148,136,.15); }
    .pc-field-input:focus + .pc-input-icon { color: var(--teal-light); }

    .btn-pc {
        display: inline-flex; align-items: center; gap: .5rem; padding: .6rem 1.2rem; border-radius: 10px; font-family: 'Outfit', sans-serif; font-size: .855rem; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .25s; white-space: nowrap;
    }
    .btn-pc-primary {
        background: linear-gradient(135deg, var(--teal), var(--teal-dark)); color: white; box-shadow: 0 4px 14px rgba(13,148,136,.3);
    }
    .btn-pc-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(13,148,136,.45); color: white; }

    .pc-flash {
        display: flex; align-items: center; gap: .75rem; padding: .9rem 1.1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: .855rem; font-weight: 500; border: 1px solid; animation: fadeUp .4s ease both;
    }
    .pc-flash.success { background: rgba(16,185,129,.08); border-color: rgba(16,185,129,.25); color: #34d399; }
    .pc-flash.danger { background: rgba(239,68,68,.08); border-color: rgba(239,68,68,.25); color: #f87171; }

    @media(max-width:768px) {
        .pc-sidebar { transform: translateX(-100%); }
        .pc-sidebar.open { transform: translateX(0); box-shadow: 8px 0 40px rgba(0,0,0,.4); }
        .pc-overlay.open { display: block; }
        .pc-close-btn { display: flex; }
        .pc-main { margin-left: 0; }
        .pc-menu-btn { display: flex; }
        .pc-body { padding: 1.25rem; }
        .pc-topbar { padding: .85rem 1.25rem; }
    }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="pc-overlay"></div>
<div class="pc-main">

    <header class="pc-topbar">
        <div class="pc-topbar-left">
            <button class="pc-menu-btn" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
            <div>
                <div class="pc-page-title">Change Profile</div>
                <div class="pc-page-sub">Update your account information</div>
            </div>
        </div>
    </header>

    <div class="pc-body">
        <div class="pc-card" style="max-width: 500px; margin: 0 auto;">
            <div class="pc-card-header">
                <div class="pc-card-title">
                    <i class="fas fa-user-edit"></i>
                    Change Profile
                </div>
            </div>
            <div class="pc-card-body">
                <?php if ($flash): ?>
                <div class="pc-flash <?= $flash['type'] ?>">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'circle-check' : 'circle-exclamation' ?>"></i>
                    <?= escape($flash['message']) ?>
                </div>
                <?php endif; ?>

                <form method="post">
                    <div class="pc-field-group">
                        <label class="pc-field-label" for="current_password">Current Password</label>
                        <div class="pc-input-wrap">
                            <i class="fas fa-lock pc-input-icon"></i>
                            <input class="pc-field-input" type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                        </div>
                        <small style="color: var(--text-muted); font-size: .75rem;">Required to confirm changes</small>
                    </div>
                    <div class="pc-field-group">
                        <label class="pc-field-label" for="new_username">New Username (Optional)</label>
                        <div class="pc-input-wrap">
                            <i class="fas fa-user pc-input-icon"></i>
                            <input class="pc-field-input" type="text" id="new_username" name="new_username" placeholder="Enter new username" value="<?= escape($user['username']) ?>">
                        </div>
                    </div>
                    <div class="pc-field-group">
                        <label class="pc-field-label" for="new_fullname">New Full Name (Optional)</label>
                        <div class="pc-input-wrap">
                            <i class="fas fa-id-card pc-input-icon"></i>
                            <input class="pc-field-input" type="text" id="new_fullname" name="new_fullname" placeholder="Enter new full name" value="<?= escape($user['fullname']) ?>">
                        </div>
                    </div>
                    <div class="pc-field-group">
                        <label class="pc-field-label" for="new_password">New Password (Optional)</label>
                        <div class="pc-input-wrap">
                            <i class="fas fa-lock pc-input-icon"></i>
                            <input class="pc-field-input" type="password" id="new_password" name="new_password" placeholder="Enter new password">
                        </div>
                    </div>
                    <div class="pc-field-group">
                        <label class="pc-field-label" for="confirm_password">Confirm New Password</label>
                        <div class="pc-input-wrap">
                            <i class="fas fa-lock pc-input-icon"></i>
                            <input class="pc-field-input" type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                        </div>
                    </div>
                    <button type="submit" class="btn-pc btn-pc-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-save"></i>
                        Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function openSidebar() {
    document.querySelector('.pc-sidebar').classList.add('open');
    document.querySelector('.pc-overlay').classList.add('open');
}
function closeSidebar() {
    document.querySelector('.pc-sidebar').classList.remove('open');
    document.querySelector('.pc-overlay').classList.remove('open');
}
</script>
</body>
</html>