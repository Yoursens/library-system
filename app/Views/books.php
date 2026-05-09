<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LibraryMS — Books</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --gold: #C9A84C;
  --gold-light: #E8D5A3;
  --gold-dim: #7A6030;
  --ink: #0A0904;
  --ink-2: #111209;
  --parchment: #F5F0E8;
  --sidebar-w: 260px;
}

html { scroll-behavior: smooth; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--ink);
  color: var(--parchment);
  min-height: 100vh;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed; inset: 0;
  background:
    radial-gradient(ellipse 55% 45% at 75% 15%, rgba(201,168,76,0.07) 0%, transparent 60%),
    radial-gradient(ellipse 35% 55% at 15% 85%, rgba(201,168,76,0.04) 0%, transparent 50%);
  pointer-events: none; z-index: 0;
}

body::after {
  content: '';
  position: fixed; inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events: none; z-index: 0; opacity: 0.5;
}

/* ── SIDEBAR ── */
.sidebar {
  position: fixed; top: 0; left: 0; bottom: 0;
  width: var(--sidebar-w);
  background: rgba(10,9,4,0.97);
  border-right: 1px solid rgba(201,168,76,0.12);
  display: flex; flex-direction: column;
  z-index: 100;
  backdrop-filter: blur(20px);
}

.sidebar-brand {
  padding: 2rem 1.75rem 1.5rem;
  border-bottom: 1px solid rgba(201,168,76,0.1);
}
.sidebar-brand-label {
  font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
  color: var(--gold-dim); margin-bottom: 6px;
}
.sidebar-brand-name {
  font-family: 'Cormorant Garamond', serif;
  font-size: 26px; font-weight: 600;
  color: var(--parchment);
}
.sidebar-brand-name span { color: var(--gold); }

.sidebar-nav { flex: 1; padding: 1.5rem 0; overflow-y: auto; }

.nav-section-label {
  font-size: 8px; letter-spacing: 0.35em; text-transform: uppercase;
  color: rgba(201,168,76,0.4); padding: 0 1.75rem;
  margin: 1.25rem 0 0.5rem;
}

.nav-item {
  display: flex; align-items: center; gap: 10px;
  padding: 0.6rem 1.75rem;
  color: rgba(245,240,232,0.45);
  text-decoration: none; font-size: 13.5px;
  transition: color 0.2s, background 0.2s;
  position: relative; cursor: pointer;
}
.nav-item:hover { color: var(--gold-light); background: rgba(201,168,76,0.05); }
.nav-item.active { color: var(--gold); background: rgba(201,168,76,0.08); }
.nav-item.active::before {
  content: ''; position: absolute; left: 0; top: 20%; bottom: 20%;
  width: 2px; background: var(--gold); border-radius: 0 2px 2px 0;
}
.nav-icon { width: 16px; height: 16px; opacity: 0.7; flex-shrink: 0; display: flex; align-items: center; }
.nav-item.active .nav-icon { opacity: 1; }

.sidebar-footer {
  padding: 1.25rem 1.75rem;
  border-top: 1px solid rgba(201,168,76,0.1);
}
.sign-out-btn {
  display: flex; align-items: center; gap: 8px;
  color: rgba(180,60,60,0.6); font-size: 13px;
  cursor: pointer; text-decoration: none; transition: color 0.2s;
}
.sign-out-btn:hover { color: rgba(220,80,80,0.9); }

/* ── TOPBAR ── */
.topbar {
  position: fixed; top: 0; left: var(--sidebar-w); right: 0;
  height: 56px;
  background: rgba(10,9,4,0.88);
  border-bottom: 1px solid rgba(201,168,76,0.08);
  display: flex; align-items: center; justify-content: space-between;
  padding: 0 2.5rem;
  z-index: 90; backdrop-filter: blur(20px);
}
.topbar-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 15px; font-weight: 300; letter-spacing: 0.08em;
  color: rgba(245,240,232,0.5); text-transform: uppercase;
}
.topbar-right { display: flex; align-items: center; gap: 1rem; }
.topbar-badge {
  display: flex; align-items: center; gap: 8px;
  background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.2);
  border-radius: 100px; padding: 5px 14px; font-size: 12px;
  color: var(--gold); letter-spacing: 0.04em;
}
.topbar-dot {
  width: 6px; height: 6px; border-radius: 50%;
  background: var(--gold); opacity: 0.8;
  animation: pulse 2s ease-in-out infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 0.8; transform: scale(1); }
  50%       { opacity: 0.4; transform: scale(0.8); }
}

