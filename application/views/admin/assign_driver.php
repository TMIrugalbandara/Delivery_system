<div class="page-header">
  <h1>🚗 Assign Driver</h1>
  <a href="<?php echo site_url('admin/packages/view/'.$package['id']); ?>" class="btn btn-secondary">← Back</a>
</div>

<div style="max-width:500px">
  <div class="card" style="margin-bottom:16px">
    <div class="card-body" style="font-size:.875rem">
      <strong>Package:</strong> <?php echo htmlspecialchars((string)($package['tracking_number'] ?? '')); ?><br>
      <strong>Receiver:</strong> <?php echo htmlspecialchars((string)($package['receiver_name'] ?? '')); ?> — <?php echo htmlspecialchars((string)($package['receiver_city'] ?? '')); ?><br>
      <strong>Current Status:</strong> <span class="badge badge-<?php echo $package['status']; ?>"><?php echo ucwords(str_replace('_',' ',$package['status'])); ?></span>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>Select Driver</h3></div>
    <div class="card-body">
      <form method="post" action="<?php echo site_url('admin/packages/assign/'.$package['id'].'/post'); ?>">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="form-group">
          <label>Driver <span class="req">*</span></label>
          <select name="driver_id" class="form-control" required>
            <option value="">-- Select Driver --</option>
            <?php foreach ($drivers as $d): ?>
            <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars((string)($d['full_name'] ?? '')); ?> (<?php echo $d['phone']; ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Assign Driver</button>
      </form>
    </div>
  </div>
</div>
