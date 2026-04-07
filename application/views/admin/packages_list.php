<div class="page-header">
  <h1>📦 All Packages</h1>
  <a href="<?php echo site_url('admin/packages/add'); ?>" class="btn btn-primary">+ Add Package</a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:18px">
  <div class="card-body" style="padding:14px 20px">
    <form method="get" action="<?php echo site_url('admin/packages'); ?>" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
      <div style="flex:1;min-width:180px">
        <label style="font-size:.8rem;font-weight:600;color:#666;display:block;margin-bottom:4px">Search</label>
        <input type="text" name="search" class="form-control" placeholder="Tracking #, name, phone…" value="<?php echo htmlspecialchars((string)($filters['search'] ?? '')); ?>" style="height:38px">
      </div>
      <div style="min-width:150px">
        <label style="font-size:.8rem;font-weight:600;color:#666;display:block;margin-bottom:4px">Status</label>
        <select name="status" class="form-control" style="height:38px">
          <option value="">All Statuses</option>
          <?php
          $statuses = array('pending','assigned_to_driver','picked_up','arrived_at_branch','in_transit','out_for_delivery','delivered','returned','cancelled');
          foreach ($statuses as $s):
          ?>
          <option value="<?php echo $s; ?>" <?php if ($filters['status']==$s) echo 'selected'; ?>>
            <?php echo ucwords(str_replace('_',' ',$s)); ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-dark" style="height:38px">Filter</button>
        <a href="<?php echo site_url('admin/packages'); ?>" class="btn btn-secondary" style="height:38px;line-height:20px">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Packages</h2>
    <small style="color:#888"><?php echo $total; ?> total</small>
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
            <th>Type</th>
            <th>Fee</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($packages): foreach ($packages as $pkg): ?>
          <tr>
            <td><strong style="font-size:.8rem"><?php echo htmlspecialchars((string)($pkg['tracking_number'] ?? '')); ?></strong></td>
            <td>
              <div><?php echo htmlspecialchars((string)($pkg['sender_name'] ?? '')); ?></div>
              <div style="font-size:.75rem;color:#888"><?php echo htmlspecialchars((string)($pkg['sender_phone'] ?? '')); ?></div>
            </td>
            <td>
              <div><?php echo htmlspecialchars((string)($pkg['receiver_name'] ?? '')); ?></div>
              <div style="font-size:.75rem;color:#888"><?php echo htmlspecialchars((string)($pkg['receiver_phone'] ?? '')); ?></div>
            </td>
            <td><?php echo htmlspecialchars((string)($pkg['receiver_city'] ?? '')); ?></td>
            <td style="text-transform:capitalize"><?php echo $pkg['package_type']; ?></td>
            <td>LKR <?php echo number_format($pkg['delivery_fee'],2); ?></td>
            <td style="text-transform:uppercase;font-size:.78rem"><?php echo $pkg['payment_status']; ?></td>
            <td><span class="badge badge-<?php echo $pkg['status']; ?>"><?php echo ucwords(str_replace('_',' ',$pkg['status'])); ?></span></td>
            <td style="font-size:.78rem;color:#888;white-space:nowrap"><?php echo (!empty($pkg['created_at']) ? date('d M Y', strtotime($pkg['created_at'])) : '—'); ?></td>
            <td style="white-space:nowrap">
              <a href="<?php echo site_url('admin/packages/view/'.$pkg['id']); ?>" class="btn btn-sm btn-info">View</a>
              <a href="<?php echo site_url('admin/packages/assign/'.$pkg['id']); ?>" class="btn btn-sm btn-warning">Assign</a>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="10" style="text-align:center;padding:40px;color:#aaa">No packages found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($total > $limit): ?>
    <div style="padding:14px 20px;display:flex;gap:6px;justify-content:center">
      <?php
      $pages = ceil($total / $limit);
      $q     = http_build_query(array_merge($filters, array()));
      for ($i = 1; $i <= $pages; $i++):
        $active = ($i == $page);
      ?>
      <a href="<?php echo site_url('admin/packages?'.$q.'&page='.$i); ?>"
         style="padding:6px 12px;border-radius:6px;font-size:.85rem;font-weight:600;
                background:<?php echo $active ? '#e84545' : '#f0f0f0'; ?>;
                color:<?php echo $active ? '#fff' : '#333'; ?>;text-decoration:none">
        <?php echo $i; ?>
      </a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
