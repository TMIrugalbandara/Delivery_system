<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Your Package — KOTAXI Delivery Service</title>
<style>
/* ═══════════════════════════════════════════════════
   KOTAXI Customer Tracking Page
   Pure HTML + Inner CSS — no external dependencies
   Mobile-first responsive design
   ═══════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --red:    #e84545;
    --dark:   #1a1a2e;
    --mid:    #16213e;
    --blue:   #2980b9;
    --green:  #27ae60;
    --orange: #f39c12;
    --grey:   #6c757d;
    --light:  #f4f6fb;
    --white:  #ffffff;
    --border: #e0e4ef;
    --text:   #333344;
    --muted:  #888899;
}

html { scroll-behavior: smooth; }

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background: var(--light);
    color: var(--text);
    min-height: 100vh;
    font-size: 16px;
    line-height: 1.5;
}

/* ── Header ─────────────────────────────────────── */
.header {
    background: linear-gradient(135deg, var(--dark) 0%, var(--mid) 60%, #0f3460 100%);
    color: var(--white);
    padding: 20px 16px 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    height: 28px;
    background: var(--light);
    border-radius: 30px 30px 0 0;
}
.header-logo {
    font-size: 1.6rem;
    font-weight: 900;
    letter-spacing: -0.5px;
    margin-bottom: 4px;
}
.header-logo span { color: var(--red); }
.header-tagline {
    font-size: .85rem;
    color: rgba(255,255,255,.6);
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ── Container ──────────────────────────────────── */
.container {
    max-width: 680px;
    margin: 0 auto;
    padding: 0 16px 40px;
}

/* ── Search Box ─────────────────────────────────── */
.search-card {
    background: var(--white);
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    margin-bottom: 24px;
    margin-top: -10px;
    position: relative;
    z-index: 1;
}
.search-card h2 {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 16px;
    text-align: center;
}
.search-form {
    display: flex;
    gap: 10px;
}
.search-input {
    flex: 1;
    padding: 12px 14px;
    border: 2px solid var(--border);
    border-radius: 10px;
    font-size: .95rem;
    color: var(--dark);
    outline: none;
    transition: border-color .2s;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.search-input:focus { border-color: var(--red); }
.search-input::placeholder { text-transform: none; letter-spacing: 0; color: #bbb; }
.search-btn {
    padding: 12px 20px;
    background: var(--red);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s, transform .1s;
    white-space: nowrap;
}
.search-btn:hover  { background: #c73333; }
.search-btn:active { transform: scale(.96); }

/* ── Alert ──────────────────────────────────────── */
.alert {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: .9rem;
    margin-bottom: 20px;
    border-left: 4px solid transparent;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
.alert-error   { background: #fdecea; border-color: #e74c3c; color: #c0392b; }
.alert-icon    { font-size: 1.1rem; flex-shrink: 0; }

/* ── Package Summary Card ───────────────────────── */
.pkg-card {
    background: var(--white);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    margin-bottom: 20px;
}
.pkg-card-top {
    background: linear-gradient(135deg, var(--dark), var(--mid));
    color: var(--white);
    padding: 20px;
}
.pkg-tracking {
    font-size: 1.1rem;
    font-weight: 900;
    letter-spacing: 1px;
    margin-bottom: 6px;
}
.pkg-status-badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: .8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.status-pending            { background: #fef3cd; color: #856404; }
.status-assigned_to_driver { background: #cce5ff; color: #004085; }
.status-picked_up          { background: #d4edda; color: #155724; }
.status-arrived_at_branch  { background: #d1ecf1; color: #0c5460; }
.status-in_transit         { background: #e2d9f3; color: #432874; }
.status-out_for_delivery   { background: #fff3cd; color: #856404; }
.status-delivered          { background: #d4edda; color: #155724; }
.status-returned           { background: #f8d7da; color: #721c24; }
.status-cancelled          { background: #e2e3e5; color: #383d41; }

.pkg-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    padding: 0;
}
.pkg-info-item {
    padding: 14px 16px;
    border-bottom: 1px solid var(--border);
    border-right: 1px solid var(--border);
}
.pkg-info-item:nth-child(2n) { border-right: none; }
.pkg-info-item:nth-last-child(-n+2) { border-bottom: none; }
.pkg-info-label {
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--muted);
    font-weight: 700;
    margin-bottom: 3px;
}
.pkg-info-value {
    font-size: .9rem;
    font-weight: 600;
    color: var(--dark);
}

/* ── Progress Bar ───────────────────────────────── */
.progress-card {
    background: var(--white);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    margin-bottom: 20px;
}
.progress-card h3 {
    font-size: .9rem;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.progress-steps {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    position: relative;
    margin-bottom: 8px;
}
.progress-steps::before {
    content: '';
    position: absolute;
    top: 16px;
    left: 16px;
    right: 16px;
    height: 3px;
    background: var(--border);
    z-index: 0;
}
.progress-fill {
    position: absolute;
    top: 16px;
    left: 16px;
    height: 3px;
    background: var(--green);
    z-index: 1;
    transition: width .5s ease;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1;
    position: relative;
    z-index: 2;
}
.step-dot {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--border);
    border: 3px solid var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .85rem;
    box-shadow: 0 0 0 2px var(--border);
    transition: all .3s;
}
.step.done .step-dot   { background: var(--green); box-shadow: 0 0 0 2px var(--green); }
.step.active .step-dot { background: var(--red);   box-shadow: 0 0 0 2px var(--red); animation: pulse 1.5s infinite; }
.step-label {
    font-size: .62rem;
    font-weight: 700;
    color: var(--muted);
    text-align: center;
    line-height: 1.2;
    max-width: 56px;
    text-transform: uppercase;
    letter-spacing: .2px;
}
.step.done .step-label, .step.active .step-label { color: var(--dark); }

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 2px var(--red); }
    50%       { box-shadow: 0 0 0 6px rgba(232,69,69,.2); }
}

/* ── Timeline ───────────────────────────────────── */
.timeline-card {
    background: var(--white);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    margin-bottom: 20px;
}
.timeline-card h3 {
    font-size: .9rem;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.tl-list { list-style: none; }
.tl-item {
    position: relative;
    padding: 0 0 22px 38px;
}
.tl-item:last-child { padding-bottom: 0; }
.tl-item::before {
    content: '';
    position: absolute;
    left: 12px; top: 26px;
    bottom: 0; width: 2px;
    background: var(--border);
}
.tl-item:last-child::before { display: none; }
.tl-dot {
    position: absolute;
    left: 0; top: 2px;
    width: 26px; height: 26px;
    border-radius: 50%;
    background: var(--red);
    border: 3px solid var(--white);
    box-shadow: 0 0 0 2px var(--red);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .7rem;
    color: var(--white);
}
.tl-dot.delivered { background: var(--green); box-shadow: 0 0 0 2px var(--green); }
.tl-dot.picked_up { background: var(--blue);  box-shadow: 0 0 0 2px var(--blue); }
.tl-dot.out_for_delivery { background: var(--orange); box-shadow: 0 0 0 2px var(--orange); }
.tl-dot.cancelled { background: var(--grey);  box-shadow: 0 0 0 2px var(--grey); }
.tl-dot.pending   { background: #aaa;         box-shadow: 0 0 0 2px #aaa; }
.tl-body { background: var(--light); border-radius: 10px; padding: 10px 14px; }
.tl-status-text { font-weight: 700; font-size: .9rem; color: var(--dark); }
.tl-time        { font-size: .75rem; color: var(--muted); margin-top: 2px; }
.tl-note        { font-size: .84rem; color: #555; margin-top: 5px; }
.tl-branch      { font-size: .75rem; color: var(--muted); margin-top: 3px; }

/* ── Delivered Banner ───────────────────────────── */
.delivered-banner {
    background: linear-gradient(135deg, var(--green), #1e8449);
    color: var(--white);
    border-radius: 16px;
    padding: 24px 20px;
    text-align: center;
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(39,174,96,.3);
}
.delivered-banner .icon { font-size: 3rem; margin-bottom: 10px; }
.delivered-banner h2 { font-size: 1.3rem; font-weight: 900; margin-bottom: 4px; }
.delivered-banner p  { font-size: .875rem; opacity: .85; }

/* ── Footer ─────────────────────────────────────── */
.footer {
    text-align: center;
    padding: 16px;
    font-size: .78rem;
    color: var(--muted);
    border-top: 1px solid var(--border);
    margin-top: 10px;
}
.footer span { color: var(--red); font-weight: 700; }

/* ── Responsive ─────────────────────────────────── */
@media (max-width: 520px) {
    .search-form { flex-direction: column; }
    .search-btn  { width: 100%; padding: 12px; }
    .pkg-info-grid { grid-template-columns: 1fr; }
    .pkg-info-item { border-right: none !important; }
    .pkg-info-item:last-child { border-bottom: none !important; }
    .step-label { font-size: .58rem; max-width: 44px; }
    .step-dot   { width: 26px; height: 26px; font-size: .7rem; }
    .header-logo { font-size: 1.35rem; }
}
@media (max-width: 380px) {
    .progress-steps { gap: 2px; }
    .step-label { display: none; }
}
</style>
</head>
<body>

<!-- Header -->
<header class="header">
  <div class="header-logo">🚚 KOTAXI <span>DELIVERY</span></div>
  <div class="header-tagline">Real-time Package Tracking</div>
</header>

<div class="container">

  <!-- Search Form -->
  <div class="search-card">
    <h2>🔍 Track Your Package</h2>
    <form method="get" action="<?php echo site_url('track'); ?>" class="search-form">
      <input type="text"
             name="t"
             id="tracking_input"
             class="search-input"
             placeholder="Enter tracking number e.g. KOTAXI-250615-4F3A"
             value="<?php echo htmlspecialchars((string)($tracking_number ?? '')); ?>"
             maxlength="30"
             autocomplete="off"
             spellcheck="false">
      <button type="submit" class="search-btn">Track →</button>
    </form>
  </div>

  <?php if ($error): ?>
  <div class="alert alert-error">
    <span class="alert-icon">⚠️</span>
    <div><?php echo htmlspecialchars((string)($error ?? '')); ?></div>
  </div>
  <?php endif; ?>

  <?php if ($package): ?>

  <?php if ($package['status'] === 'delivered'): ?>
  <!-- Delivered Banner -->
  <div class="delivered-banner">
    <div class="icon">🎉</div>
    <h2>Package Delivered!</h2>
    <p>Delivered on <?php echo !empty($package['delivered_at']) ? (!empty($package['delivered_at']) ? date('l, d F Y', strtotime($package['delivered_at'])) : '—') : 'N/A'; ?></p>
  </div>
  <?php endif; ?>

  <!-- Package Summary -->
  <?php
  // Null-safe helper — avoids "Passing null to htmlspecialchars" on PHP 8.1+
  function _hs($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
  ?>
  <div class="pkg-card">
    <div class="pkg-card-top">
      <div class="pkg-tracking"><?php echo _hs($package['tracking_number']); ?></div>
      <?php $status_label = ucwords(str_replace('_', ' ', (string)($package['status'] ?? ''))); ?>
      <span class="pkg-status-badge status-<?php echo _hs($package['status']); ?>"><?php echo $status_label; ?></span>
    </div>
    <div class="pkg-info-grid">
      <div class="pkg-info-item">
        <div class="pkg-info-label">Receiver</div>
        <div class="pkg-info-value"><?php echo _hs($package['receiver_name']); ?></div>
      </div>
      <div class="pkg-info-item">
        <div class="pkg-info-label">City</div>
        <div class="pkg-info-value"><?php echo _hs($package['receiver_city']); ?></div>
      </div>
      <div class="pkg-info-item">
        <div class="pkg-info-label">Package Type</div>
        <div class="pkg-info-value" style="text-transform:capitalize"><?php echo _hs($package['package_type']); ?></div>
      </div>
      <div class="pkg-info-item">
        <div class="pkg-info-label">Weight</div>
        <div class="pkg-info-value"><?php echo !empty($package['weight_kg']) ? _hs($package['weight_kg']).' kg' : '—'; ?></div>
      </div>
      <div class="pkg-info-item">
        <div class="pkg-info-label">Registered</div>
        <div class="pkg-info-value"><?php echo !empty($package['created_at']) ? (!empty($package['created_at']) ? date('d M Y', strtotime($package['created_at'])) : '—') : '—'; ?></div>
      </div>
      <div class="pkg-info-item">
        <div class="pkg-info-label">Payment</div>
        <div class="pkg-info-value" style="text-transform:uppercase"><?php echo _hs($package['payment_status']); ?></div>
      </div>
    </div>
  </div>

  <!-- Progress Steps -->
  <?php
  $steps = array(
      array('key' => array('pending'),                          'icon' => '📝', 'label' => 'Registered'),
      array('key' => array('assigned_to_driver','picked_up'),   'icon' => '🚗', 'label' => 'Picked Up'),
      array('key' => array('arrived_at_branch','in_transit'),   'icon' => '🏢', 'label' => 'In Transit'),
      array('key' => array('out_for_delivery'),                 'icon' => '🚚', 'label' => 'Out for Delivery'),
      array('key' => array('delivered'),                        'icon' => '✅', 'label' => 'Delivered'),
  );

  $order = array('pending'=>0,'assigned_to_driver'=>1,'picked_up'=>2,'arrived_at_branch'=>2,'in_transit'=>2,'out_for_delivery'=>3,'delivered'=>4,'returned'=>4,'cancelled'=>4);
  $current_step = isset($order[$package['status']]) ? $order[$package['status']] : 0;
  $fill_pct     = $current_step > 0 ? round(($current_step / (count($steps)-1)) * 100) : 0;
  ?>
  <div class="progress-card">
    <h3>Delivery Progress</h3>
    <div class="progress-steps" id="progressSteps">
      <div class="progress-fill" id="progressFill" style="width:0%"></div>
      <?php foreach ($steps as $i => $step):
        $done   = $i < $current_step;
        $active = $i === $current_step;
        $cls    = $done ? 'done' : ($active ? 'active' : '');
      ?>
      <div class="step <?php echo $cls; ?>">
        <div class="step-dot"><?php echo $done ? '✓' : $step['icon']; ?></div>
        <div class="step-label"><?php echo $step['label']; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Timeline -->
  <?php if ($history): ?>
  <div class="timeline-card">
    <h3>📍 Tracking History</h3>
    <ul class="tl-list">
      <?php foreach (array_reverse($history) as $h):
        $h_status   = (string)($h['status'] ?? '');
        $h_notes    = (string)($h['notes'] ?? '');
        $h_branch   = (string)($h['branch_name'] ?? '');
        $h_time     = (string)($h['created_at'] ?? '');
        $dot_class  = in_array($h_status, array('delivered','picked_up','out_for_delivery','cancelled','pending'))
                      ? $h_status : '';
      ?>
      <li class="tl-item">
        <div class="tl-dot <?php echo $dot_class; ?>">
          <?php
          $icons = array('delivered'=>'✓','out_for_delivery'=>'🚚','picked_up'=>'📦','cancelled'=>'✕','pending'=>'📝');
          echo isset($icons[$h_status]) ? $icons[$h_status] : '•';
          ?>
        </div>
        <div class="tl-body">
          <div class="tl-status-text"><?php echo ucwords(str_replace('_',' ',$h_status)); ?></div>
          <div class="tl-time"><?php echo $h_time ? (!empty($h_time) ? date('l, d F Y — H:i', strtotime($h_time)) : '—') : '—'; ?></div>
          <?php if ($h_notes !== ''): ?>
          <div class="tl-note"><?php echo _hs($h_notes); ?></div>
          <?php endif; ?>
          <?php if ($h_branch !== ''): ?>
          <div class="tl-branch">📍 <?php echo _hs($h_branch); ?></div>
          <?php endif; ?>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <?php endif; /* end if $package */ ?>

  <?php if ( ! $tracking_number && ! $package): ?>
  <!-- Empty state -->
  <div style="text-align:center;padding:40px 20px;color:#aaa">
    <div style="font-size:4rem;margin-bottom:14px">📦</div>
    <h3 style="font-size:1.1rem;color:#666;margin-bottom:8px">Enter your tracking number above</h3>
    <p style="font-size:.875rem">Your tracking number was sent via SMS when your package was registered.</p>
  </div>
  <?php endif; ?>

</div><!-- /.container -->

<footer class="footer">
  &copy; <?php echo date('Y'); ?> <span>KOTAXI</span> Delivery Service. All rights reserved.<br>
  <a href="<?php echo site_url('login'); ?>" style="color:var(--muted);font-size:.75rem">Staff Login</a>
</footer>

<script>
// Animate progress bar fill after load
(function() {
    var fill = document.getElementById('progressFill');
    if (fill) {
        setTimeout(function() {
            fill.style.width = '<?php echo $package ? $fill_pct : 0; ?>%';
        }, 300);
    }
    // Auto-uppercase tracking input
    var inp = document.getElementById('tracking_input');
    if (inp) {
        inp.addEventListener('input', function() {
            var pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    }
})();
</script>

</body>
</html>