/* ── MAIN ── */
.main {
  margin-left: var(--sidebar-w);
  padding-top: 56px;
  min-height: 100vh;
  position: relative; z-index: 1;
}

.page-content {
  max-width: 1040px;
  margin: 0 auto;
  padding: 4rem 3rem 6rem;
}

/* ── PAGE HEADER ── */
.page-header {
  display: flex; align-items: flex-end; justify-content: space-between;
  margin-bottom: 3rem; flex-wrap: wrap; gap: 1.5rem;
  animation: fadeUp 0.55s ease both;
}
.page-header-left {}
.page-header-eyebrow {
  font-size: 10px; letter-spacing: 0.4em; text-transform: uppercase;
  color: var(--gold-dim); margin-bottom: 10px;
  display: flex; align-items: center; gap: 12px;
}
.page-header-eyebrow::after {
  content: ''; flex: 1; max-width: 50px; height: 1px;
  background: linear-gradient(90deg, var(--gold-dim), transparent);
}
.page-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 56px; font-weight: 300; line-height: 1.05;
  color: var(--parchment);
}
.page-title em { font-style: italic; color: var(--gold); }
.page-meta {
  margin-top: 8px; font-size: 13px; color: rgba(245,240,232,0.35);
  font-weight: 300;
}
.page-meta span { color: var(--gold-dim); font-variant-numeric: tabular-nums; }

.btn-add-book {
  display: flex; align-items: center; gap: 9px;
  background: var(--gold); color: var(--ink);
  border: none; border-radius: 1px;
  padding: 0.75rem 1.6rem;
  font-family: 'DM Sans', sans-serif;
  font-size: 12px; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase;
  cursor: pointer; text-decoration: none;
  transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
  position: relative; white-space: nowrap;
  flex-shrink: 0; align-self: flex-end;
}
.btn-add-book:hover {
  background: var(--gold-light);
  box-shadow: 0 8px 30px rgba(201,168,76,0.22);
  transform: translateY(-1px);
}
.btn-add-book:active { transform: translateY(0); }

/* ── FILTER BAR ── */
.filter-bar {
  display: flex; align-items: center; gap: 1rem;
  margin-bottom: 1.75rem; flex-wrap: wrap;
  animation: fadeUp 0.55s 0.08s ease both;
}
.search-wrap {
  position: relative; flex: 1; min-width: 200px; max-width: 340px;
}
.search-wrap svg {
  position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
  color: rgba(201,168,76,0.4); pointer-events: none;
}
.search-input {
  width: 100%; background: rgba(10,9,4,0.7);
  border: 1px solid rgba(201,168,76,0.15);
  border-radius: 1px; padding: 0.6rem 0.9rem 0.6rem 2.4rem;
  font-family: 'DM Sans', sans-serif; font-size: 13px;
  color: var(--parchment); outline: none;
  transition: border-color 0.25s, box-shadow 0.25s;
}
.search-input::placeholder { color: rgba(245,240,232,0.2); }
.search-input:focus {
  border-color: rgba(201,168,76,0.45);
  box-shadow: 0 0 0 3px rgba(201,168,76,0.06);
}

.filter-chips { display: flex; gap: 6px; flex-wrap: wrap; }
.chip {
  padding: 5px 14px; border-radius: 100px;
  font-size: 11px; letter-spacing: 0.05em;
  border: 1px solid rgba(201,168,76,0.18);
  color: rgba(245,240,232,0.45); background: transparent;
  cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
}
.chip:hover { border-color: rgba(201,168,76,0.4); color: var(--gold-light); }
.chip.active {
  background: rgba(201,168,76,0.12); border-color: rgba(201,168,76,0.5);
  color: var(--gold);
}

.filter-bar-right { margin-left: auto; display: flex; gap: 8px; }
.view-btn {
  width: 32px; height: 32px; border-radius: 1px;
  border: 1px solid rgba(201,168,76,0.15);
  background: transparent; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  color: rgba(245,240,232,0.35); transition: all 0.2s;
}
.view-btn:hover, .view-btn.active {
  border-color: rgba(201,168,76,0.4); color: var(--gold);
  background: rgba(201,168,76,0.06);
}

