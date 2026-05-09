<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
:root {
    --gold: #C9A84C;
    --gold-light: #E8D5A3;
    --gold-dim: #7A6030;
    --parchment: #F5F0E8;
    --ink: #0A0904;
}

/* ── PAGE HEADER ── */
.loans-header {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1.5rem;
    animation: fadeUp 0.5s ease both;
}
.page-eyebrow {
    font-size: 9px; letter-spacing: 0.4em; text-transform: uppercase;
    color: var(--gold-dim); margin-bottom: 10px;
    display: flex; align-items: center; gap: 12px;
}
.page-eyebrow::after {
    content: ''; flex: 1; max-width: 50px; height: 1px;
    background: linear-gradient(90deg, var(--gold-dim), transparent);
}
.page-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 52px; font-weight: 300; line-height: 1.05;
    color: var(--parchment);
}
.page-title em { font-style: italic; color: var(--gold); }
.page-subtitle { margin-top: 8px; font-size: 13px; color: rgba(245,240,232,0.35); }

/* ── STATS ── */
.stats-row {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 1px; margin-bottom: 2.5rem;
    border: 1px solid rgba(201,168,76,0.1);
    border-radius: 2px; overflow: hidden;
    animation: fadeUp 0.5s 0.07s ease both;
}
.stat-cell {
    background: rgba(201,168,76,0.03);
    padding: 1.1rem 1.4rem; transition: background 0.2s;
}
.stat-cell:hover { background: rgba(201,168,76,0.06); }
.stat-cell + .stat-cell { border-left: 1px solid rgba(201,168,76,0.08); }
.stat-label {
    font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(201,168,76,0.4); margin-bottom: 6px;
}
.stat-value {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px; font-weight: 300; color: var(--parchment);
}
.stat-value.gold { color: var(--gold); }

/* ── BORROW PANEL ── */
.borrow-panel {
    background: rgba(245,240,232,0.02);
    border: 1px solid rgba(201,168,76,0.12);
    border-radius: 2px;
    margin-bottom: 3rem;
    position: relative;
    animation: fadeUp 0.5s 0.1s ease both;
    overflow: hidden;
}
.borrow-panel::before {
    content: ''; position: absolute;
    top: 0; left: 15%; right: 15%; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}
.borrow-panel::after {
    content: ''; position: absolute;
    top: -1px; right: -1px; width: 36px; height: 36px;
    border-top: 1px solid rgba(201,168,76,0.4);
    border-right: 1px solid rgba(201,168,76,0.4);
}
.borrow-corner-bl {
    position: absolute; bottom: -1px; left: -1px;
    width: 36px; height: 36px;
    border-bottom: 1px solid rgba(201,168,76,0.2);
    border-left: 1px solid rgba(201,168,76,0.2);
    pointer-events: none;
}

.borrow-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(201,168,76,0.08);
    display: flex; align-items: center; justify-content: space-between;
    cursor: pointer; user-select: none;
}
.borrow-header-left { display: flex; align-items: center; gap: 12px; }
.borrow-header-icon {
    width: 36px; height: 36px; border-radius: 1px;
    background: rgba(201,168,76,0.1);
    border: 1px solid rgba(201,168,76,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); flex-shrink: 0;
}
.borrow-header-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px; font-weight: 400; color: var(--parchment);
}
.borrow-header-sub {
    font-size: 12px; color: rgba(245,240,232,0.3); margin-top: 2px;
}
.borrow-toggle {
    color: rgba(201,168,76,0.5); transition: transform 0.3s;
    display: flex; align-items: center;
}
.borrow-toggle.open { transform: rotate(180deg); }

.borrow-body {
    padding: 2rem;
    display: grid; grid-template-columns: 1fr 1fr 1fr auto;
    gap: 1rem; align-items: end;
    max-height: 200px; overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1), padding 0.4s;
}
.borrow-body.collapsed { max-height: 0; padding-top: 0; padding-bottom: 0; }

