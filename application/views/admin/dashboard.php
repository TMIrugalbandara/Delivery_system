<div class="page-header">
  <h1>📊 Dashboard</h1>
  <a href="<?php echo site_url('admin/packages/add'); ?>" class="btn btn-primary">+ Add Package</a>
</div>

<?php
$status_map = array(
    'pending'            => array('label'=>'Pending',        'class'=>'orange'),
    'assigned_to_driver' => array('label'=>'Assigned',       'class'=>'blue'),
    'picked_up'          => array('label'=>'Picked Up',      'class'=>'blue'),
    'in_transit'         => array('label'=>'In Transit',     'class'=>'purple'),
    'out_for_delivery'   => array('label'=>'Out Delivery',   'class'=>'orange'),
    'delivered'          => array('label'=>'Delivered',      'class'=>'green'),
    'returned'           => array('label'=>'Returned',       'class'=>''),
    'cancelled'          => array('label'=>'Cancelled',      'class'=>''),
);
?>

<!-- Stats -->
<div class="stat-grid">
  <?php foreach ($status_map as $key => $info): ?>
  <?php $count = isset($totals[$key]) ? $totals[$key] : 0; ?>
  <div class="stat-card <?php echo $info['class']; ?>">
    <div class="num"><?php echo $count; ?></div>
    <div class="lbl"><?php echo $info['label']; ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Recent Packages -->
<div class="card">
  <div class="card-header">
    <h2>Recent Packages</h2>
    <a href="<?php echo site_url('admin/packages'); ?>" class="btn btn-sm btn-secondary">View All</a>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tracking #</th>
            <th>Sender</th>
            <th>Receiver</th>
            <th>City</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($recent): foreach ($recent as $pkg): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars((string)($pkg['tracking_number'] ?? '')); ?></strong></td>
            <td><?php echo htmlspecialchars((string)($pkg['sender_name'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($pkg['receiver_name'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($pkg['receiver_city'] ?? '')); ?></td>
            <td><span class="badge badge-<?php echo $pkg['status']; ?>"><?php echo ucwords(str_replace('_',' ',$pkg['status'])); ?></span></td>
            <td style="white-space:nowrap;font-size:.8rem;color:#888"><?php echo (!empty($pkg['created_at']) ? date('d M Y', strtotime($pkg['created_at'])) : '—'); ?></td>
            <td><a href="<?php echo site_url('admin/packages/view/'.$pkg['id']); ?>" class="btn btn-sm btn-info">View</a></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="7" style="text-align:center;color:#aaa;padding:30px">No packages yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Daily Activity -->
<?php if ($daily): ?>
<div class="card" style="margin-top:20px">
  <div class="card-header"><h2>Last 7 Days — Package Activity</h2></div>
  <div class="card-body">
    <div style="display:flex;align-items:flex-end;gap:8px;height:80px">
      <?php
      $max = 1;
      foreach ($daily as $d) if ($d['total'] > $max) $max = $d['total'];
      foreach ($daily as $d):
        $h = round(($d['total'] / $max) * 70);
      ?>
      <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
        <span style="font-size:.7rem;color:#888"><?php echo $d['total']; ?></span>
        <div style="width:100%;height:<?php echo $h; ?>px;background:#e84545;border-radius:4px 4px 0 0;min-height:4px"></div>
        <span style="font-size:.65rem;color:#aaa;white-space:nowrap"><?php echo (!empty($d['date']) ? date('d/m', strtotime($d['date'])) : '—'); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>
