<div class="page-header">
  <h1>📦 <?php echo htmlspecialchars((string)($package['tracking_number'] ?? '')); ?></h1>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="<?php echo site_url('admin/packages'); ?>" class="btn btn-secondary">← Back</a>
    <a href="<?php echo site_url('track/'.$package['tracking_number']); ?>" class="btn btn-info" target="_blank">🔗 Track</a>
    <a href="<?php echo site_url('admin/packages/assign/'.$package['id']); ?>" class="btn btn-warning">Assign Driver</a>
  </div>
</div>

<div class="grid-2">

  <!-- Package Info -->
  <div>
    <div class="card" style="margin-bottom:18px">
      <div class="card-header"><h3>Package Info</h3></div>
      <div class="card-body">
        <table style="font-size:.875rem">
          <tr><td style="color:#888;padding:5px 0;width:140px">Status</td>
              <td><span class="badge badge-<?php echo $package['status']; ?>"><?php echo ucwords(str_replace('_',' ',$package['status'])); ?></span></td></tr>
          <tr><td style="color:#888;padding:5px 0">Type</td>
              <td style="text-transform:capitalize"><?php echo $package['package_type']; ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Weight</td>
              <td><?php echo $package['weight_kg']; ?> kg</td></tr>
          <tr><td style="color:#888;padding:5px 0">Dimensions</td>
              <td><?php echo $package['dimensions'] ?: '—'; ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Value</td>
              <td>LKR <?php echo number_format($package['declared_value'],2); ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Fee</td>
              <td>LKR <?php echo number_format($package['delivery_fee'],2); ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Payment</td>
              <td style="text-transform:uppercase;font-weight:600"><?php echo $package['payment_status']; ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Created</td>
              <td><?php echo (!empty($package['created_at']) ? date('d M Y H:i', strtotime($package['created_at'])) : '—'); ?></td></tr>
          <?php if ($package['delivered_at']): ?>
          <tr><td style="color:#888;padding:5px 0">Delivered</td>
              <td><?php echo (!empty($package['delivered_at']) ? date('d M Y H:i', strtotime($package['delivered_at'])) : '—'); ?></td></tr>
          <?php endif; ?>
          <?php if ($package['description']): ?>
          <tr><td style="color:#888;padding:5px 0">Description</td>
              <td><?php echo htmlspecialchars((string)($package['description'] ?? '')); ?></td></tr>
          <?php endif; ?>
        </table>
      </div>
    </div>

    <div class="grid-2" style="gap:12px;margin-bottom:18px">
      <!-- Sender -->
      <div class="card">
        <div class="card-header"><h3>📤 Sender</h3></div>
        <div class="card-body" style="font-size:.875rem">
          <strong><?php echo htmlspecialchars((string)($package['sender_name'] ?? '')); ?></strong><br>
          <span style="color:#888"><?php echo htmlspecialchars((string)($package['sender_phone'] ?? '')); ?></span><br>
          <span style="color:#888;font-size:.8rem"><?php echo htmlspecialchars((string)($package['sender_address'] ?? '')); ?></span>
        </div>
      </div>
      <!-- Receiver -->
      <div class="card">
        <div class="card-header"><h3>📥 Receiver</h3></div>
        <div class="card-body" style="font-size:.875rem">
          <strong><?php echo htmlspecialchars((string)($package['receiver_name'] ?? '')); ?></strong><br>
          <span style="color:#888"><?php echo htmlspecialchars((string)($package['receiver_phone'] ?? '')); ?></span><br>
          <span style="color:#888;font-size:.8rem"><?php echo htmlspecialchars((string)($package['receiver_address'] ?? '')); ?>, <?php echo htmlspecialchars((string)($package['receiver_city'] ?? '')); ?></span>
        </div>
      </div>
    </div>

    <!-- Update Status -->
    <div class="card">
      <div class="card-header"><h3>✏️ Update Status</h3></div>
      <div class="card-body">
        <form method="post" action="<?php echo site_url('admin/packages/status/'.$package['id']); ?>">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="form-group">
            <label>New Status</label>
            <select name="status" class="form-control" required>
              <?php
              $statuses = array('pending','assigned_to_driver','picked_up','arrived_at_branch','in_transit','out_for_delivery','delivered','returned','cancelled');
              foreach ($statuses as $s):
              ?>
              <option value="<?php echo $s; ?>" <?php if ($package['status']==$s) echo 'selected'; ?>>
                <?php echo ucwords(str_replace('_',' ',$s)); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Branch</label>
            <select name="branch_id" class="form-control">
              <option value="">-- Same Branch --</option>
              <?php foreach ($branches as $b): ?>
              <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars((string)($b['name'] ?? '')); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Reason or details…"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Update Status</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Tracking Timeline -->
  <div>
    <div class="card" style="margin-bottom:18px">
      <div class="card-header"><h3>🗺️ Tracking History</h3></div>
      <div class="card-body">
        <?php if ($history): ?>
        <ul class="timeline">
          <?php
          $dot_map = array(
            'delivered'     => 'green',
            'out_for_delivery'=>'orange',
            'picked_up'     => 'blue',
            'in_transit'    => 'blue',
            'cancelled'     => 'grey',
          );
          foreach (array_reverse($history) as $h):
            $dot = isset($dot_map[$h['status']]) ? $dot_map[$h['status']] : '';
          ?>
          <li class="timeline-item">
            <div class="timeline-dot <?php echo $dot; ?>"></div>
            <div class="timeline-content">
              <div class="tl-status"><?php echo ucwords(str_replace('_',' ',$h['status'])); ?></div>
              <div class="tl-time"><?php echo (!empty($h['created_at']) ? date('d M Y, H:i', strtotime($h['created_at'])) : '—'); ?></div>
              <?php if ($h['notes']): ?>
              <div class="tl-notes"><?php echo htmlspecialchars((string)($h['notes'] ?? '')); ?></div>
              <?php endif; ?>
              <?php if ($h['branch_name']): ?>
              <div class="tl-by">📍 <?php echo htmlspecialchars((string)($h['branch_name'] ?? '')); ?></div>
              <?php endif; ?>
              <?php if ($h['updated_by_name']): ?>
              <div class="tl-by">👤 <?php echo htmlspecialchars((string)($h['updated_by_name'] ?? '')); ?></div>
              <?php endif; ?>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p style="color:#aaa;text-align:center;padding:20px">No history yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Handover History -->
    <?php if ($handovers): ?>
    <div class="card">
      <div class="card-header"><h3>🔄 Handover History</h3></div>
      <div class="card-body">
        <?php foreach ($handovers as $ho): ?>
        <div style="border-bottom:1px solid #f5f5f5;padding:10px 0;font-size:.85rem">
          <strong style="color:#e84545"><?php echo ucwords(str_replace('_',' ',$ho['handover_type'])); ?></strong><br>
          From: <?php echo $ho['from_driver_name'] ?: ($ho['from_branch_name'] ?: '—'); ?><br>
          To: <?php echo $ho['to_driver_name'] ?: ($ho['to_branch_name'] ?: '—'); ?><br>
          <span style="color:#aaa;font-size:.78rem"><?php echo (!empty($ho['created_at']) ? date('d M Y H:i', strtotime($ho['created_at'])) : '—'); ?></span>
          <?php if ($ho['notes']): ?>
          <br><span style="color:#666"><?php echo htmlspecialchars((string)($ho['notes'] ?? '')); ?></span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

</div>