.field { display: flex; flex-direction: column; gap: 7px; }
.field-label {
    font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--gold-dim); font-weight: 500;
}
.field-input {
    background: rgba(10,9,4,0.7);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 1px; padding: 0.7rem 1rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px; color: var(--parchment); font-weight: 300;
    outline: none; width: 100%;
    transition: border-color 0.25s, box-shadow 0.25s;
    -webkit-appearance: none;
}
.field-input::placeholder { color: rgba(245,240,232,0.2); }
.field-input:hover  { border-color: rgba(201,168,76,0.3); }
.field-input:focus  {
    border-color: rgba(201,168,76,0.55);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.06);
    background: rgba(201,168,76,0.02);
}
.field-input[type="number"] { -moz-appearance: textfield; }
.field-input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; }

.btn-borrow {
    display: flex; align-items: center; gap: 8px;
    background: var(--gold); color: var(--ink);
    border: none; border-radius: 1px;
    padding: 0.7rem 1.6rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase;
    cursor: pointer; white-space: nowrap;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    height: fit-content;
}
.btn-borrow:hover {
    background: var(--gold-light);
    box-shadow: 0 6px 24px rgba(201,168,76,0.25);
    transform: translateY(-1px);
}
.btn-borrow:active { transform: translateY(0); }

/* ── SECTION TITLE ── */
.section-eyebrow {
    font-size: 9px; letter-spacing: 0.4em; text-transform: uppercase;
    color: var(--gold-dim); margin-bottom: 1.25rem;
    display: flex; align-items: center; gap: 16px;
    animation: fadeUp 0.5s 0.14s ease both;
}
.section-eyebrow::after {
    content: ''; flex: 1; height: 1px;
    background: linear-gradient(90deg, rgba(201,168,76,0.2), transparent);
}

/* ── FILTER + SEARCH ── */
.table-controls {
    display: flex; align-items: center; gap: 1rem;
    margin-bottom: 1.25rem; flex-wrap: wrap;
    animation: fadeUp 0.5s 0.16s ease both;
}
.search-wrap { position: relative; min-width: 200px; max-width: 300px; flex: 1; }
.search-wrap svg {
    position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
    color: rgba(201,168,76,0.35); pointer-events: none;
}
.search-input {
    width: 100%;
    background: rgba(10,9,4,0.7);
    border: 1px solid rgba(201,168,76,0.15); border-radius: 1px;
    padding: 0.6rem 0.9rem 0.6rem 2.2rem;
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    color: var(--parchment); outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
}
.search-input::placeholder { color: rgba(245,240,232,0.2); }
.search-input:focus {
    border-color: rgba(201,168,76,0.45);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.05);
}

.filter-chips { display: flex; gap: 6px; flex-wrap: wrap; }
.chip {
    padding: 5px 14px; border-radius: 100px;
    font-size: 11px; letter-spacing: 0.05em;
    border: 1px solid rgba(201,168,76,0.18);
    color: rgba(245,240,232,0.4); background: transparent;
    cursor: pointer; transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
}
.chip:hover { border-color: rgba(201,168,76,0.4); color: var(--gold-light); }
.chip.active { background: rgba(201,168,76,0.12); border-color: rgba(201,168,76,0.5); color: var(--gold); }

/* ── TABLE ── */
.table-wrap {
    border: 1px solid rgba(201,168,76,0.1);
    border-radius: 2px; overflow: hidden;
    animation: fadeUp 0.5s 0.18s ease both;
    position: relative;
}
.table-wrap::before {
    content: ''; position: absolute;
    top: 0; left: 15%; right: 15%; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.28), transparent);
    z-index: 2;
}

table { width: 100%; border-collapse: collapse; table-layout: fixed; }

thead tr {
    background: rgba(201,168,76,0.04);
    border-bottom: 1px solid rgba(201,168,76,0.12);
}
th {
    padding: 0.85rem 1.2rem;
    font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(201,168,76,0.45); font-weight: 500; text-align: left;
    white-space: nowrap;
}
th:nth-child(1) { width: 24%; }
th:nth-child(2) { width: 18%; }
th:nth-child(3) { width: 14%; }
th:nth-child(4) { width: 14%; }
th:nth-child(5) { width: 16%; }
th:nth-child(6) { width: 14%; text-align: right; }