/* ── STATS ROW ── */
.stats-row {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 1px; margin-bottom: 2rem;
  border: 1px solid rgba(201,168,76,0.1);
  border-radius: 2px; overflow: hidden;
  animation: fadeUp 0.55s 0.12s ease both;
}
.stat-cell {
  background: rgba(201,168,76,0.03);
  padding: 1.1rem 1.4rem;
  transition: background 0.2s;
}
.stat-cell:hover { background: rgba(201,168,76,0.06); }
.stat-cell + .stat-cell { border-left: 1px solid rgba(201,168,76,0.08); }
.stat-label {
  font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
  color: rgba(201,168,76,0.4); margin-bottom: 6px;
}
.stat-value {
  font-family: 'Cormorant Garamond', serif;
  font-size: 28px; font-weight: 300; color: var(--parchment);
}
.stat-value.gold { color: var(--gold); }

/* ── TABLE WRAPPER ── */
.table-wrap {
  border: 1px solid rgba(201,168,76,0.1);
  border-radius: 2px; overflow: hidden;
  animation: fadeUp 0.55s 0.18s ease both;
  position: relative;
}
.table-wrap::before {
  content: ''; position: absolute;
  top: 0; left: 15%; right: 15%; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(201,168,76,0.3), transparent);
  z-index: 2;
}

table {
  width: 100%; border-collapse: collapse; table-layout: fixed;
}

thead tr {
  background: rgba(201,168,76,0.04);
  border-bottom: 1px solid rgba(201,168,76,0.12);
}
th {
  padding: 0.85rem 1.3rem;
  font-size: 9px; letter-spacing: 0.32em; text-transform: uppercase;
  color: rgba(201,168,76,0.45); font-weight: 500; text-align: left;
  user-select: none; cursor: pointer; white-space: nowrap;
}
th:hover { color: var(--gold); }
th svg { display: inline; vertical-align: middle; margin-left: 4px; opacity: 0.4; }

/* column widths */
th:nth-child(1), td:nth-child(1) { width: 26%; }
th:nth-child(2), td:nth-child(2) { width: 18%; }
th:nth-child(3), td:nth-child(3) { width: 17%; }
th:nth-child(4), td:nth-child(4) { width: 13%; }
th:nth-child(5), td:nth-child(5) { width: 13%; }
th:nth-child(6), td:nth-child(6) { width: 13%; text-align: right; }

tbody tr {
  border-bottom: 1px solid rgba(201,168,76,0.06);
  transition: background 0.18s;
  cursor: default;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(201,168,76,0.045); }
tbody tr:hover .row-num { color: var(--gold-dim); }

td {
  padding: 1.05rem 1.3rem;
  font-size: 13.5px; color: rgba(245,240,232,0.65);
  vertical-align: middle; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}

/* row number */
.row-num {
  font-size: 11px; color: rgba(245,240,232,0.18);
  font-variant-numeric: tabular-nums;
  transition: color 0.2s;
  margin-right: 6px;
}

.cell-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 17px; font-weight: 400;
  color: var(--parchment) !important;
  letter-spacing: 0.01em;
}
.cell-author { color: rgba(245,240,232,0.42) !important; font-size: 13px !important; }
.cell-isbn {
  font-size: 11.5px !important; color: rgba(245,240,232,0.28) !important;
  font-family: 'DM Sans', monospace; letter-spacing: 0.04em;
}

