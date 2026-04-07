<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? htmlspecialchars((string)($page_title ?? '')) . ' — KOTAXI' : 'KOTAXI Delivery Service'; ?></title>
<style>
/* ── Reset & Base ─────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { font-size: 16px; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #f4f6fb;
    color: #1a1a2e;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
a { color: #e84545; text-decoration: none; }
a:hover { text-decoration: underline; }
img { max-width: 100%; }

/* ── Layout ──────────────────────────────────────────────── */
.wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; width: 100%; }
.main-content { flex: 1; padding: 24px 0; }

/* ── Topbar ──────────────────────────────────────────────── */
.topbar {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #fff;
    padding: 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,.3);
}
.topbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
}
.topbar-logo {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 8px;
}
.topbar-logo span { color: #e84545; }
.topbar-nav { display: flex; align-items: center; gap: 4px; }
.topbar-nav a {
    color: #ccc;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: .875rem;
    font-weight: 500;
    transition: background .15s, color .15s;
    white-space: nowrap;
}
.topbar-nav a:hover, .topbar-nav a.active { background: rgba(232,69,69,.15); color: #e84545; text-decoration: none; }
.topbar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .85rem;
    color: #aaa;
}
.topbar-user strong { color: #fff; }
.btn-logout {
    background: #e84545;
    color: #fff !important;
    padding: 6px 14px !important;
    border-radius: 6px !important;
}
.btn-logout:hover { background: #c73333; }

/* Mobile menu toggle */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    color: #fff;
    font-size: 1.5rem;
    line-height: 1;
}
.topbar-mobile-nav {
    display: none;
    background: #16213e;
    border-top: 1px solid #0f3460;
    padding: 8px 16px 12px;
    flex-direction: column;
    gap: 4px;
}
.topbar-mobile-nav a {
    display: block;
    color: #ccc;
    padding: 10px 12px;
    border-radius: 6px;
    font-size: .9rem;
    font-weight: 500;
}
.topbar-mobile-nav a:hover { background: rgba(232,69,69,.15); color: #e84545; text-decoration: none; }
.topbar-mobile-nav.open { display: flex; }

/* ── Alerts / Flash ──────────────────────────────────────── */
.alert {
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: .9rem;
    border-left: 4px solid transparent;
}
.alert-success { background: #e8f8f0; border-color: #27ae60; color: #1e8449; }
.alert-error   { background: #fdecea; border-color: #e74c3c; color: #c0392b; }
.alert-info    { background: #eaf4fd; border-color: #2980b9; color: #1a5276; }
.alert-warning { background: #fef9e7; border-color: #f39c12; color: #9a7d0a; }

/* ── Cards ───────────────────────────────────────────────── */
.card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.06);
    overflow: hidden;
}
.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.card-header h2, .card-header h3 { font-size: 1.05rem; font-weight: 700; color: #1a1a2e; }
.card-body { padding: 20px; }

/* ── Stat cards ──────────────────────────────────────────── */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 14px;
    margin-bottom: 24px;
}
.stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 18px 16px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,.06);
    border-top: 3px solid #e84545;
}
.stat-card.blue  { border-color: #2980b9; }
.stat-card.green { border-color: #27ae60; }
.stat-card.orange{ border-color: #f39c12; }
.stat-card.purple{ border-color: #8e44ad; }
.stat-card .num  { font-size: 2rem; font-weight: 800; color: #1a1a2e; line-height: 1.1; }
.stat-card .lbl  { font-size: .78rem; color: #888; margin-top: 4px; text-transform: uppercase; letter-spacing: .5px; }

/* ── Tables ──────────────────────────────────────────────── */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: .875rem; }
th {
    background: #f8f9fc;
    padding: 10px 12px;
    text-align: left;
    font-size: .78rem;
    font-weight: 700;
    color: #888;
    text-transform: uppercase;
    letter-spacing: .4px;
    border-bottom: 2px solid #eee;
    white-space: nowrap;
}
td { padding: 12px; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #fafbff; }

/* ── Badges / Status ─────────────────────────────────────── */
.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 600;
    white-space: nowrap;
}
.badge-pending          { background: #fef3cd; color: #856404; }
.badge-assigned_to_driver{ background: #cce5ff; color: #004085; }
.badge-picked_up        { background: #d4edda; color: #155724; }
.badge-arrived_at_branch{ background: #d1ecf1; color: #0c5460; }
.badge-in_transit       { background: #e2d9f3; color: #432874; }
.badge-out_for_delivery { background: #fff3cd; color: #856404; }
.badge-delivered        { background: #d4edda; color: #155724; }
.badge-returned         { background: #f8d7da; color: #721c24; }
.badge-cancelled        { background: #e2e3e5; color: #383d41; }

/* ── Buttons ─────────────────────────────────────────────── */
.btn {
    display: inline-block;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: .875rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: opacity .15s, transform .1s;
    text-align: center;
    white-space: nowrap;
}
.btn:hover { opacity: .88; text-decoration: none; }
.btn:active { transform: scale(.97); }
.btn-primary  { background: #e84545; color: #fff; }
.btn-secondary{ background: #6c757d; color: #fff; }
.btn-success  { background: #27ae60; color: #fff; }
.btn-warning  { background: #f39c12; color: #fff; }
.btn-info     { background: #2980b9; color: #fff; }
.btn-dark     { background: #1a1a2e; color: #fff; }
.btn-sm { padding: 5px 12px; font-size: .8rem; }
.btn-block { display: block; width: 100%; }

/* ── Forms ───────────────────────────────────────────────── */
.form-group { margin-bottom: 16px; }
.form-group label { display: block; font-size: .875rem; font-weight: 600; margin-bottom: 6px; color: #444; }
.form-group label span.req { color: #e84545; }
.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #dde;
    border-radius: 8px;
    font-size: .9rem;
    color: #1a1a2e;
    background: #fff;
    outline: none;
    transition: border-color .15s;
}
.form-control:focus { border-color: #e84545; }
select.form-control { cursor: pointer; }
textarea.form-control { resize: vertical; min-height: 80px; }

/* ── Section heading ─────────────────────────────────────── */
.section-title {
    font-size: 1.3rem;
    font-weight: 800;
    color: #1a1a2e;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-title::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 22px;
    background: #e84545;
    border-radius: 3px;
}

/* ── Tracking timeline ───────────────────────────────────── */
.timeline { position: relative; padding: 0; list-style: none; }
.timeline-item {
    position: relative;
    padding: 0 0 20px 36px;
}
.timeline-item:last-child { padding-bottom: 0; }
.timeline-item::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 22px;
    bottom: 0;
    width: 2px;
    background: #eee;
}
.timeline-item:last-child::before { display: none; }
.timeline-dot {
    position: absolute;
    left: 0;
    top: 4px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #e84545;
    border: 3px solid #fff;
    box-shadow: 0 0 0 2px #e84545;
}
.timeline-dot.green  { background: #27ae60; box-shadow: 0 0 0 2px #27ae60; }
.timeline-dot.blue   { background: #2980b9; box-shadow: 0 0 0 2px #2980b9; }
.timeline-dot.grey   { background: #aaa;    box-shadow: 0 0 0 2px #aaa; }
.timeline-dot.orange { background: #f39c12; box-shadow: 0 0 0 2px #f39c12; }
.timeline-content { background: #f8f9fc; border-radius: 8px; padding: 10px 14px; }
.timeline-content .tl-status { font-weight: 700; font-size: .9rem; color: #1a1a2e; }
.timeline-content .tl-time   { font-size: .78rem; color: #888; margin-top: 2px; }
.timeline-content .tl-notes  { font-size: .85rem; color: #555; margin-top: 4px; }
.timeline-content .tl-by     { font-size: .78rem; color: #aaa; margin-top: 2px; }

/* ── Page header row ─────────────────────────────────────── */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 12px;
}
.page-header h1 { font-size: 1.4rem; font-weight: 800; color: #1a1a2e; }

/* ── Two-column grid ─────────────────────────────────────── */
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; }

/* ── Footer ──────────────────────────────────────────────── */
.footer {
    background: #1a1a2e;
    color: #666;
    text-align: center;
    padding: 14px;
    font-size: .8rem;
    margin-top: auto;
}
.footer span { color: #e84545; }

/* ── Responsive ──────────────────────────────────────────── */
@media (max-width: 768px) {
    .topbar-nav, .topbar-user { display: none; }
    .menu-toggle { display: block; }
    .grid-2, .grid-3 { grid-template-columns: 1fr; }
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
    .section-title { font-size: 1.1rem; }
    .page-header h1 { font-size: 1.2rem; }
    th, td { padding: 8px 10px; }
}
@media (max-width: 480px) {
    .stat-grid { grid-template-columns: 1fr 1fr; }
    .btn { padding: 8px 14px; font-size: .82rem; }
}
</style>
</head>
<body>

<nav class="topbar">
  <div class="wrap topbar-inner">
    <a href="<?php echo base_url(); ?>" class="topbar-logo">🚚 KOTAXI <span>DELIVERY</span></a>

    <?php if (isset($current_user) && $current_user): ?>
    <div class="topbar-nav">
      <?php if (in_array($current_user['role'], array('admin','branch_staff'))): ?>
        <a href="<?php echo site_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?php echo site_url('admin/packages'); ?>">Packages</a>
        <a href="<?php echo site_url('admin/packages/add'); ?>">Add Package</a>
        <?php if ($current_user['role'] === 'admin'): ?>
        <a href="<?php echo site_url('admin/branches'); ?>">Branches</a>
        <a href="<?php echo site_url('admin/users'); ?>">Users</a>
        <?php endif; ?>
        <a href="<?php echo site_url('admin/reports'); ?>">Reports</a>
      <?php elseif ($current_user['role'] === 'driver'): ?>
        <a href="<?php echo site_url('driver/dashboard'); ?>">Dashboard</a>
      <?php endif; ?>
      <a href="<?php echo site_url('track'); ?>">Track</a>
    </div>
    <div class="topbar-user">
      <strong><?php echo htmlspecialchars((string)($current_user['full_name'] ?? '')); ?></strong>
      <span>(<?php echo ucfirst($current_user['role']); ?>)</span>
      <a href="<?php echo site_url('logout'); ?>" class="btn-logout topbar-nav a">Logout</a>
    </div>

    <button class="menu-toggle" onclick="document.getElementById('mobileNav').classList.toggle('open')">☰</button>
    <?php endif; ?>
  </div>

  <?php if (isset($current_user) && $current_user): ?>
  <div class="topbar-mobile-nav" id="mobileNav">
    <?php if (in_array($current_user['role'], array('admin','branch_staff'))): ?>
      <a href="<?php echo site_url('admin/dashboard'); ?>">📊 Dashboard</a>
      <a href="<?php echo site_url('admin/packages'); ?>">📦 Packages</a>
      <a href="<?php echo site_url('admin/packages/add'); ?>">➕ Add Package</a>
      <?php if ($current_user['role'] === 'admin'): ?>
      <a href="<?php echo site_url('admin/branches'); ?>">🏢 Branches</a>
      <a href="<?php echo site_url('admin/users'); ?>">👥 Users</a>
      <?php endif; ?>
      <a href="<?php echo site_url('admin/reports'); ?>">📈 Reports</a>
    <?php elseif ($current_user['role'] === 'driver'): ?>
      <a href="<?php echo site_url('driver/dashboard'); ?>">🏠 Dashboard</a>
    <?php endif; ?>
    <a href="<?php echo site_url('track'); ?>">🔍 Track Package</a>
    <a href="<?php echo site_url('logout'); ?>">🚪 Logout</a>
  </div>
  <?php endif; ?>
</nav>

<div class="main-content">
<div class="wrap">

<?php
$flash_success = $this->session->flashdata('success');
$flash_error   = $this->session->flashdata('error');
if ($flash_success): ?>
<div class="alert alert-success"><?php echo $flash_success; ?></div>
<?php endif;
if ($flash_error): ?>
<div class="alert alert-error"><?php echo $flash_error; ?></div>
<?php endif; ?>