tbody tr {
    border-bottom: 1px solid rgba(201,168,76,0.06);
    transition: background 0.18s;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(201,168,76,0.04); }

td {
    padding: 1rem 1.2rem;
    font-size: 13.5px; color: rgba(245,240,232,0.6);
    vertical-align: middle; overflow: hidden;
    text-overflow: ellipsis; white-space: nowrap;
}

.cell-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 16px; color: var(--parchment) !important; font-weight: 400;
}
.cell-member { color: rgba(245,240,232,0.5) !important; font-size: 13px !important; }
.cell-date   { font-size: 12px !important; color: rgba(245,240,232,0.35) !important; font-variant-numeric: tabular-nums; }

/* STATUS BADGE */
.status-badge {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; letter-spacing: 0.04em; white-space: nowrap;
}
.status-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.status-active   { color: rgba(201,168,76,0.85); }
.status-active .status-dot   { background: var(--gold); animation: dotPulse 2.2s ease-in-out infinite; }
.status-returned { color: rgba(110,185,120,0.8); }
.status-returned .status-dot { background: rgba(110,185,120,0.8); }
.status-overdue  { color: rgba(220,100,80,0.85); }
.status-overdue .status-dot  { background: rgba(220,100,80,0.85); animation: dotPulse 1.5s ease-in-out infinite; }

@keyframes dotPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.4; transform: scale(0.75); }
}

/* ACTION CELL */
td:last-child { text-align: right; }
.btn-return {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 14px; border-radius: 1px;
    font-size: 10.5px; letter-spacing: 0.07em; text-transform: uppercase;
    text-decoration: none; font-family: 'DM Sans', sans-serif;
    border: 1px solid rgba(201,168,76,0.3);
    color: var(--gold); background: transparent;
    transition: all 0.18s; cursor: pointer; white-space: nowrap;
}
.btn-return:hover {
    background: rgba(201,168,76,0.1); border-color: rgba(201,168,76,0.6);
    box-shadow: 0 4px 16px rgba(201,168,76,0.12);
    transform: translateY(-1px);
}
.btn-return:active { transform: translateY(0); }

.returned-label {
    font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase;
    color: rgba(110,185,120,0.5); display: inline-flex; align-items: center; gap: 5px;
}

/* ROW NUMBERS */
.row-num {
    font-size: 10.5px; color: rgba(245,240,232,0.15);
    font-variant-numeric: tabular-nums; margin-right: 6px;
    transition: color 0.2s;
}
tbody tr:hover .row-num { color: var(--gold-dim); }

/* EMPTY STATE */
.empty-state {
    padding: 5rem 2rem; text-align: center;
}
.empty-icon {
    width: 52px; height: 52px; margin: 0 auto 1.25rem;
    border: 1px solid rgba(201,168,76,0.2); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: rgba(201,168,76,0.35);
}
.empty-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px; font-weight: 300; color: rgba(245,240,232,0.4); margin-bottom: 6px;
}
.empty-sub { font-size: 13px; color: rgba(245,240,232,0.2); }

/* TABLE FOOTER */
.table-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.9rem 1.2rem;
    border-top: 1px solid rgba(201,168,76,0.08);
    background: rgba(201,168,76,0.02);
    animation: fadeUp 0.5s 0.22s ease both;
}
.table-footer-info { font-size: 12px; color: rgba(245,240,232,0.22); }
.table-footer-info span { color: rgba(245,240,232,0.4); }

