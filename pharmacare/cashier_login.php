<?php
require_once 'config.php';
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
$flash = getFlash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cashier Login — PharmaCare Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root{--gold:#f5a623;--gold-light:#fbbf24;--gold-dark:#d97706;--teal:#0d9488;--teal-light:#14b8a6;--navy:#0f1a2e;}
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Outfit',sans-serif;background:var(--navy);min-height:100vh;overflow-x:hidden;}

        /* Background */
        .bg-scene{position:fixed;inset:0;z-index:0;overflow:hidden;}
        .bg-scene::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 900px 700px at 105% 50%,rgba(245,166,35,.12) 0%,transparent 60%),radial-gradient(ellipse 600px 500px at -5% 20%,rgba(217,119,6,.1) 0%,transparent 55%),radial-gradient(ellipse 400px 400px at 20% 90%,rgba(13,148,136,.1) 0%,transparent 50%),linear-gradient(160deg,#0f1a2e 0%,#111d35 50%,#0a1628 100%);}
        .bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(245,166,35,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(245,166,35,.04) 1px,transparent 1px);background-size:60px 60px;animation:gridMove 22s linear infinite;}
        @keyframes gridMove{0%{transform:translateY(0)}100%{transform:translateY(60px)}}
        .orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orbFloat var(--dur,9s) ease-in-out infinite alternate;}
        .orb-1{width:550px;height:550px;background:var(--gold-dark);top:-180px;right:-150px;--dur:10s;opacity:.12;}
        .orb-2{width:300px;height:300px;background:var(--gold);bottom:-80px;left:-80px;--dur:13s;opacity:.08;}
        .orb-3{width:200px;height:200px;background:var(--teal);top:40%;left:5%;--dur:8s;opacity:.12;}
        @keyframes orbFloat{from{transform:translateY(0) scale(1)}to{transform:translateY(50px) scale(1.06)}}
        .particle{position:absolute;border-radius:50%;opacity:0;animation:particleRise var(--d,6s) var(--delay,0s) ease-in infinite;}
        @keyframes particleRise{0%{opacity:0;transform:translateY(0)}20%{opacity:.5}80%{opacity:.2}100%{opacity:0;transform:translateY(-100px)}}

        /* Layout — mirror of admin (form left, info right) */
        .page-wrapper{position:relative;z-index:1;min-height:100vh;display:grid;grid-template-columns:520px 1fr;max-width:1300px;margin:0 auto;width:100%;}

        /* Left: form */
        .left-panel{display:flex;flex-direction:column;justify-content:center;padding:3rem 2rem 3rem 3rem;animation:fadeInLeft .9s ease both;}
        @keyframes fadeInLeft{from{opacity:0;transform:translateX(-30px)}to{opacity:1;transform:translateX(0)}}
        .back-link{display:inline-flex;align-items:center;gap:.5rem;color:rgba(255,255,255,.35);font-size:.82rem;font-weight:500;text-decoration:none;margin-bottom:2rem;transition:color .3s ease;letter-spacing:.03em;}
        .back-link:hover{color:var(--gold-light);}
        .back-link:hover i{transform:translateX(-3px);}
        .back-link i{font-size:.75rem;transition:transform .3s ease;}
        .form-card{background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.1);border-radius:24px;padding:2.75rem;backdrop-filter:blur(24px);box-shadow:0 32px 80px rgba(0,0,0,.3),inset 0 1px 0 rgba(255,255,255,.08);}
        .form-card-header{text-align:center;margin-bottom:2.5rem;}
        .form-icon-ring{width:76px;height:76px;margin:0 auto 1.25rem;border-radius:20px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:white;box-shadow:0 12px 35px rgba(245,166,35,.4);animation:iconPulse 3s ease-in-out infinite;}
        @keyframes iconPulse{0%,100%{box-shadow:0 12px 35px rgba(245,166,35,.4)}50%{box-shadow:0 12px 50px rgba(245,166,35,.65)}}
        .form-card-title{font-size:1.4rem;font-weight:700;color:white;margin-bottom:.3rem;letter-spacing:-.01em;}
        .form-card-sub{font-size:.82rem;color:rgba(255,255,255,.4);}
        .field-group{margin-bottom:1.4rem;}
        .field-label{display:block;font-size:.78rem;font-weight:600;color:rgba(255,255,255,.55);margin-bottom:.6rem;letter-spacing:.06em;text-transform:uppercase;}
        .input-wrap{position:relative;}
        .input-icon{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3);font-size:.85rem;pointer-events:none;transition:color .3s ease;}
        .field-input{width:100%;background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.1);border-radius:12px;padding:.875rem 1rem .875rem 2.75rem;font-size:.95rem;color:white;font-family:'Outfit',sans-serif;outline:none;transition:all .3s ease;}
        .field-input::placeholder{color:rgba(255,255,255,.2);}
        .field-input:focus{border-color:var(--gold);background:rgba(245,166,35,.07);box-shadow:0 0 0 3px rgba(245,166,35,.15);}
        .input-wrap:focus-within .input-icon{color:var(--gold-light);}
        .pw-toggle{position:absolute;right:1rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.25);background:none;border:none;cursor:pointer;padding:.2rem;transition:color .3s ease;font-size:.85rem;}
        .pw-toggle:hover{color:var(--gold-light);}
        .flash-box{border-radius:12px;padding:.85rem 1rem;margin-bottom:1.5rem;font-size:.84rem;display:flex;align-items:center;gap:.6rem;}
        .flash-box.error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);color:#fca5a5;}
        .flash-box.success{background:rgba(245,166,35,.1);border:1px solid rgba(245,166,35,.25);color:var(--gold-light);}
        .submit-btn{width:100%;padding:1rem;border:none;border-radius:12px;background:linear-gradient(135deg,var(--gold) 0%,var(--gold-dark) 100%);color:#1a1a1a;font-family:'Outfit',sans-serif;font-size:1rem;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:all .35s ease;box-shadow:0 8px 28px rgba(245,166,35,.35);margin-top:.5rem;position:relative;overflow:hidden;}
        .submit-btn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.2),transparent);opacity:0;transition:opacity .3s ease;}
        .submit-btn:hover{transform:translateY(-2px);box-shadow:0 14px 40px rgba(245,166,35,.5);}
        .submit-btn:hover::before{opacity:1;}
        .submit-btn:active{transform:translateY(0);}
        .submit-btn i{margin-right:.5rem;}
        .form-footer{text-align:center;margin-top:1.75rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,.07);}
        .form-footer-text{font-size:.78rem;color:rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;gap:.4rem;}
        .form-footer-text i{color:var(--gold-light);font-size:.8rem;}

        /* Right: info */
        .right-panel{display:flex;flex-direction:column;justify-content:center;padding:4rem 4rem 4rem 3rem;animation:fadeInRight .9s .1s ease both;}
        @keyframes fadeInRight{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}
        .brand-row{display:flex;align-items:center;gap:.75rem;margin-bottom:3.5rem;}
        .brand-icon{width:44px;height:44px;background:linear-gradient(135deg,var(--teal),#0f766e);border-radius:11px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;box-shadow:0 0 22px rgba(13,148,136,.45);}
        .brand-name{font-size:1.25rem;font-weight:700;color:white;letter-spacing:-.02em;}
        .brand-name span{color:var(--teal-light);}
        .panel-eyebrow{font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.18em;color:var(--gold-light);margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;}
        .panel-eyebrow::before{content:'';width:24px;height:2px;background:var(--gold-light);border-radius:2px;}
        .panel-title{font-family:'Playfair Display',serif;font-size:clamp(2rem,3.5vw,3.2rem);font-weight:700;color:white;line-height:1.2;margin-bottom:1.25rem;letter-spacing:-.02em;}
        .panel-title .glow{color:var(--gold-light);}
        .panel-desc{font-size:.95rem;color:rgba(255,255,255,.5);line-height:1.8;margin-bottom:3rem;font-weight:300;max-width:380px;}
        .access-list{list-style:none;display:flex;flex-direction:column;gap:.75rem;}
        .access-item{display:flex;align-items:center;gap:.85rem;font-size:.875rem;color:rgba(255,255,255,.55);}
        .access-dot{width:32px;height:32px;border-radius:8px;background:rgba(245,166,35,.12);border:1px solid rgba(245,166,35,.22);display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:.75rem;flex-shrink:0;}

        /* Today's summary card */
        .summary-card{margin-top:2.5rem;background:rgba(245,166,35,.06);border:1px solid rgba(245,166,35,.15);border-radius:16px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;}
        .summary-icon{width:44px;height:44px;border-radius:12px;background:rgba(245,166,35,.15);display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:1rem;flex-shrink:0;}
        .summary-text{font-size:.8rem;color:rgba(255,255,255,.4);line-height:1.5;}
        .summary-text strong{color:rgba(255,255,255,.75);display:block;font-size:.9rem;margin-bottom:.15rem;}

        @media(max-width:900px){
            .page-wrapper{grid-template-columns:1fr;min-height:auto;}
            .right-panel{padding:2rem 2rem 1.5rem;order:-1;text-align:center;}
            .brand-row{justify-content:center;}
            .panel-eyebrow{justify-content:center;}
            .panel-desc{max-width:100%;}
            .access-list,.summary-card{display:none;}
            .left-panel{padding:1rem 1.5rem 3rem;}
        }
        @media(max-width:480px){.form-card{padding:2rem 1.5rem;}.right-panel{padding:2rem 1.25rem 1rem;}}
    </style>
</head>
<body>
<div class="bg-scene">
    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div id="particles"></div>
</div>

<div class="page-wrapper">

    <!-- Left: form -->
    <div class="left-panel">
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-icon-ring"><i class="fas fa-cash-register"></i></div>
                <div class="form-card-title">Cashier Login</div>
                <div class="form-card-sub">Sign in to access the billing &amp; sales portal</div>
            </div>

            <?php if ($flash): ?>
            <div class="flash-box <?= escape($flash['type']) === 'danger' ? 'error' : 'success' ?>">
                <i class="fas fa-<?= escape($flash['type']) === 'danger' ? 'circle-exclamation' : 'circle-check' ?>"></i>
                <?= escape($flash['message']) ?>
            </div>
            <?php endif; ?>

            <form method="post" action="auth.php">
                <div class="field-group">
                    <label class="field-label" for="username">Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-user input-icon"></i>
                        <input class="field-input" type="text" id="username" name="username" placeholder="Enter cashier username" required autocomplete="username">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label" for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input class="field-input" type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                        <button type="button" class="pw-toggle" onclick="togglePw()"><i class="fas fa-eye" id="pwIcon"></i></button>
                    </div>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>Sign In as Cashier
                </button>
            </form>

            <div class="form-footer">
                <div class="form-footer-text">
                    <i class="fas fa-shield-halved"></i>
                    Secured with role-based access control
                </div>
            </div>
        </div>
    </div>

    <!-- Right: info -->
    <div class="right-panel">
        <div class="brand-row">
            <div class="brand-icon"><i class="fas fa-pills"></i></div>
            <span class="brand-name">Pharma<span>Care</span></span>
        </div>

        <div class="panel-eyebrow">Cashier Portal</div>
        <h1 class="panel-title">Fast &amp; Accurate<br><span class="glow">Point of Sale</span></h1>
        <p class="panel-desc">Process sales, generate receipts, and manage daily transactions seamlessly from your dedicated cashier dashboard.</p>

        <ul class="access-list">
            <li class="access-item"><div class="access-dot"><i class="fas fa-receipt"></i></div>Create &amp; Process Sales Invoices</li>
            <li class="access-item"><div class="access-dot"><i class="fas fa-print"></i></div>Generate &amp; Print Receipts</li>
            <li class="access-item"><div class="access-dot"><i class="fas fa-search"></i></div>Search Products &amp; Check Stock</li>
            <li class="access-item"><div class="access-dot"><i class="fas fa-clock-rotate-left"></i></div>View Transaction History</li>
        </ul>

        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-sun"></i></div>
            <div class="summary-text">
                <strong>Ready for Today's Shift</strong>
                Log in to start processing sales and serving customers efficiently.
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePw(){
    const inp=document.getElementById('password');
    const ico=document.getElementById('pwIcon');
    if(inp.type==='password'){inp.type='text';ico.className='fas fa-eye-slash';}
    else{inp.type='password';ico.className='fas fa-eye';}
}
(function(){
    const c=document.getElementById('particles');
    for(let i=0;i<20;i++){
        const p=document.createElement('div');
        p.className='particle';
        p.style.cssText=`position:absolute;left:${Math.random()*100}%;top:${50+Math.random()*50}%;--d:${5+Math.random()*9}s;--delay:${Math.random()*7}s;width:${1.5+Math.random()*2}px;height:${1.5+Math.random()*2}px;background:${Math.random()>.5?'#fbbf24':'#14b8a6'};`;
        c.appendChild(p);
    }
})();
</script>
</body>
</html>
