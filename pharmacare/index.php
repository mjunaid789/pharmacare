<?php
// require_once 'config.php';
// if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
// $flash = getFlash();
$flash = null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PharmaCare Premium — Pharmacy Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal: #0d9488;
            --teal-light: #14b8a6;
            --teal-dark: #0f766e;
            --navy: #0f1a2e;
            --navy-mid: #162033;
            --gold: #f5a623;
            --gold-light: #fbbf24;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .bg-scene { position: fixed; 
        inset: 0;
         z-index: 0; 
         overflow: hidden;
         }
         
        .bg-scene::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 900px 600px at 10% 20%, rgba(13,148,136,0.25) 0%, transparent 60%),
                radial-gradient(ellipse 700px 500px at 90% 80%, rgba(15,118,110,0.2) 0%, transparent 55%),
                radial-gradient(ellipse 500px 400px at 60% 10%, rgba(245,166,35,0.08) 0%, transparent 50%),
                linear-gradient(160deg, #0f1a2e 0%, #162033 50%, #0a1628 100%);
        }
        .bg-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(13,148,136,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,148,136,0.06) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
             0%{transform:translateY(0)} 100%{transform:translateY(60px)} }
        .orb { position: absolute;
         border-radius: 50%;
          filter: blur(70px); 
          animation: orbFloat var(--dur,8s) ease-in-out infinite alternate; 
        }
        .orb-1 {
             width:500px;
             height:500px;
             background:#0d9488;
             top:-150px;
             left:-100px;
             --dur:9s;opacity:.3;
             }
        .orb-2 {
             width:350px;
             height:350px;
             background:#14b8a6;
             bottom:-100px;
             right:5%;
             --dur:11s;
             opacity:.25;
                 }
        .orb-3 {
             width:250px;
             height:250px;
             background:#f5a623;
             top:40%;
             right:15%;
             --dur:7s;
             opacity:.1;
             }
        @keyframes orbFloat {
             from{transform:translateY(0) scale(1)} to{transform:translateY(40px) scale(1.08)} 
            }
        .particle {
             position:absolute;
             width:3px;
             height:3px;
             background:var(--teal-light);
             border-radius:50%;
             opacity:0;
             animation:particleRise var(--d,6s) var(--delay,0s) ease-in infinite; }
        @keyframes particleRise { 0%{opacity:0;transform:translateY(0) scale(.5)} 20%{opacity:.6} 80%{opacity:.3} 100%{opacity:0;transform:translateY(-120px) scale(1.5)} }

        .page-wrapper { 
            position:relative;
            z-index:1;
            min-height:100vh;
            display:flex;
            flex-direction:column; 
        }

        /* Nav */
        .top-nav {
             display:flex;
             justify-content:space-between;
             align-items:center;
             padding:1.5rem 3rem;
             border-bottom:1px solid rgba(255,255,255,0.06);
             backdrop-filter:blur(10px);
             background:rgba(15,26,46,0.4);
             }
        .nav-brand { 
            display:flex;
            align-items:center;
            gap:.75rem;
            text-decoration:none; 
        }
        .nav-brand-icon {
             width:42px;
             height:42px;
             background:linear-gradient(135deg,var(--teal),var(--teal-dark));
             border-radius:10px;
             display:flex;
             align-items:center;
             justify-content:center;
             color:white;
             font-size:1.1rem;
             box-shadow:0 0 20px rgba(13,148,136,.5);
             }
        .nav-brand-name { 
            font-size:1.3rem;
            font-weight:700;
            color:white;
            letter-spacing:-.02em;
         }
        .nav-brand-name span { 
            color:var(--teal-light); 
        }
        .nav-badge { 
            font-size:.65rem;
            font-weight:600;
            background:linear-gradient(135deg,var(--gold),var(--gold-light));
            color:#1a1a1a;
            padding:.2rem .6rem;
            border-radius:20px;
            letter-spacing:.08em;
            text-transform:uppercase;
            box-shadow:0 0 12px rgba(245,166,35,.4);
        }

        /* Hero */
        .hero { 
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:4rem 2rem; 
        }
        .hero-inner {
             width:100%;
             max-width:1200px;
             display:grid;
             grid-template-columns:1fr 1fr;gap:5rem;
             align-items:center;
             }
        .hero-text {
             animation:fadeInUp .8s ease both; 
            }
        @keyframes fadeInUp {
             from{opacity:0;
             transform:translateY(30px)}
              to{opacity:1;
              transform:translateY(0)
            }
             }

        .hero-eyebrow { 
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            font-size:.78rem;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.15em;
            color:var(--teal-light);
            margin-bottom:1.5rem;
            padding:.4rem 1rem;
            border:1px solid rgba(20,184,166,.3);
            border-radius:30px;
            background:rgba(13,148,136,.1); 
        }
        .hero-eyebrow::before { 
            content:'';
            width:6px;
            height:6px;
            background:var(--teal-light);
            border-radius:50%;
            box-shadow:0 0 8px var(--teal-light);
            animation:blink 2s ease-in-out infinite; 
        }
        @keyframes blink {
             0%,100%{opacity:1;
             transform:scale(1)} 50%{opacity:.5;
             transform:scale(.7)} 
            }

        .hero-title { 
            font-family:'Playfair Display',serif;
            font-size:clamp(2.4rem,4vw,3.8rem);
            font-weight:700;
            color:white;
            line-height:1.15;margin-bottom:1.5rem;
            letter-spacing:-.02em; 
        }
        .hero-title .highlight { 
            background:linear-gradient(135deg,var(--teal-light) 0%,var(--gold) 100%);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text; 
        }

        .hero-desc {
             font-size:1.05rem;
             color:rgba(255,255,255,.6);
             line-height:1.8;
             margin-bottom:2.5rem;
             font-weight:300;
             }

        .feature-pills { 
            display:flex;
            flex-wrap:wrap;
            gap:.65rem;
            margin-bottom:2.5rem; 
        }
        .pill {
             display:flex;
             align-items:center;
             gap:.4rem;
             font-size:.8rem;
             font-weight:500;
             color:rgba(255,255,255,.75);
             background:rgba(255,255,255,.06);
             border:1px solid rgba(255,255,255,.1);
             padding:.4rem .9rem;
             border-radius:30px;
             transition:all .3s ease; }
        .pill:hover { 
            background:rgba(13,148,136,.2);
            border-color:rgba(13,148,136,.4);
            color:var(--teal-light);
            transform:translateY(-2px); 
        }
        .pill i { 
            font-size:.75rem;
            color:var(--teal-light); 
        }

        .stats-row {
             display:flex;
             gap:2rem; 
            }
        .stat-number { 
            font-size:1.8rem;
            font-weight:800;
            color:white;
            line-height:1;
            background:linear-gradient(135deg,white 0%,rgba(255,255,255,.6) 100%);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text; 
        }
        .stat-label {
             font-size:.75rem;
             color:rgba(255,255,255,.45);
             margin-top:.25rem;
             }
        .stat-divider {
             width:1px;
             background:rgba(255,255,255,.12);
             align-self:stretch; }

        /* Cards panel */
        .cards-panel {
             animation:fadeInUp .8s .2s ease both; 
            }
        .cards-panel-label {
             font-size:.75rem;
             font-weight:600;
             text-transform:uppercase;
             letter-spacing:.12em;
             color:rgba(255,255,255,.35);
                margin-bottom:1.25rem; 
            }
        .role-cards {
             display:flex;
             flex-direction:column;
             gap:1.25rem;
             }

        .role-card { 
            position:relative;
            background:rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.12);
            border-radius:20px;
            padding:2rem 2.25rem;
            display:flex;
            align-items:center;
            gap:1.75rem;
            text-decoration:none;
            overflow:hidden;
            transition:all .4s cubic-bezier(.25,.46,.45,.94);
            backdrop-filter:blur(20px);
        }
        .role-card::before { 
            content:'';
            position:absolute;
            inset:0;
            opacity:0;
            transition:opacity .4s ease;
            border-radius:inherit; 
        }
        .role-card-admin::before { 
            background:linear-gradient(135deg,rgba(13,148,136,.12),rgba(20,184,166,.06)); 
        }
        .role-card-cashier::before {
             background:linear-gradient(135deg,rgba(245,166,35,.1),rgba(251,191,36,.05));
             }
        .role-card::after { 
            content:'';
            position:absolute;
            left:0;top:0;bottom:0;
            width:4px;
            border-radius:20px 0 0 20px;
            opacity:0;
            transition:opacity .3s ease; 
        }
        .role-card-admin::after { background:linear-gradient(to bottom,var(--teal),var(--teal-dark)); }
        .role-card-cashier::after { background:linear-gradient(to bottom,var(--gold),var(--gold-light)); }
        .role-card:hover { transform:translateX(8px) scale(1.01);border-color:rgba(255,255,255,.22); }
        .role-card-admin:hover { box-shadow:0 20px 60px rgba(13,148,136,.3),0 0 0 1px rgba(13,148,136,.3); }
        .role-card-cashier:hover { box-shadow:0 20px 60px rgba(245,166,35,.2),0 0 0 1px rgba(245,166,35,.3); }
        .role-card:hover::before, .role-card:hover::after { opacity:1; }

        .role-icon-wrap { flex-shrink:0;width:64px;height:64px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;transition:all .4s ease;position:relative;z-index:1; }
        .role-card-admin .role-icon-wrap { background:linear-gradient(135deg,var(--teal),var(--teal-dark));box-shadow:0 8px 24px rgba(13,148,136,.4);color:white; }
        .role-card-cashier .role-icon-wrap { background:linear-gradient(135deg,var(--gold),#e8891a);box-shadow:0 8px 24px rgba(245,166,35,.35);color:white; }
        .role-card:hover .role-icon-wrap { transform:scale(1.1) rotate(-5deg); }

        .role-info { flex:1;position:relative;z-index:1; }
        .role-title { font-size:1.15rem;font-weight:700;color:white;margin-bottom:.3rem;letter-spacing:-.01em; }
        .role-desc { font-size:.82rem;color:rgba(255,255,255,.5); }
        .role-perms { display:flex;gap:.4rem;margin-top:.65rem;flex-wrap:wrap; }
        .role-perm { font-size:.67rem;font-weight:600;padding:.18rem .55rem;border-radius:6px;letter-spacing:.04em;text-transform:uppercase; }
        .role-card-admin .role-perm { background:rgba(13,148,136,.18);color:var(--teal-light);border:1px solid rgba(13,148,136,.25); }
        .role-card-cashier .role-perm { background:rgba(245,166,35,.15);color:var(--gold-light);border:1px solid rgba(245,166,35,.25); }

        .role-arrow { position:relative;z-index:1;width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;transition:all .4s ease;flex-shrink:0; }
        .role-card-admin .role-arrow { background:rgba(13,148,136,.15);color:var(--teal-light);border:1px solid rgba(13,148,136,.25); }
        .role-card-cashier .role-arrow { background:rgba(245,166,35,.12);color:var(--gold-light);border:1px solid rgba(245,166,35,.25); }
        .role-card:hover .role-arrow { transform:translateX(4px); }
        .role-card-admin:hover .role-arrow { background:var(--teal);color:white;border-color:transparent;box-shadow:0 4px 16px rgba(13,148,136,.4); }
        .role-card-cashier:hover .role-arrow { background:var(--gold);color:white;border-color:transparent;box-shadow:0 4px 16px rgba(245,166,35,.35); }

        .security-note { margin-top:1.5rem;display:flex;align-items:center;gap:.6rem;font-size:.78rem;color:rgba(255,255,255,.3);padding:.75rem 1rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:12px; }
        .security-note i { color:var(--teal-light);font-size:.85rem; }

        .bottom-bar { text-align:center;padding:1.5rem;font-size:.75rem;color:rgba(255,255,255,.2);border-top:1px solid rgba(255,255,255,.05);backdrop-filter:blur(10px);background:rgba(15,26,46,.3); }

        @media(max-width:900px){
            .hero-inner{grid-template-columns:1fr;gap:3rem;max-width:560px;text-align:center;}
            .hero-eyebrow{margin:0 auto 1.5rem;}
            .feature-pills{justify-content:center;}
            .stats-row{justify-content:center;}
            .top-nav{padding:1.25rem 1.5rem;}
        }
        @media(max-width:480px){
            .hero{padding:2rem 1.25rem;}
            .role-card{padding:1.5rem 1.5rem;gap:1.25rem;}
        }
    </style>
</head>
<body>

<div class="bg-scene">
    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="particles" id="particles"></div>
</div>

<?php if ($flash): ?>
<div style="position:fixed;top:1.5rem;left:50%;transform:translateX(-50%);z-index:999;min-width:360px;">
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show shadow-lg" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="page-wrapper">
    <nav class="top-nav">
        <a href="#" class="nav-brand">
            <div class="nav-brand-icon"><i class="fas fa-pills"></i></div>
            <span class="nav-brand-name">Pharma<span>Care</span></span>
        </a>
        <div class="nav-badge">✦ Premium Edition</div>
    </nav>

    <main class="hero">
        <div class="hero-inner">

            <div class="hero-text">
                <div class="hero-eyebrow">Pharmacy Management System</div>
                <h1 class="hero-title">
                    Intelligent<br>
                    <span class="highlight">Healthcare</span><br>
                    Operations
                </h1>
                <p class="hero-desc">
                    A complete end-to-end solution to manage inventory, billing, reporting,
                    and staff — designed for modern pharmacies that demand precision.
                </p>
                <div class="feature-pills">
                    <span class="pill"><i class="fas fa-boxes-stacked"></i> Inventory Tracking</span>
                    <span class="pill"><i class="fas fa-chart-line"></i> Sales Analytics</span>
                    <span class="pill"><i class="fas fa-receipt"></i> Smart Billing</span>
                    <span class="pill"><i class="fas fa-users"></i> Staff Management</span>
                    <span class="pill"><i class="fas fa-truck"></i> Supplier Control</span>
                    <span class="pill"><i class="fas fa-file-medical"></i> Reports</span>
                </div>
                <div class="stats-row">
                    <div><div class="stat-number">99.9%</div><div class="stat-label">Uptime</div></div>
                    <div class="stat-divider"></div>
                    <div><div class="stat-number">Real&#8209;Time</div><div class="stat-label">Stock Updates</div></div>
                    <div class="stat-divider"></div>
                    <div><div class="stat-number">Secure</div><div class="stat-label">Role-Based Access</div></div>
                </div>
            </div>

            <div class="cards-panel">
                <div class="cards-panel-label">Select your portal to continue</div>
                <div class="role-cards">

                    <a href="admin_login.php" class="role-card role-card-admin">
                        <div class="role-icon-wrap"><i class="fas fa-user-shield"></i></div>
                        <div class="role-info">
                            <div class="role-title">Administrator</div>
                            <div class="role-desc">Full system control &amp; management</div>
                            <div class="role-perms">
                                <span class="role-perm">Inventory</span>
                                <span class="role-perm">Employees</span>
                                <span class="role-perm">Reports</span>
                                <span class="role-perm">Suppliers</span>
                            </div>
                        </div>
                        <div class="role-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>

                    <a href="cashier_login.php" class="role-card role-card-cashier">
                        <div class="role-icon-wrap"><i class="fas fa-cash-register"></i></div>
                        <div class="role-info">
                            <div class="role-title">Cashier</div>
                            <div class="role-desc">Point of sale &amp; billing portal</div>
                            <div class="role-perms">
                                <span class="role-perm">Sales</span>
                                <span class="role-perm">Billing</span>
                                <span class="role-perm">Receipts</span>
                            </div>
                        </div>
                        <div class="role-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>

                </div>
                <div class="security-note">
                    <i class="fas fa-shield-halved"></i>
                    <span>All sessions are encrypted &amp; protected by role-based authentication.</span>
                </div>
            </div>

        </div>
    </main>

    <div class="bottom-bar">
        &copy; <?= date('Y') ?> PharmaCare Premium &nbsp;|&nbsp; Pharmacy Management System &nbsp;|&nbsp; All rights reserved
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const c = document.getElementById('particles');
    for(let i=0;i<30;i++){
        const p=document.createElement('div');
        p.className='particle';
        p.style.cssText=`left:${Math.random()*100}%;top:${60+Math.random()*40}%;--d:${5+Math.random()*8}s;--delay:${Math.random()*8}s;width:${1.5+Math.random()*2}px;height:${1.5+Math.random()*2}px;`;
        c.appendChild(p);
    }
})();

const rs=document.createElement('style');
rs.textContent='@keyframes rippleOut{to{transform:scale(1);opacity:0}}';
document.head.appendChild(rs);

document.querySelectorAll('.role-card').forEach(card=>{
    card.addEventListener('click',function(e){
        const r=document.createElement('span');
        const rect=card.getBoundingClientRect();
        const size=Math.max(rect.width,rect.height)*2;
        r.style.cssText=`position:absolute;width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px;background:rgba(255,255,255,.06);border-radius:50%;transform:scale(0);animation:rippleOut .6s ease forwards;pointer-events:none;z-index:0;`;
        card.appendChild(r);
        setTimeout(()=>r.remove(),700);
    });
});
</script>
</body>
</html>