/* RETURN CONFIRM OVERLAY */
.overlay {
    position: fixed; inset: 0;
    background: rgba(5,4,2,0.88);
    z-index: 500; display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: opacity 0.25s;
    backdrop-filter: blur(6px);
}
.overlay.show { opacity: 1; pointer-events: all; }
.confirm-card {
    background: #0E0D08;
    border: 1px solid rgba(201,168,76,0.18);
    border-radius: 2px; padding: 2.5rem 2rem 2rem;
    width: 400px; max-width: 90vw;
    position: relative;
    transform: translateY(14px); transition: transform 0.25s;
}
.overlay.show .confirm-card { transform: translateY(0); }
.confirm-card::before {
    content: ''; position: absolute; top: 0; left: 20%; right: 20%; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.35), transparent);
}
.confirm-eyebrow {
    font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(110,185,120,0.6); margin-bottom: 10px;
}
.confirm-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 26px; font-weight: 300; color: var(--parchment); margin-bottom: 8px;
}
.confirm-highlight { font-style: italic; color: var(--gold); }
.confirm-sub {
    font-size: 13px; color: rgba(245,240,232,0.3);
    margin-bottom: 2rem; line-height: 1.65;
}
.confirm-actions { display: flex; gap: 10px; }
.btn-cancel {
    flex: 1; padding: 0.7rem; border-radius: 1px;
    border: 1px solid rgba(245,240,232,0.12);
    background: transparent; color: rgba(245,240,232,0.45);
    font-family: 'DM Sans', sans-serif; font-size: 12px;
    letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
    transition: all 0.18s;
}
.btn-cancel:hover { border-color: rgba(245,240,232,0.3); color: var(--parchment); }
.btn-confirm-return {
    flex: 1; padding: 0.7rem; border-radius: 1px;
    border: 1px solid rgba(110,185,120,0.3);
    background: rgba(110,185,120,0.08); color: rgba(110,185,120,0.9);
    font-family: 'DM Sans', sans-serif; font-size: 12px;
    letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
    text-decoration: none; display: flex; align-items: center; justify-content: center;
    transition: all 0.18s;
}
.btn-confirm-return:hover {
    background: rgba(110,185,120,0.15); border-color: rgba(110,185,120,0.5);
}

/* ANIMATIONS */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes rowIn {
    from { opacity: 0; transform: translateX(-5px); }
    to   { opacity: 1; transform: translateX(0); }
}
tbody tr { animation: rowIn 0.35s ease both; }
tbody tr:nth-child(1) { animation-delay: 0.22s; }
tbody tr:nth-child(2) { animation-delay: 0.26s; }
tbody tr:nth-child(3) { animation-delay: 0.30s; }
tbody tr:nth-child(4) { animation-delay: 0.34s; }
tbody tr:nth-child(5) { animation-delay: 0.38s; }
tbody tr:nth-child(6) { animation-delay: 0.42s; }
tbody tr:nth-child(7) { animation-delay: 0.46s; }
tbody tr:nth-child(8) { animation-delay: 0.50s; }
</style>

<!-- RETURN CONFIRM OVERLAY -->
<div class="overlay" id="overlay">
    <div class="confirm-card">
        <div class="confirm-eyebrow">Confirm Return</div>
        <div class="confirm-title">
            Return <span class="confirm-highlight" id="confirmBookName">this book</span>?
        </div>
        <p class="confirm-sub">
            The volume will be marked as returned and made available for other patrons in the collection.
        </p>
        <div class="confirm-actions">
            <button class="btn-cancel" onclick="closeOverlay()">Cancel</button>
            <a class="btn-confirm-return" id="confirmReturnLink" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" style="margin-right:5px">
                    <path d="M2 6h8M6 2l4 4-4 4"/>
                </svg>
                Confirm Return
            </a>
        </div>
    </div>
</div>

<!-- PAGE HEADER -->
<div class="loans-header">
    <div>
        <div class="page-eyebrow">Circulation · Active</div>
        <h1 class="page-title">Manage <em>Loans</em></h1>
        <p class="page-subtitle">Track borrowing, returns, and overdue volumes</p>
    </div>
</div>

<!-- STATS ROW -->
<div class="stats-row" id="statsRow">
    <div class="stat-cell">
        <div class="stat-label">Total Loans</div>
        <div class="stat-value gold" id="statTotal">—</div>
    </div>
    <div class="stat-cell">
        <div class="stat-label">Active</div>
        <div class="stat-value" id="statActive">—</div>
    </div>
    <div class="stat-cell">
        <div class="stat-label">Returned</div>
        <div class="stat-value" id="statReturned">—</div>
    </div>
    <div class="stat-cell">
        <div class="stat-label">Overdue</div>
        <div class="stat-value" id="statOverdue">—</div>
    </div>
