<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --gold: #c9a84c;
            --gold-dim: rgba(201,168,76,0.15);
            --ink: #0a0a0f;
            --ink-2: #111118;
            --fog: rgba(255,255,255,0.06);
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
            position: fixed; inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 15% 20%, rgba(201,168,76,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 85% 80%, rgba(100,80,180,0.06) 0%, transparent 60%);
            pointer-events: none; z-index: 0;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: rgba(10,10,15,0.95);
            border-right: 0.5px solid rgba(201,168,76,0.12);
            backdrop-filter: blur(20px);
            display: flex; flex-direction: column;
            z-index: 100; overflow-y: auto;
        }

        .sidebar-brand {
            padding: 36px 28px 28px;
            border-bottom: 0.5px solid rgba(255,255,255,0.06);
        }

        .brand-eyebrow {
            font-size: 9px; letter-spacing: 3px;
            text-transform: uppercase; color: var(--gold);
            opacity: 0.8; margin-bottom: 6px;
        }

        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 600;
            color: #fff; letter-spacing: 0.5px;
        }

        .brand-name span { color: var(--gold); }

        .nav-section { padding: 24px 0 0; flex: 1; }

        .nav-label {
            font-size: 9px; letter-spacing: 2.5px;
            text-transform: uppercase; color: rgba(255,255,255,0.2);
            padding: 0 28px 8px;
        }

        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 28px;
            color: rgba(255,255,255,0.45);
            text-decoration: none; font-size: 13.5px;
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
            height: 0.5px; background: rgba(255,255,255,0.05);
            margin: 16px 28px;
        }

        .nav-logout { padding: 24px 28px 32px; }

        .nav-logout a {
            display: flex; align-items: center; gap: 10px;
            color: rgba(255,100,100,0.6);
            text-decoration: none; font-size: 13px;
            transition: color 0.3s;
        }

        .nav-logout a:hover { color: rgba(255,100,100,0.9); }

        /* ── Main ── */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; position: relative; z-index: 1; }

        .topbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 48px;
            background: rgba(10,10,15,0.7);
            backdrop-filter: blur(20px);
            border-bottom: 0.5px solid rgba(255,255,255,0.05);
        }

        .topbar-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px; font-weight: 400;
            color: rgba(255,255,255,0.7); letter-spacing: 0.5px;
        }

        .topbar-badge {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 14px;
            background: var(--gold-dim);
            border: 0.5px solid rgba(201,168,76,0.2);
            border-radius: 20px;
            font-size: 12px; color: var(--gold);
        }

        .page-content { padding: 48px; }

        /* ── Flash alerts ── */
        .flash-success, .flash-error {
            padding: 14px 20px; border-radius: 10px;
            margin-bottom: 28px; font-size: 13.5px;
            display: flex; align-items: center; gap: 10px;
            animation: fadeUp 0.5s ease forwards;
        }

        .flash-success {
            background: rgba(110,219,180,0.08);
            border: 0.5px solid rgba(110,219,180,0.2);
            color: #6edbb4;
        }

        .flash-error {
            background: rgba(255,100,100,0.08);
            border: 0.5px solid rgba(255,100,100,0.2);
            color: #ff8080;
        }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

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
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Collection</div>
        <a href="<?= base_url('books') ?>" class="nav-link <?= str_starts_with(uri_string(), 'books') && !str_contains(uri_string(), 'add') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> All Books
        </a>
        <a href="<?= base_url('books/add') ?>" class="nav-link <?= uri_string() === 'books/add' ? 'active' : '' ?>">
            <i class="bi bi-plus-circle"></i> Add Book
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Members</div>
        <a href="<?= base_url('members') ?>" class="nav-link <?= str_starts_with(uri_string(), 'members') && !str_contains(uri_string(), 'add') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> All Members
        </a>
        <a href="<?= base_url('members/add') ?>" class="nav-link <?= uri_string() === 'members/add' ? 'active' : '' ?>">
            <i class="bi bi-person-plus"></i> Add Member
        </a>

        <div class="nav-spacer"></div>
        <div class="nav-label">Circulation</div>
        <a href="<?= base_url('loans') ?>" class="nav-link <?= str_starts_with(uri_string(), 'loans') ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i> Manage Loans
        </a>
    </nav>
    <div class="nav-logout">
        <a href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-left"></i> Sign Out
        </a>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="topbar-title">LibraryMS</div>
        <div class="topbar-badge">
            <i class="bi bi-shield-check" style="font-size:12px;"></i>
            Curator
        </div>
    </div>

    <div class="page-content">
        <?php if (session()->getFlashdata('message')): ?>
            <div class="flash-success">
                <i class="bi bi-check-circle"></i>
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-error">
                <i class="bi bi-exclamation-circle"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<script>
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