/* GENRE BADGE */
.genre-badge {
  display: inline-block;
  padding: 3px 10px; border-radius: 100px;
  font-size: 10px; letter-spacing: 0.08em; text-transform: uppercase;
  white-space: nowrap;
}
.genre-fiction    { background: rgba(201,168,76,0.08); color: #A88030; border: 1px solid rgba(201,168,76,0.2); }
.genre-dystopian  { background: rgba(180,90,40,0.1);  color: #B46030; border: 1px solid rgba(180,90,40,0.25); }
.genre-mystery    { background: rgba(100,80,160,0.1); color: #8878C0; border: 1px solid rgba(100,80,160,0.2); }
.genre-romance    { background: rgba(180,80,100,0.1); color: #C06878; border: 1px solid rgba(180,80,100,0.2); }
.genre-scifi      { background: rgba(60,140,180,0.1); color: #4898C0; border: 1px solid rgba(60,140,180,0.2); }
.genre-default    { background: rgba(245,240,232,0.05); color: rgba(245,240,232,0.4); border: 1px solid rgba(245,240,232,0.1); }

/* STATUS */
.status-pill {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 11px; letter-spacing: 0.04em; white-space: nowrap;
}
.status-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.status-available { color: rgba(110,185,120,0.85); }
.status-available .status-dot { background: rgba(110,185,120,0.85); }
.status-borrowed { color: rgba(201,168,76,0.8); }
.status-borrowed .status-dot { background: var(--gold); animation: pulse 2.5s ease-in-out infinite; }
.status-reserved { color: rgba(150,120,200,0.8); }
.status-reserved .status-dot { background: rgba(150,120,200,0.8); }

/* ACTION CELL */
td:last-child { text-align: right; }
.action-group { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }

.btn-action {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 5px 12px; border-radius: 1px;
  font-size: 10.5px; letter-spacing: 0.07em; text-transform: uppercase;
  text-decoration: none; font-family: 'DM Sans', sans-serif;
  transition: all 0.18s; cursor: pointer; border: 1px solid transparent;
  background: transparent; white-space: nowrap;
}
.btn-view {
  color: rgba(245,240,232,0.35); border-color: rgba(245,240,232,0.1);
}
.btn-view:hover {
  color: var(--parchment); border-color: rgba(245,240,232,0.25);
  background: rgba(245,240,232,0.05);
}
.btn-delete {
  color: rgba(180,60,60,0.5); border-color: rgba(180,60,60,0.15);
}
.btn-delete:hover {
  color: rgba(220,80,80,0.9); border-color: rgba(220,80,80,0.35);
  background: rgba(220,60,60,0.07);
}

/* ── EMPTY STATE ── */
.empty-state {
  padding: 5rem 2rem; text-align: center; display: none;
}
.empty-state-icon {
  width: 56px; height: 56px; margin: 0 auto 1.5rem;
  border: 1px solid rgba(201,168,76,0.2); border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: rgba(201,168,76,0.4);
}
.empty-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px; font-weight: 300; color: rgba(245,240,232,0.5);
  margin-bottom: 8px;
}
.empty-sub { font-size: 13px; color: rgba(245,240,232,0.25); }

/* ── FOOTER ROW ── */
.table-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1rem 1.3rem;
  border-top: 1px solid rgba(201,168,76,0.08);
  background: rgba(201,168,76,0.02);
  animation: fadeUp 0.55s 0.24s ease both;
}
.table-footer-info {
  font-size: 12px; color: rgba(245,240,232,0.25);
}
.table-footer-info span { color: rgba(245,240,232,0.45); }

/* ── DELETE CONFIRM OVERLAY ── */
.overlay {
  position: fixed; inset: 0;
  background: rgba(5,4,2,0.88);
  z-index: 200; display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none; transition: opacity 0.25s;
  backdrop-filter: blur(6px);
}
.overlay.show { opacity: 1; pointer-events: all; }
.confirm-card {
  background: #0E0D08;
  border: 1px solid rgba(201,168,76,0.18);
  border-radius: 2px; padding: 2.5rem 2rem 2rem;
  width: 380px; max-width: 90vw;
  position: relative;
  transform: translateY(12px); transition: transform 0.25s;
}
.overlay.show .confirm-card { transform: translateY(0); }
.confirm-card::before {
  content: ''; position: absolute; top: 0; left: 20%; right: 20%; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(201,168,76,0.35), transparent);
}
.confirm-eyebrow {
  font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
  color: rgba(220,80,80,0.6); margin-bottom: 10px;
}
.confirm-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 26px; font-weight: 300; color: var(--parchment); margin-bottom: 8px;
}
.confirm-book-name {
  font-style: italic; color: var(--gold);
}
.confirm-sub {
  font-size: 13px; color: rgba(245,240,232,0.3); margin-bottom: 2rem; line-height: 1.6;
}
.confirm-actions { display: flex; gap: 10px; }
.btn-cancel {
  flex: 1; padding: 0.7rem; border-radius: 1px;
  border: 1px solid rgba(245,240,232,0.12);
  background: transparent; color: rgba(245,240,232,0.5);
  font-family: 'DM Sans', sans-serif; font-size: 12px; letter-spacing: 0.08em;
  text-transform: uppercase; cursor: pointer; transition: all 0.18s;
}
.btn-cancel:hover { border-color: rgba(245,240,232,0.3); color: var(--parchment); }
.btn-confirm-delete {
  flex: 1; padding: 0.7rem; border-radius: 1px;
  border: 1px solid rgba(200,60,60,0.3);
  background: rgba(200,60,60,0.1); color: rgba(220,100,100,0.9);
  font-family: 'DM Sans', sans-serif; font-size: 12px; letter-spacing: 0.08em;
  text-transform: uppercase; cursor: pointer; transition: all 0.18s;
}
.btn-confirm-delete:hover {
  background: rgba(200,60,60,0.2); border-color: rgba(220,80,80,0.5);
  color: #E07070;
}

/* ── SCROLLBAR ── */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(201,168,76,0.2); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: rgba(201,168,76,0.4); }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(14px); }
  to   { opacity: 1; transform: translateY(0); }
}