</div>

<!-- BORROW PANEL -->
<div class="borrow-panel">
    <div class="borrow-corner-bl"></div>
    <div class="borrow-header" id="borrowToggleBtn" onclick="toggleBorrow()">
        <div class="borrow-header-left">
            <div class="borrow-header-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M2 4h10v8H2z"/><path d="M5 4V2h4v2"/><path d="M8 7v4m-2-2h4"/>
                </svg>
            </div>
            <div>
                <div class="borrow-header-title">Issue a Volume</div>
                <div class="borrow-header-sub">Assign a book to a library member</div>
            </div>
        </div>
        <div class="borrow-toggle" id="borrowChevron">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 6l4 4 4-4"/>
            </svg>
        </div>
    </div>
    <form action="<?= base_url('loans/borrow') ?>" method="POST">
        <div class="borrow-body" id="borrowBody">
            <div class="field">
                <label class="field-label" for="book_id">Book ID</label>
                <input class="field-input" type="number" id="book_id" name="book_id"
                    placeholder="e.g. 12" required>
            </div>
            <div class="field">
                <label class="field-label" for="member_id">Member ID</label>
                <input class="field-input" type="number" id="member_id" name="member_id"
                    placeholder="e.g. 7" required>
            </div>
            <div class="field">
                <label class="field-label" for="due_date">Due Date (optional)</label>
                <input class="field-input" type="date" id="due_date" name="due_date">
            </div>
            <button class="btn-borrow" type="submit">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6.5 1v11M1 6.5h11"/>
                </svg>
                Issue
            </button>
        </div>
    </form>
</div>

<!-- LOANS TABLE -->
<div class="section-eyebrow">Current Loans</div>

<div class="table-controls">
    <div class="search-wrap">
        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="5.5" cy="5.5" r="4"/><path d="M9.5 9.5l3 3"/>
        </svg>
        <input class="search-input" type="text" id="searchInput" placeholder="Search book, member…">
    </div>
    <div class="filter-chips">
        <button class="chip active" data-filter="all">All</button>
        <button class="chip" data-filter="active">Active</button>
        <button class="chip" data-filter="returned">Returned</button>
        <button class="chip" data-filter="overdue">Overdue</button>
    </div>
</div>

<div class="table-wrap">
    <table id="loansTable">
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Member</th>
                <th>Borrowed</th>
                <th>Due / Returned</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="loansBody">
            <?php foreach ($loans as $i => $loan): ?>
            <?php
                $isReturned = !empty($loan['return_date']);
                $borrowDate = $loan['borrow_date'] ?? '';
                $returnDate = $loan['return_date'] ?? '';
                // Simple overdue check: if not returned and borrow date > 14 days ago
                $isOverdue = false;
                if (!$isReturned && $borrowDate) {
                    $diff = (time() - strtotime($borrowDate)) / 86400;
                    $isOverdue = $diff > 14;
                }
                $statusClass = $isReturned ? 'status-returned' : ($isOverdue ? 'status-overdue' : 'status-active');
                $statusLabel = $isReturned ? 'Returned' : ($isOverdue ? 'Overdue' : 'On Loan');
            ?>
            <tr data-status="<?= $isReturned ? 'returned' : ($isOverdue ? 'overdue' : 'active') ?>"
                data-title="<?= strtolower(esc($loan['title'])) ?>"
                data-member="<?= strtolower(esc($loan['name'])) ?>">
                <td>
                    <span class="row-num"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="cell-title"><?= esc($loan['title']) ?></span>
                </td>
                <td class="cell-member"><?= esc($loan['name']) ?></td>
                <td class="cell-date"><?= esc($borrowDate) ?></td>
                <td class="cell-date">
                    <?= $isReturned ? esc($returnDate) : ($isOverdue ? '<span style="color:rgba(220,100,80,0.75)">Overdue</span>' : '—') ?>
                </td>
                <td>
                    <span class="status-badge <?= $statusClass ?>">
                        <span class="status-dot"></span>
                        <?= $statusLabel ?>
                    </span>
                </td>
                <td>
                    <?php if (!$isReturned): ?>
                        <button class="btn-return"
                            onclick="askReturn(<?= $loan['id'] ?>, '<?= esc(addslashes($loan['title'])) ?>')">
                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 5.5H2m0 0l3-3M2 5.5l3 3"/>
                            </svg>
                            Return
                        </button>
                    <?php else: ?>
                        <span class="returned-label">
                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2 5.5l2.5 2.5 4.5-4.5"/>
                            </svg>
                            Done
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (empty($loans)): ?>
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 4h6v14H4zM10 4h6v14h-6z"/><path d="M16 4l4 1.5v11L16 18z"/>
            </svg>
        </div>
        <div class="empty-title">No loans recorded</div>
        <p class="empty-sub">Issue a volume above to get started</p>
    </div>
    <?php endif; ?>
