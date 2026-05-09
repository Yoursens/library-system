<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curator Dashboard — LibraryMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --gold: #c9a84c;
            --gold-dim: rgba(201,168,76,0.15);
            --gold-glow: rgba(201,168,76,0.08);
            --ink: #0a0a0f;
            --ink-2: #111118;
            --ink-3: #1a1a26;
            --ink-4: #22222f;
            --fog: rgba(255,255,255,0.06);
            --fog-hover: rgba(255,255,255,0.1);
            --mist: rgba(255,255,255,0.45);
            --sidebar-w: 260px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            background: var(--ink);
            color: #e8e6e0;
            font-family: 'DM Sans', sans-serif;
            font-weight: 300;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 15% 20%, rgba(201,168,76,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 85% 80%, rgba(100,80,180,0.06) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: rgba(10,10,15,0.92);
            border-right: 0.5px solid rgba(201,168,76,0.12);
            backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 36px 28px 28px;
            border-bottom: 0.5px solid rgba(255,255,255,0.06);
        }

        .brand-eyebrow {
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            opacity: 0.8;
            margin-bottom: 6px;
        }

        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .brand-name span { color: var(--gold); }

        .nav-section {
            padding: 24px 0 0;
            flex: 1;
        }

        .nav-label {
            font-size: 9px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.2);
            padding: 0 28px 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 28px;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 400;
            letter-spacing: 0.2px;
            transition: all 0.3s ease;
            border-left: 2px solid transparent;
        }

        .nav-link i { font-size: 15px; transition: transform 0.3s ease; }

        .nav-link:hover {
            color: rgba(255,255,255,0.85);
            background: var(--fog);
            border-left-color: rgba(201,168,76,0.3);
        }

        .nav-link:hover i { transform: translateX(2px); }

        .nav-link.active {
            color: var(--gold);
            background: var(--gold-dim);
            border-left-color: var(--gold);
        }

        .nav-spacer {
            height: 0.5px;
            background: rgba(255,255,255,0.05);
            margin: 16px 28px;
        }

        .nav-logout {
            padding: 24px 28px 32px;
        }

        .nav-logout a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,100,100,0.6);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .nav-logout a:hover { color: rgba(255,100,100,0.9); }

        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
            background: rgba(10,10,15,0.7);
            backdrop-filter: blur(20px);
            border-bottom: 0.5px solid rgba(255,255,255,0.05);
        }

        .topbar-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-weight: 400;
            color: rgba(255,255,255,0.7);
            letter-spacing: 0.5px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-time {
            font-size: 12px;
            color: rgba(255,255,255,0.25);
            letter-spacing: 0.5px;
        }

        .topbar-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: var(--gold-dim);
            border: 0.5px solid rgba(201,168,76,0.2);
            border-radius: 20px;
            font-size: 12px;
            color: var(--gold);
            letter-spacing: 0.3px;
        }

        .content { padding: 48px; }

        .hero {
            margin-bottom: 56px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.8s ease 0.1s forwards;
        }

        .hero-sub {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            opacity: 0.7;
            margin-bottom: 12px;
        }

        .hero-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 300;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .hero-heading em {
            font-style: italic;
            color: var(--gold);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 48px;
        }

        .stat-card {
            background: var(--ink-2);
            border: 0.5px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            cursor: default;
            opacity: 0;
            transform: translateY(24px);
            transition: border-color 0.4s ease, transform 0.4s ease;
        }

        .stat-card:nth-child(1) { animation: fadeUp 0.7s ease 0.2s forwards; }
        .stat-card:nth-child(2) { animation: fadeUp 0.7s ease 0.35s forwards; }
        .stat-card:nth-child(3) { animation: fadeUp 0.7s ease 0.5s forwards; }

        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, var(--card-glow, rgba(201,168,76,0.05)) 0%, transparent 70%);
            pointer-events: none;
            transition: opacity 0.4s;
            opacity: 0;
        }

        .stat-card:hover { border-color: rgba(201,168,76,0.2); transform: translateY(-3px); }
        .stat-card:hover::before { opacity: 1; }

        .stat-card.books   { --card-glow: rgba(201,168,76,0.08); }
        .stat-card.members { --card-glow: rgba(100,150,255,0.08); }
        .stat-card.loans   { --card-glow: rgba(100,220,180,0.08); }

        .stat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 24px;
        }

        .stat-card.books   .stat-icon { background: rgba(201,168,76,0.1);  color: var(--gold); }
        .stat-card.members .stat-icon { background: rgba(100,150,255,0.1); color: #8aabf7; }
        .stat-card.loans   .stat-icon { background: rgba(100,220,180,0.1); color: #6edbb4; }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px; font-weight: 600;
            color: #fff; line-height: 1; margin-bottom: 6px;
        }

        .stat-label { font-size: 12px; color: rgba(255,255,255,0.35); letter-spacing: 0.5px; }

        .stat-decoration {
            position: absolute; right: 20px; bottom: 16px;
            font-size: 64px; opacity: 0.04; line-height: 1;
        }

        .section-heading {
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp 0.7s ease 0.6s forwards;
        }

        .section-heading-line { height: 0.5px; flex: 1; background: rgba(255,255,255,0.06); }

        .section-heading-text {
            font-size: 10px; letter-spacing: 2.5px;
            text-transform: uppercase; color: rgba(255,255,255,0.25); white-space: nowrap;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px; margin-bottom: 48px;
            opacity: 0;
            animation: fadeUp 0.7s ease 0.7s forwards;
        }

        .action-card {
            display: flex; align-items: center; gap: 16px;
            padding: 22px 24px;
            background: var(--ink-2);
            border: 0.5px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            text-decoration: none;
            color: rgba(255,255,255,0.6);
            transition: all 0.35s ease;
            position: relative; overflow: hidden;
        }

        .action-card::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(201,168,76,0.05) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.35s;
        }

        .action-card:hover {
            color: #fff;
            border-color: rgba(201,168,76,0.25);
            transform: translateY(-2px);
        }

        .action-card:hover::after { opacity: 1; }

        .action-icon {
            width: 44px; height: 44px; border-radius: 11px;
            background: var(--fog);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
            transition: background 0.35s, color 0.35s;
        }

        .action-card:hover .action-icon { background: var(--gold-dim); color: var(--gold); }

        .action-label { font-size: 13.5px; font-weight: 400; }

        .action-arrow {
            margin-left: auto; font-size: 16px;
            opacity: 0; transform: translateX(-6px);
            transition: opacity 0.3s, transform 0.3s;
        }

        .action-card:hover .action-arrow { opacity: 0.5; transform: translateX(0); }

        .alert {
            padding: 14px 20px; border-radius: 10px;
            margin-bottom: 28px; font-size: 13.5px;
            display: flex; align-items: center; gap: 10px;
            animation: fadeUp 0.5s ease forwards;
        }

        .alert-success {
            background: rgba(110,219,180,0.08);
            border: 0.5px solid rgba(110,219,180,0.2);
            color: #6edbb4;
        }

        .alert-danger {
            background: rgba(255,100,100,0.08);
            border: 0.5px solid rgba(255,100,100,0.2);
            color: #ff8080;
        }

        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 4px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-eyebrow">Library Management</div>
        <div class="brand-name">Library<span>MS</span></div>
    </div>

    <nav class="nav-section">
        <div class="nav-label">Main</div>
        <a href="/dashboard" class="nav-link active">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Collection</div>
        <a href="/books" class="nav-link">
            <i class="bi bi-journal-bookmark"></i> All Books
        </a>
        <a href="/books/add" class="nav-link">
            <i class="bi bi-plus-circle"></i> Add Book
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Members</div>
        <a href="/members" class="nav-link">
            <i class="bi bi-people"></i> All Members
        </a>
        <a href="/members/add" class="nav-link">
            <i class="bi bi-person-plus"></i> Add Member
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Circulation</div>
        <a href="/loans" class="nav-link">
            <i class="bi bi-arrow-left-right"></i> Manage Loans
        </a>
    </nav>

    <div class="nav-logout">
        <a href="/logout">
            <i class="bi bi-box-arrow-left"></i> Sign Out
        </a>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div class="topbar-title">Curator's Chamber</div>
        <div class="topbar-right">
            <div class="topbar-time" id="clock"></div>
            <div class="topbar-badge">
                <i class="bi bi-shield-check" style="font-size:12px;"></i>
                Curator
            </div>
        </div>
    </div>

    <div class="content">

        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="hero">
            <div class="hero-sub">Welcome back</div>
            <h1 class="hero-heading">The Archive<br>Awaits, <em>Curator.</em></h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card books">
                <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
                <div class="stat-number">—</div>
                <div class="stat-label">Total Books</div>
                <div class="stat-decoration"><i class="bi bi-journal-bookmark-fill"></i></div>
            </div>
            <div class="stat-card members">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number">—</div>
                <div class="stat-label">Registered Members</div>
                <div class="stat-decoration"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="stat-card loans">
                <div class="stat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div class="stat-number">—</div>
                <div class="stat-label">Active Loans</div>
                <div class="stat-decoration"><i class="bi bi-arrow-left-right"></i></div>
            </div>
        </div>

        <div class="section-heading">
            <div class="section-heading-text">Quick Actions</div>
            <div class="section-heading-line"></div>
        </div>

        <div class="actions-grid">
            <a href="/books/add" class="action-card">
                <div class="action-icon"><i class="bi bi-plus-circle"></i></div>
                <span class="action-label">Add New Book</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
            <a href="/members/add" class="action-card">
                <div class="action-icon"><i class="bi bi-person-plus"></i></div>
                <span class="action-label">Add New Member</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
            <a href="/loans" class="action-card">
                <div class="action-icon"><i class="bi bi-arrow-left-right"></i></div>
                <span class="action-label">Manage Loans</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
            <a href="/books" class="action-card">
                <div class="action-icon"><i class="bi bi-journal-bookmark"></i></div>
                <span class="action-label">Browse Collection</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
            <a href="/members" class="action-card">
                <div class="action-icon"><i class="bi bi-people"></i></div>
                <span class="action-label">View All Members</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
        </div>

    </div>
</main>

<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleTimeString('en-US', {
            hour: '2-digit', minute: '2-digit', hour12: true
        });
    }
    updateClock();
    setInterval(updateClock, 1000);

    const links = document.querySelectorAll('.nav-link');
    links.forEach(link => {
        if (link.href === window.location.href) {
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        }
    });
</script>
</body>
</html>