tbody tr {
  animation: rowIn 0.4s ease both;
}
tbody tr:nth-child(1)  { animation-delay: 0.22s; }
tbody tr:nth-child(2)  { animation-delay: 0.27s; }
tbody tr:nth-child(3)  { animation-delay: 0.32s; }
tbody tr:nth-child(4)  { animation-delay: 0.37s; }
tbody tr:nth-child(5)  { animation-delay: 0.42s; }
tbody tr:nth-child(6)  { animation-delay: 0.47s; }
tbody tr:nth-child(7)  { animation-delay: 0.50s; }
tbody tr:nth-child(8)  { animation-delay: 0.53s; }

@keyframes rowIn {
  from { opacity: 0; transform: translateX(-6px); }
  to   { opacity: 1; transform: translateX(0); }
}
</style>
</head>
<body>

<!-- DELETE CONFIRM OVERLAY -->
<div class="overlay" id="overlay">
  <div class="confirm-card">
    <div class="confirm-eyebrow">Irreversible Action</div>
    <div class="confirm-title">Remove <span class="confirm-book-name" id="confirmBookName">this book</span>?</div>
    <p class="confirm-sub">This will permanently remove the volume from the collection. Any active loans will be affected.</p>
    <div class="confirm-actions">
      <button class="btn-cancel" onclick="closeOverlay()">Cancel</button>
      <a class="btn-confirm-delete" id="confirmDeleteLink" href="#">Remove Volume</a>
    </div>
  </div>
</div>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-label">Library Management</div>
    <div class="sidebar-brand-name">Library<span>MS</span></div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a class="nav-item" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="8" width="4" height="6" rx="0.5"/><rect x="6" y="5" width="4" height="9" rx="0.5"/><rect x="11" y="2" width="4" height="12" rx="0.5"/></svg></span>
      Dashboard
    </a>
    <div class="nav-section-label">Collection</div>
    <a class="nav-item active" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h3v10H2zM6 3h3v10H6zM10 3l3 1v8l-3-1z"/></svg></span>
      All Books
    </a>
    <a class="nav-item" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2h7l3 3v9a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/><path d="M10 2v4h4"/></svg></span>
      Add Book
    </a>
    <div class="nav-section-label">Members</div>
    <a class="nav-item" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6" cy="5" r="3"/><path d="M1 14c0-3 2-5 5-5s5 2 5 5"/><circle cx="12" cy="5" r="2"/><path d="M15 14c0-2-1.5-3.5-3-4"/></svg></span>
      All Members
    </a>
    <a class="nav-item" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="6" r="3"/><path d="M2 14c0-3 2-5 5-5s5 2 5 5"/><path d="M13 5v4m-2-2h4"/></svg></span>
      Add Member
    </a>
    <div class="nav-section-label">Circulation</div>
    <a class="nav-item" href="#">
      <span class="nav-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4h10M3 8h7M3 12h4"/><path d="M14 10l-3 3-1.5-1.5"/></svg></span>
      Manage Loans
    </a>
  </nav>
  <div class="sidebar-footer">
    <a class="sign-out-btn" href="#">
      <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 2H3a1 1 0 00-1 1v9a1 1 0 001 1h6M6 7.5h8m0 0l-2-2m2 2l-2 2"/></svg>
      Sign Out
    </a>
  </div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
  <span class="topbar-title">LibraryMS</span>
  <div class="topbar-right">
    <div class="topbar-badge">
      <div class="topbar-dot"></div>
      Curator
    </div>
  </div>