</div>

<div class="table-footer">
    <div class="table-footer-info">
        Showing <span id="footerCount"><?= count($loans) ?></span> of <span><?= count($loans) ?></span> loans
    </div>
</div>

<script>
(function () {
    // ── STATS ──
    const rows = Array.from(document.querySelectorAll('#loansBody tr'));
    const total    = rows.length;
    const active   = rows.filter(r => r.dataset.status === 'active').length;
    const returned = rows.filter(r => r.dataset.status === 'returned').length;
    const overdue  = rows.filter(r => r.dataset.status === 'overdue').length;
    document.getElementById('statTotal').textContent    = total;
    document.getElementById('statActive').textContent   = active;
    document.getElementById('statReturned').textContent = returned;
    document.getElementById('statOverdue').textContent  = overdue;

    // ── BORROW PANEL TOGGLE ──
    let borrowOpen = true;
    window.toggleBorrow = function () {
        borrowOpen = !borrowOpen;
        document.getElementById('borrowBody').classList.toggle('collapsed', !borrowOpen);
        document.getElementById('borrowChevron').classList.toggle('open', borrowOpen);
    };
    // start open
    document.getElementById('borrowChevron').classList.add('open');

    // ── FILTER + SEARCH ──
    let currentFilter = 'all';
    let currentSearch = '';

    document.querySelectorAll('.chip').forEach(chip => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            currentFilter = chip.dataset.filter;
            applyFilters();
        });
    });

    document.getElementById('searchInput').addEventListener('input', e => {
        currentSearch = e.target.value.toLowerCase();
        applyFilters();
    });

    function applyFilters() {
        let visible = 0;
        rows.forEach((tr, i) => {
            const matchFilter = currentFilter === 'all' || tr.dataset.status === currentFilter;
            const matchSearch = !currentSearch
                || tr.dataset.title.includes(currentSearch)
                || tr.dataset.member.includes(currentSearch);
            const show = matchFilter && matchSearch;
            tr.style.display = show ? '' : 'none';
            if (show) {
                visible++;
                tr.style.animation = 'none';
                requestAnimationFrame(() => {
                    tr.style.animation = `rowIn 0.3s ${0.03 * visible}s ease both`;
                });
            }
        });
        document.getElementById('footerCount').textContent = visible;
    }

    // ── RETURN CONFIRM ──
    window.askReturn = function (id, title) {
        document.getElementById('confirmBookName').textContent = title;
        document.getElementById('confirmReturnLink').href = `<?= base_url('loans/return/') ?>${id}`;
        document.getElementById('overlay').classList.add('show');
    };
    window.closeOverlay = function () {
        document.getElementById('overlay').classList.remove('show');
    };
    document.getElementById('overlay').addEventListener('click', e => {
        if (e.target === document.getElementById('overlay')) closeOverlay();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeOverlay(); });
})();
</script>

<?= $this->endSection() ?>