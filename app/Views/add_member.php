<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
/* ── PAGE TOKENS ── */
:root {
    --gold: #C9A84C;
    --gold-light: #E8D5A3;
    --gold-dim: #7A6030;
    --parchment: #F5F0E8;
    --ink: #0A0904;
}

/* ── PAGE HEADER ── */
.page-header { margin-bottom: 3rem; animation: fadeUp 0.55s ease both; }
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
.page-subtitle { margin-top: 8px; font-size: 13px; color: rgba(245,240,232,0.35); font-weight: 300; }

/* ── FORM CARD ── */
.form-card {
    background: rgba(245,240,232,0.02);
    border: 1px solid rgba(201,168,76,0.12);
    border-radius: 2px;
    padding: 3rem 3rem 2.5rem;
    position: relative;
    max-width: 780px;
    animation: fadeUp 0.55s 0.08s ease both;
}
.form-card::before {
    content: ''; position: absolute;
    top: 0; left: 2rem; right: 2rem; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.4), transparent);
}
.form-card::after {
    content: ''; position: absolute;
    top: -1px; right: -1px; width: 40px; height: 40px;
    border-top: 1px solid rgba(201,168,76,0.4);
    border-right: 1px solid rgba(201,168,76,0.4);
}
.corner-bl {
    position: absolute; bottom: -1px; left: -1px;
    width: 40px; height: 40px;
    border-bottom: 1px solid rgba(201,168,76,0.25);
    border-left: 1px solid rgba(201,168,76,0.25);
    pointer-events: none;
}

/* ── FORM GRID ── */
.form-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1.5rem 2rem;
}
.field-full { grid-column: 1 / -1; }

.field { display: flex; flex-direction: column; gap: 8px; }

.field-label {
    font-size: 9.5px; letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--gold-dim); font-weight: 500;
}

.field-input {
    background: rgba(10,9,4,0.6);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 1px;
    padding: 0.75rem 1rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px; color: var(--parchment); font-weight: 300;
    outline: none; width: 100%;
    transition: border-color 0.3s, background 0.3s, box-shadow 0.3s;
    -webkit-appearance: none;
}
.field-input::placeholder { color: rgba(245,240,232,0.2); }
.field-input:hover  { border-color: rgba(201,168,76,0.3); }
.field-input:focus  {
    border-color: rgba(201,168,76,0.6);
    background: rgba(201,168,76,0.03);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.06);
}

select.field-input {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%237A6030' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 1rem center;
    padding-right: 2.5rem;
}
select.field-input option { background: #111209; color: var(--parchment); }

.field-hint { font-size: 11px; color: rgba(245,240,232,0.25); }

/* ── DIVIDER ── */
.form-divider {
    margin: 2rem 0; display: flex; align-items: center; gap: 1rem;
}
.form-divider::before, .form-divider::after {
    content: ''; flex: 1; height: 1px; background: rgba(201,168,76,0.1);
}
.form-divider-text {
    font-size: 9px; letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(201,168,76,0.3);
}

/* ── PREVIEW CARD ── */
.preview-panel {
    padding: 1.5rem;
    background: rgba(201,168,76,0.03);
    border: 1px solid rgba(201,168,76,0.08);
    border-radius: 1px;
}
.preview-label {
    font-size: 9px; letter-spacing: 0.35em; text-transform: uppercase;
    color: rgba(201,168,76,0.3); margin-bottom: 1rem;
}
.preview-member { display: flex; align-items: center; gap: 1rem; }
.preview-avatar {
    width: 48px; height: 48px; border-radius: 50%;
    background: rgba(201,168,76,0.12);
    border: 1px solid rgba(201,168,76,0.2);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: 18px; font-weight: 600; color: var(--gold);
    flex-shrink: 0; transition: all 0.3s;
}
.preview-info { min-width: 0; }
.preview-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px; font-weight: 400; color: var(--parchment);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-height: 1.4em;
}
.preview-email { font-size: 12px; color: rgba(245,240,232,0.35); }
.preview-meta { margin-left: auto; text-align: right; flex-shrink: 0; }
.preview-status {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; color: rgba(201,168,76,0.6); letter-spacing: 0.05em;
}
.preview-status-dot {
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--gold); opacity: 0.6;
}
.preview-id { font-size: 11px; color: rgba(245,240,232,0.2); margin-top: 4px; }