</header>

<!-- MAIN -->
<main class="main">
  <div class="page-content">

    <!-- HEADER -->
    <div class="page-header">
      <div class="page-header-left">
        <div class="page-header-eyebrow">Collection · Catalogue</div>
        <h1 class="page-title">The <em>Books</em></h1>
        <p class="page-meta">Showing <span id="visibleCount">8</span> of <span id="totalCount">8</span> volumes</p>
      </div>
      <a class="btn-add-book" href="#">
        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2"><path d="M6.5 1v11M1 6.5h11"/></svg>
        Add Volume
      </a>
    </div>

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-cell">
        <div class="stat-label">Total Volumes</div>
        <div class="stat-value gold" id="statTotal">8</div>
      </div>
      <div class="stat-cell">
        <div class="stat-label">Available</div>
        <div class="stat-value" id="statAvail">6</div>
      </div>
      <div class="stat-cell">
        <div class="stat-label">On Loan</div>
        <div class="stat-value" id="statLoaned">2</div>
      </div>
      <div class="stat-cell">
        <div class="stat-label">Genres</div>
        <div class="stat-value" id="statGenres">4</div>
      </div>
    </div>

    <!-- FILTER BAR -->
    <div class="filter-bar">
      <div class="search-wrap">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6" cy="6" r="4"/><path d="M10 10l3 3"/></svg>
        <input class="search-input" type="text" id="searchInput" placeholder="Search title, author, ISBN…">
      </div>
      <div class="filter-chips">
        <button class="chip active" data-filter="all">All</button>
        <button class="chip" data-filter="Fiction">Fiction</button>
        <button class="chip" data-filter="Dystopian">Dystopian</button>
        <button class="chip" data-filter="Mystery">Mystery</button>
        <button class="chip" data-filter="Sci-Fi">Sci-Fi</button>
      </div>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
      <table id="booksTable">
        <thead>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Genre</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="booksBody">
          <!-- rows injected by JS -->
        </tbody>
      </table>
      <div class="empty-state" id="emptyState">
        <div class="empty-state-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h6v16H4zM10 4h6v16h-6zM16 4l4 1.5v13L16 20z"/></svg>
        </div>
        <div class="empty-title">No volumes found</div>
        <p class="empty-sub">Try adjusting your search or filter</p>
      </div>
    </div>

    <div class="table-footer">
      <div class="table-footer-info">
        Showing <span id="footerCount">8</span> volumes &nbsp;·&nbsp; LibraryMS Catalogue
      </div>
    </div>

  </div>
</main>

<script>
const BOOKS = [
  { id:1, title:'The Great Gatsby',          author:'F. Scott Fitzgerald', isbn:'9780743273565', genre:'Fiction',   status:'Available' },
  { id:2, title:'To Kill a Mockingbird',     author:'Harper Lee',          isbn:'9780061935466', genre:'Fiction',   status:'Available' },
  { id:3, title:'1984',                      author:'George Orwell',       isbn:'9780451524935', genre:'Dystopian', status:'Available' },
  { id:4, title:'Brave New World',           author:'Aldous Huxley',       isbn:'9780060850524', genre:'Dystopian', status:'Borrowed'  },
  { id:5, title:'The Hitchhiker\'s Guide',   author:'Douglas Adams',       isbn:'9780345391803', genre:'Sci-Fi',    status:'Available' },
  { id:6, title:'Dune',                      author:'Frank Herbert',       isbn:'9780441013593', genre:'Sci-Fi',    status:'Available' },
  { id:7, title:'And Then There Were None',  author:'Agatha Christie',     isbn:'9780062073488', genre:'Mystery',   status:'Borrowed'  },
  { id:8, title:'The Name of the Rose',      author:'Umberto Eco',         isbn:'9780156001311', genre:'Mystery',   status:'Available' },
];

let currentFilter = 'all';
let currentSearch = '';

