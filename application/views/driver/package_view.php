<div class="page-header">
  <h1><?php echo htmlspecialchars((string)($package['tracking_number'] ?? '')); ?></h1>
  <div style="display:flex;gap:8px">
    <a href="<?php echo site_url('driver/dashboard'); ?>" class="btn btn-secondary">← Back</a>
    <a href="<?php echo site_url('driver/handover/'.$package['id']); ?>" class="btn btn-warning">🔄 Handover</a>
  </div>
</div>

<div class="grid-2">
  <div>
    <!-- Receiver Details -->
    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><h3>📥 Delivery Details</h3></div>
      <div class="card-body" style="font-size:.9rem">
        <table>
          <tr><td style="color:#888;padding:5px 0;width:110px">Receiver</td><td><strong><?php echo htmlspecialchars((string)($package['receiver_name'] ?? '')); ?></strong></td></tr>
          <tr><td style="color:#888;padding:5px 0">Phone</td><td><a href="tel:<?php echo $package['receiver_phone']; ?>"><?php echo htmlspecialchars((string)($package['receiver_phone'] ?? '')); ?></a></td></tr>
          <tr><td style="color:#888;padding:5px 0">Address</td><td><?php echo htmlspecialchars((string)($package['receiver_address'] ?? '')); ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">City</td><td><strong><?php echo htmlspecialchars((string)($package['receiver_city'] ?? '')); ?></strong></td></tr>
          <tr><td style="color:#888;padding:5px 0">Type</td><td style="text-transform:capitalize"><?php echo $package['package_type']; ?></td></tr>
          <tr><td style="color:#888;padding:5px 0">Payment</td>
              <td style="text-transform:uppercase;font-weight:600">
                <?php echo $package['payment_status']; ?>
                <?php if ($package['payment_status']==='cod'): ?>
                <span style="color:#e84545"> — Collect LKR <?php echo number_format($package['delivery_fee'],2); ?></span>
                <?php endif; ?>
              </td>
          </tr>
          <tr><td style="color:#888;padding:5px 0">Status</td>
              <td><span class="badge badge-<?php echo $package['status']; ?>"><?php echo ucwords(str_replace('_',' ',$package['status'])); ?></span></td></tr>
          <?php if ($package['notes']): ?>
          <tr><td style="color:#888;padding:5px 0">Notes</td><td><?php echo htmlspecialchars((string)($package['notes'] ?? '')); ?></td></tr>
          <?php endif; ?>
        </table>
      </div>
    </div>

    <!-- Update Status -->
    <div class="card">
      <div class="card-header"><h3>✏️ Update Status</h3></div>
      <div class="card-body">
        <form method="post" action="<?php echo site_url('driver/update-status/'.$package['id'].'/post'); ?>">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="form-group">
            <label>Status <span class="req">*</span></label>
            <select name="status" class="form-control" required>
              <option value="picked_up"        <?php echo $package['status']==='picked_up'        ? 'selected':''; ?>>Picked Up</option>
              <option value="out_for_delivery" <?php echo $package['status']==='out_for_delivery' ? 'selected':''; ?>>Out for Delivery</option>
              <option value="arrived_at_branch"<?php echo $package['status']==='arrived_at_branch'? 'selected':''; ?>>Arrived at Branch</option>
              <option value="delivered"        <?php echo $package['status']==='delivered'        ? 'selected':''; ?>>Delivered ✓</option>
            </select>
          </div>
          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Delivered to security guard at gate"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Update Status</button>
        </form>

        <!-- Quick Action Buttons -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:12px">
          <?php
          $quick = array(
            'picked_up'        => array('🚗 Picked Up',       'btn-info'),
            'out_for_delivery' => array('🚚 Out for Delivery','btn-warning'),
            'delivered'        => array('✅ Mark Delivered',  'btn-success'),
          );
          foreach ($quick as $st => $info): if ($package['status'] === $st) continue;
          ?>
          <form method="post" action="<?php echo site_url('driver/update-status/'.$package['id'].'/post'); ?>">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <input type="hidden" name="status" value="<?php echo $st; ?>">
            <input type="hidden" name="notes" value="Quick update.">
            <button type="submit" class="btn <?php echo $info[1]; ?> btn-block" style="font-size:.8rem"><?php echo $info[0]; ?></button>
          </form>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Timeline -->
  <div class="card">
    <div class="card-header"><h3>🗺️ Tracking History</h3></div>
    <div class="card-body">
      <?php if ($history): ?>
      <ul class="timeline">
        <?php foreach (array_reverse($history) as $h): ?>
        <li class="timeline-item">
          <div class="timeline-dot <?php echo in_array($h['status'],array('delivered','picked_up')) ? ($h['status']==='delivered'?'green':'blue') : ''; ?>"></div>
          <div class="timeline-content">
            <div class="tl-status"><?php echo ucwords(str_replace('_',' ',$h['status'])); ?></div>
            <div class="tl-time"><?php echo (!empty($h['created_at']) ? date('d M Y, H:i', strtotime($h['created_at'])) : '—'); ?></div>
            <?php if ($h['notes']): ?><div class="tl-notes"><?php echo htmlspecialchars((string)($h['notes'] ?? '')); ?></div><?php endif; ?>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <p style="color:#aaa;text-align:center;padding:20px">No history yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
