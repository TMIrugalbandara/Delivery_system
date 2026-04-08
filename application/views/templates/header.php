<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? htmlspecialchars((string)($page_title ?? '')) . ' — KOTAXI' : 'KOTAXI Delivery Service'; ?></title>
<style>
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
.wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; width: 100%; }
.main-content { flex: 1; padding: 24px 0; }

/* ── Topbar ──────────────────────────────────────────────── */
.topbar {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #fff;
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
    white-space: nowrap;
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
.topbar-nav a:hover { background: rgba(232,69,69,.15); color: #e84545; text-decoration: none; }
.topbar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .85rem;
    color: #aaa;
    white-space: nowrap;
}
.topbar-user strong { color: #fff; }

/* Role badge in topbar */
.role-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.role-super_admin { background: #e84545; color: #fff; }
.role-admin       { background: #2980b9; color: #fff; }
.role-agent       { background: #8e44ad; color: #fff; }
.role-driver      { background: #27ae60; color: #fff; }

.btn-logout {
    background: #e84545 !important;
    color: #fff !important;
    padding: 6px 14px !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: .82rem !important;
}
.btn-logout:hover { background: #c73333 !important; text-decoration: none; }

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
    padding: 8px 16px 14px;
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

/* ── Alerts ──────────────────────────────────────────────── */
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
.card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); overflow: hidden; }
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

/* ── Stat Grid ───────────────────────────────────────────── */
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
.stat-card.blue   { border-color: #2980b9; }
.stat-card.green  { border-color: #27ae60; }
.stat-card.orange { border-color: #f39c12; }
.stat-card.purple { border-color: #8e44ad; }
.stat-card .num { font-size: 2rem; font-weight: 800; color: #1a1a2e; line-height: 1.1; }
.stat-card .lbl { font-size: .78rem; color: #888; margin-top: 4px; text-transform: uppercase; letter-spacing: .5px; }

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

/* ── Status Badges ───────────────────────────────────────── */
.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 600;
    white-space: nowrap;
}
.badge-pending           { background: #fef3cd; color: #856404; }
.badge-assigned_to_driver{ background: #cce5ff; color: #004085; }
.badge-picked_up         { background: #d4edda; color: #155724; }
.badge-arrived_at_branch { background: #d1ecf1; color: #0c5460; }
.badge-in_transit        { background: #e2d9f3; color: #432874; }
.badge-out_for_delivery  { background: #fff3cd; color: #856404; }
.badge-delivered         { background: #d4edda; color: #155724; }
.badge-returned          { background: #f8d7da; color: #721c24; }
.badge-cancelled         { background: #e2e3e5; color: #383d41; }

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
.btn-primary   { background: #e84545; color: #fff; }
.btn-secondary { background: #6c757d; color: #fff; }
.btn-success   { background: #27ae60; color: #fff; }
.btn-warning   { background: #f39c12; color: #fff; }
.btn-info      { background: #2980b9; color: #fff; }
.btn-dark      { background: #1a1a2e; color: #fff; }
.btn-sm  { padding: 5px 12px; font-size: .8rem; }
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

/* ── Timeline ────────────────────────────────────────────── */
.timeline { position: relative; padding: 0; list-style: none; }
.timeline-item { position: relative; padding: 0 0 20px 36px; }
.timeline-item:last-child { padding-bottom: 0; }
.timeline-item::before {
    content: '';
    position: absolute;
    left: 11px; top: 22px; bottom: 0;
    width: 2px;
    background: #eee;
}
.timeline-item:last-child::before { display: none; }
.timeline-dot {
    position: absolute;
    left: 0; top: 4px;
    width: 24px; height: 24px;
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

/* ── Layout helpers ──────────────────────────────────────── */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 12px;
}
.page-header h1 { font-size: 1.4rem; font-weight: 800; color: #1a1a2e; }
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
    width: 4px; height: 22px;
    background: #e84545;
    border-radius: 3px;
}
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
    .page-header h1, .section-title { font-size: 1.1rem; }
    th, td { padding: 8px 10px; }
}
@media (max-width: 480px) {
    .stat-grid { grid-template-columns: 1fr 1fr; }
    .btn { padding: 8px 14px; font-size: .82rem; }
}
</style>
</head>
<body>

<?php
// Role helpers — injected by MY_Controller::render() into every view
// $_is_super_admin, $_is_admin, $_is_agent, $_is_driver, $_is_staff
// Fallback to false when header is loaded without render() (e.g. login page)
$_role        = isset($current_user['role']) ? (string)$current_user['role'] : '';
$_is_super_admin = isset($_is_super_admin) ? $_is_super_admin : ($_role === 'super_admin');
$_is_admin       = isset($_is_admin)       ? $_is_admin       : in_array($_role, array('super_admin','admin'));
$_is_agent       = isset($_is_agent)       ? $_is_agent       : ($_role === 'agent');
$_is_driver      = isset($_is_driver)      ? $_is_driver      : ($_role === 'driver');
$_is_staff       = isset($_is_staff)       ? $_is_staff       : in_array($_role, array('super_admin','admin','agent'));
?>

<nav class="topbar">
  <div class="wrap topbar-inner">
    <a href="<?php echo base_url(); ?>" class="topbar-logo">🚚 KOTAXI <span>DELIVERY</span></a>

    <?php if ($current_user): ?>
    <!-- Desktop nav -->
    <div class="topbar-nav">
      <?php if ($_is_staff): ?>
        <a href="<?php echo site_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?php echo site_url('admin/packages'); ?>">Packages</a>
        <a href="<?php echo site_url('admin/packages/add'); ?>">Add Package</a>
        <?php if ($_is_admin): /* super_admin + admin only */ ?>
          <a href="<?php echo site_url('admin/branches'); ?>">Branches</a>
        <?php endif; ?>
        <a href="<?php echo site_url('admin/users'); ?>"><?php echo $_is_agent ? 'My Drivers' : 'Users'; ?></a>
        <a href="<?php echo site_url('admin/reports'); ?>">Reports</a>
        <a href="<?php echo site_url('admin/sms-logs'); ?>">SMS Logs</a>
      <?php elseif ($_is_driver): ?>
        <a href="<?php echo site_url('driver/dashboard'); ?>">My Deliveries</a>
      <?php endif; ?>
      <a href="<?php echo site_url('track'); ?>">Track</a>
    </div>

    <div class="topbar-user">
      <strong><?php echo htmlspecialchars((string)($current_user['full_name'] ?? '')); ?></strong>
      <span class="role-badge role-<?php echo htmlspecialchars((string)($_role ?? '')); ?>">
        <?php echo ucfirst(str_replace('_', ' ', $_role)); ?>
      </span>
      <a href="<?php echo site_url('logout'); ?>" class="btn-logout">Logout</a>
    </div>

    <!-- Mobile toggle -->
    <button class="menu-toggle" onclick="document.getElementById('mobileNav').classList.toggle('open')">☰</button>
    <?php endif; ?>
  </div>

  <!-- Mobile nav -->
  <?php if ($current_user): ?>
  <div class="topbar-mobile-nav" id="mobileNav">
    <?php if ($_is_staff): ?>
      <a href="<?php echo site_url('admin/dashboard'); ?>">📊 Dashboard</a>
      <a href="<?php echo site_url('admin/packages'); ?>">📦 Packages</a>
      <a href="<?php echo site_url('admin/packages/add'); ?>">➕ Add Package</a>
      <?php if ($_is_admin): ?>
        <a href="<?php echo site_url('admin/branches'); ?>">🏢 Branches</a>
      <?php endif; ?>
      <a href="<?php echo site_url('admin/users'); ?>"><?php echo $_is_agent ? '🚗 My Drivers' : '👥 Users'; ?></a>
      <a href="<?php echo site_url('admin/reports'); ?>">📈 Reports</a>
      <a href="<?php echo site_url('admin/sms-logs'); ?>">📱 SMS Logs</a>
    <?php elseif ($_is_driver): ?>
      <a href="<?php echo site_url('driver/dashboard'); ?>">🏠 My Deliveries</a>
    <?php endif; ?>
    <a href="<?php echo site_url('track'); ?>">🔍 Track Package</a>
    <a href="<?php echo site_url('logout'); ?>">🚪 Logout (<?php echo htmlspecialchars((string)($current_user['full_name'] ?? '')); ?>)</a>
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
