<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholar Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: #16213e;
            color: #fff;
            width: 240px;
            position: fixed;
            top: 0; left: 0;
            padding-top: 20px;
        }
        .sidebar .brand {
            font-size: 1.2rem;
            font-weight: 700;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            letter-spacing: 1px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            margin-left: 240px;
            padding: 30px;
        }
        .topbar {
            background: #fff;
            padding: 15px 30px;
            margin: -30px -30px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .book-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .book-card .card-img-top {
            height: 160px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #fff;
        }
        .badge-available { background-color: #d4edda; color: #155724; }
        .badge-loaned    { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand"><i class="bi bi-book-half me-2"></i>LibraryMS</div>
    <nav class="mt-3">
        <a href="/" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="/books" class="nav-link"><i class="bi bi-journal-bookmark"></i> Browse Books</a>
        <a href="/loans" class="nav-link"><i class="bi bi-arrow-left-right"></i> My Loans</a>
        <hr style="border-color:rgba(255,255,255,0.1); margin: 10px 20px;">
        <a href="/logout" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0 fw-bold">Scholar Dashboard</h5>
        <span class="text-muted"><i class="bi bi-person-circle me-1"></i> Member</span>
    </div>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('message') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Welcome Banner -->
    <div class="p-4 mb-4 rounded-3 text-white" style="background: linear-gradient(135deg, #16213e, #0f3460);">
        <h4 class="fw-bold"><i class="bi bi-mortarboard-fill me-2"></i>Welcome, Scholar!</h4>
        <p class="mb-2 opacity-75">Browse the collection and borrow books from the library.</p>
        <a href="/books" class="btn btn-light btn-sm fw-semibold">
            <i class="bi bi-search me-1"></i> Browse Books
        </a>
    </div>

    <!-- Quick Links -->
    <h6 class="text-muted fw-semibold mb-3">QUICK LINKS</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="/books" class="btn btn-outline-primary w-100 py-3 rounded-3 fw-semibold">
                <i class="bi bi-journal-bookmark-fill me-2"></i> Browse All Books
            </a>
        </div>
        <div class="col-md-6">
            <a href="/loans" class="btn btn-outline-secondary w-100 py-3 rounded-3 fw-semibold">
                <i class="bi bi-arrow-left-right me-2"></i> View My Loans
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>