function genreClass(g) {
  const m = { Fiction:'genre-fiction', Dystopian:'genre-dystopian', Mystery:'genre-mystery', Romance:'genre-romance', 'Sci-Fi':'genre-scifi' };
  return m[g] || 'genre-default';
}
function statusHTML(s) {
  const cls = s === 'Available' ? 'status-available' : s === 'Borrowed' ? 'status-borrowed' : 'status-reserved';
  return `<span class="status-pill ${cls}"><span class="status-dot"></span>${s}</span>`;
}

function renderTable() {
  const q = currentSearch.toLowerCase();
  const rows = BOOKS.filter(b => {
    const matchFilter = currentFilter === 'all' || b.genre === currentFilter;
    const matchSearch = !q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q) || b.isbn.includes(q);
    return matchFilter && matchSearch;
  });

  const tbody = document.getElementById('booksBody');
  const empty = document.getElementById('emptyState');

  if (!rows.length) {
    tbody.innerHTML = '';
    empty.style.display = 'block';
    document.getElementById('visibleCount').textContent = 0;
    document.getElementById('footerCount').textContent = 0;
    return;
  }
  empty.style.display = 'none';

  tbody.innerHTML = rows.map((b, i) => `
    <tr>
      <td><span class="row-num">${String(i+1).padStart(2,'0')}</span><span class="cell-title">${b.title}</span></td>
      <td class="cell-author">${b.author}</td>
      <td class="cell-isbn">${b.isbn}</td>
      <td><span class="genre-badge ${genreClass(b.genre)}">${b.genre}</span></td>
      <td>${statusHTML(b.status)}</td>
      <td>
        <div class="action-group">
          <a class="btn-action btn-view" href="#">
            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="5.5" cy="5.5" r="2"/><path d="M1 5.5C2 3 3.5 1.5 5.5 1.5S9 3 10 5.5C9 8 7.5 9.5 5.5 9.5S2 8 1 5.5z"/></svg>
            View
          </a>
          <button class="btn-action btn-delete" onclick="askDelete(${b.id}, '${b.title.replace(/'/g,"\\'")}')">
            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1.5 3h8m-6 0V2h4v1M4.5 5v4m2-4v4M2.5 3l.5 6h5l.5-6"/></svg>
            Delete
          </button>
        </div>
      </td>
    </tr>
  `).join('');

  document.getElementById('visibleCount').textContent = rows.length;
  document.getElementById('footerCount').textContent = rows.length;

  // reanimate rows
  tbody.querySelectorAll('tr').forEach((tr, i) => {
    tr.style.animation = 'none';
    tr.style.opacity = '0';
    requestAnimationFrame(() => {
      tr.style.animation = `rowIn 0.35s ${0.03 * i}s ease both`;
    });
  });
}

function updateStats() {
  const avail  = BOOKS.filter(b => b.status === 'Available').length;
  const loaned = BOOKS.filter(b => b.status === 'Borrowed').length;
  const genres  = new Set(BOOKS.map(b => b.genre)).size;
  document.getElementById('statTotal').textContent  = BOOKS.length;
  document.getElementById('statAvail').textContent  = avail;
  document.getElementById('statLoaned').textContent = loaned;
  document.getElementById('statGenres').textContent = genres;
  document.getElementById('totalCount').textContent = BOOKS.length;
}

// FILTER CHIPS
document.querySelectorAll('.chip').forEach(chip => {
  chip.addEventListener('click', () => {
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    currentFilter = chip.dataset.filter;
    renderTable();
  });
});

// SEARCH
document.getElementById('searchInput').addEventListener('input', e => {
  currentSearch = e.target.value;
  renderTable();
});

// DELETE CONFIRM
let pendingDeleteId = null;
function askDelete(id, title) {
  pendingDeleteId = id;
  document.getElementById('confirmBookName').textContent = title;
  document.getElementById('confirmDeleteLink').href = `/books/delete/${id}`;
  document.getElementById('overlay').classList.add('show');
}
function closeOverlay() {
  document.getElementById('overlay').classList.remove('show');
  pendingDeleteId = null;
}
document.getElementById('overlay').addEventListener('click', e => {
  if (e.target === document.getElementById('overlay')) closeOverlay();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeOverlay(); });

updateStats();
renderTable();
</script>
</body>
</html>