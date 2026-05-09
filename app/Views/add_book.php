<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .page-hero {
        margin-bottom: 40px;
        opacity: 0;
        transform: translateY(16px);
        animation: fadeUp 0.7s ease 0.1s forwards;
    }

    .page-hero-sub {
        font-size: 10px; letter-spacing: 3px;
        text-transform: uppercase; color: var(--gold);
        opacity: 0.7; margin-bottom: 10px;
    }

    .page-hero-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 36px; font-weight: 300;
        color: #fff; line-height: 1.1;
    }

    .page-hero-title em { font-style: italic; color: var(--gold); }

    .form-card {
        background: #111118;
        border: 0.5px solid rgba(255,255,255,0.07);
        border-radius: 18px;
        padding: 40px 44px;
        max-width: 680px;
        opacity: 0;
        transform: translateY(20px);
        animation: fadeUp 0.7s ease 0.25s forwards;
    }

    .form-group { margin-bottom: 28px; }

    .form-label {
        display: block;
        font-size: 10px; letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.35);
        margin-bottom: 10px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255,255,255,0.04);
        border: 0.5px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        color: #e8e6e0;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 300;
        outline: none;
        transition: border-color 0.3s ease, background 0.3s ease;
        -webkit-appearance: none;
    }

    .form-input::placeholder { color: rgba(255,255,255,0.18); }

    .form-input:focus {
        border-color: rgba(201,168,76,0.4);
        background: rgba(201,168,76,0.04);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-divider {
        height: 0.5px;
        background: rgba(255,255,255,0.05);
        margin: 32px 0;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 8px;
    }

    .btn-submit {
        display: inline-flex; align-items: center; gap: 10px;
        padding: 14px 32px;
        background: var(--gold);
        color: #0a0a0f;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px; font-weight: 500;
        letter-spacing: 0.5px;
        border: none; border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    .btn-submit:hover {
        background: #d9b85c;
        transform: translateY(-1px);
        box-shadow: 0 8px 24px rgba(201,168,76,0.2);
    }

    .btn-submit:active { transform: translateY(0); }

    .btn-back {
        display: inline-flex; align-items: center; gap: 8px;
        color: rgba(255,255,255,0.3);
        text-decoration: none;
        font-size: 13px;
        transition: color 0.3s ease;
    }

    .btn-back:hover { color: rgba(255,255,255,0.65); }
    .btn-back i { font-size: 14px; }
</style>

<div class="page-hero">
    <div class="page-hero-sub">Collection</div>
    <h1 class="page-hero-title">Add a New <em>Volume</em></h1>
</div>

<div class="form-card">
    <form action="<?= base_url('books/save') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label class="form-label">Title</label>
            <input class="form-input" type="text" name="title" placeholder="e.g. The Name of the Wind" required>
        </div>

        <div class="form-group">
            <label class="form-label">Author</label>
            <input class="form-input" type="text" name="author" placeholder="e.g. Patrick Rothfuss" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">ISBN</label>
                <input class="form-input" type="text" name="isbn" placeholder="e.g. 9780756404079">
            </div>
            <div class="form-group">
                <label class="form-label">Genre</label>
                <input class="form-input" type="text" name="genre" placeholder="e.g. Fantasy">
            </div>
        </div>

        <div class="form-divider"></div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="bi bi-plus-circle"></i> Add to Collection
            </button>
            <a href="<?= base_url('books') ?>" class="btn-back">
                <i class="bi bi-arrow-left"></i> Back to Books
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>