/* ── ACTIONS ── */
.form-actions {
    display: flex; align-items: center; justify-content: space-between;
    margin-top: 2.5rem; padding-top: 2rem;
    border-top: 1px solid rgba(201,168,76,0.08);
}
.btn-back {
    display: flex; align-items: center; gap: 8px;
    color: rgba(245,240,232,0.35); font-size: 13px;
    text-decoration: none; letter-spacing: 0.02em; transition: color 0.2s;
}
.btn-back:hover { color: rgba(245,240,232,0.7); }
.btn-back:hover svg { transform: translateX(-3px); }
.btn-back svg { transition: transform 0.2s; }

.btn-enroll {
    display: flex; align-items: center; gap: 10px;
    background: var(--gold); color: var(--ink);
    border: none; border-radius: 1px;
    padding: 0.8rem 2rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px; font-weight: 500;
    letter-spacing: 0.1em; text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
}
.btn-enroll:hover {
    background: var(--gold-light);
    box-shadow: 0 8px 30px rgba(201,168,76,0.25);
    transform: translateY(-1px);
}
.btn-enroll:active { transform: translateY(0); }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-eyebrow">Members · Enroll</div>
    <h1 class="page-title">Add <em>New</em><br>Member</h1>
    <p class="page-subtitle">Register a new patron to the library collection</p>
</div>

<!-- FORM CARD -->
<div class="form-card">
    <div class="corner-bl"></div>

    <form action="<?= base_url('members/save') ?>" method="POST" id="memberForm">

        <div class="form-grid">

            <div class="field">
                <label class="field-label" for="firstName">First Name</label>
                <input class="field-input" type="text" id="firstName" name="first_name"
                    placeholder="e.g. Eleanor" autocomplete="given-name" required>
            </div>

            <div class="field">
                <label class="field-label" for="lastName">Last Name</label>
                <input class="field-input" type="text" id="lastName" name="last_name"
                    placeholder="e.g. Vance" autocomplete="family-name" required>
            </div>

            <div class="field field-full">
                <label class="field-label" for="email">Email Address</label>
                <input class="field-input" type="email" id="email" name="email"
                    placeholder="e.g. eleanor@example.com" autocomplete="email" required>
                <span class="field-hint">Used for notifications and account recovery</span>
            </div>

            <div class="field">
                <label class="field-label" for="phone">Phone (optional)</label>
                <input class="field-input" type="tel" id="phone" name="phone"
                    placeholder="+1 (555) 000-0000" autocomplete="tel">
            </div>

            <div class="field">
                <label class="field-label" for="memberType">Membership Type</label>
                <select class="field-input" id="memberType" name="member_type">
                    <option value="standard">Standard</option>
                    <option value="student">Student</option>
                    <option value="senior">Senior</option>
                    <option value="premium">Premium</option>
                </select>
            </div>

        </div>

        <div class="form-divider">
            <span class="form-divider-text">Member Preview</span>
        </div>

        <div class="preview-panel">
            <div class="preview-label">Card Preview</div>
            <div class="preview-member">
                <div class="preview-avatar" id="previewInitials">—</div>
                <div class="preview-info">
                    <div class="preview-name"  id="previewName">New Member</div>
                    <div class="preview-email" id="previewEmail">email@example.com</div>
                </div>
                <div class="preview-meta">
                    <div class="preview-status">
                        <div class="preview-status-dot"></div>
                        Active
                    </div>
                    <div class="preview-id" id="previewId">MBR-####</div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn-back" href="<?= base_url('members') ?>">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M8 2L3 7l5 5"/>
                </svg>
                Back to Members
            </a>
            <button class="btn-enroll" type="submit">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="6" cy="5" r="3"/><path d="M1 13c0-3 2-5 5-5s5 2 5 5"/>
                    <path d="M10 3v4m-2-2h4"/>
                </svg>
                Enroll Member
            </button>
        </div>

    </form>
</div>

<script>
(function () {
    const firstName = document.getElementById('firstName');
    const lastName  = document.getElementById('lastName');
    const emailEl   = document.getElementById('email');

    const previewInitials = document.getElementById('previewInitials');
    const previewName     = document.getElementById('previewName');
    const previewEmail    = document.getElementById('previewEmail');
    const previewId       = document.getElementById('previewId');

    previewId.textContent = 'MBR-' + Math.floor(1000 + Math.random() * 9000);

    function update() {
        const fn = firstName.value.trim();
        const ln = lastName.value.trim();
        const em = emailEl.value.trim();
        previewInitials.textContent = (fn[0] || '') + (ln[0] || '') || '—';
        previewName.textContent     = [fn, ln].filter(Boolean).join(' ') || 'New Member';
        previewEmail.textContent    = em || 'email@example.com';
    }

    [firstName, lastName, emailEl].forEach(el => el.addEventListener('input', update));
})();
</script>

<?= $this->endSection() ?>