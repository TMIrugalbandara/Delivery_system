<div class="page-header">
  <h1>🚗 Driver Dashboard</h1>
  <div style="font-size:.875rem;color:#888">Welcome, <?php echo htmlspecialchars((string)($current_user['full_name'] ?? '')); ?></div>
</div>

<!-- Quick Stats -->
<div class="stat-grid" style="margin-bottom:22px">
  <div class="stat-card blue">
    <div class="num"><?php echo count($grouped['assigned_to_driver']); ?></div>
    <div class="lbl">Assigned</div>
  </div>
  <div class="stat-card orange">
    <div class="num"><?php echo count($grouped['picked_up']); ?></div>
    <div class="lbl">Picked Up</div>
  </div>
  <div class="stat-card">
    <div class="num"><?php echo count($grouped['out_for_delivery']); ?></div>
    <div class="lbl">Out for Delivery</div>
  </div>
  <div class="stat-card green">
    <div class="num"><?php echo count($packages); ?></div>
    <div class="lbl">Total Active</div>
  </div>
</div>

<?php
$sections = array(
    'assigned_to_driver' => array('icon'=>'📋', 'label'=>'Assigned — Awaiting Pickup'),
    'picked_up'          => array('icon'=>'📦', 'label'=>'Picked Up'),
    'out_for_delivery'   => array('icon'=>'🚚', 'label'=>'Out for Delivery'),
    'other'              => array('icon'=>'📌', 'label'=>'Other Active'),
);
foreach ($sections as $key => $sec):
  if (empty($grouped[$key])) continue;
?>
<div class="card" style="margin-bottom:18px">
  <div class="card-header">
    <h3><?php echo $sec['icon']; ?> <?php echo $sec['label']; ?> (<?php echo count($grouped[$key]); ?>)</h3>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Tracking #</th><th>Receiver</th><th>City</th><th>Type</th><th>COD</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($grouped[$key] as $pkg): ?>
          <tr>
            <td><strong style="font-size:.8rem"><?php echo htmlspecialchars((string)($pkg['tracking_number'] ?? '')); ?></strong></td>
            <td>
              <div><?php echo htmlspecialchars((string)($pkg['receiver_name'] ?? '')); ?></div>
              <div style="font-size:.75rem;color:#888"><?php echo htmlspecialchars((string)($pkg['receiver_phone'] ?? '')); ?></div>
            </td>
            <td><?php echo htmlspecialchars((string)($pkg['receiver_city'] ?? '')); ?></td>
            <td style="text-transform:capitalize"><?php echo $pkg['package_type']; ?></td>
            <td style="font-size:.8rem">
              <?php if ($pkg['payment_status']==='cod'): ?>
              <span class="badge badge-out_for_delivery">COD: LKR <?php echo number_format($pkg['delivery_fee'],2); ?></span>
              <?php else: ?>
              <span style="color:#aaa">—</span>
              <?php endif; ?>
            </td>
            <td style="white-space:nowrap">
              <a href="<?php echo site_url('driver/package/'.$pkg['id']); ?>" class="btn btn-sm btn-info">View</a>
              <a href="<?php echo site_url('driver/handover/'.$pkg['id']); ?>" class="btn btn-sm btn-warning">Handover</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php if (empty($packages)): ?>
<div class="card">
  <div class="card-body" style="text-align:center;padding:50px;color:#aaa">
    <div style="font-size:3rem;margin-bottom:12px">🎉</div>
    <h3>No active packages assigned to you.</h3>
  </div>
</div>
<?php endif; ?>
