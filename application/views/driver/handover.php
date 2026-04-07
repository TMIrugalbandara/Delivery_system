<div class="page-header">
  <h1>🔄 Handover Package</h1>
  <a href="<?php echo site_url('driver/package/'.$package['id']); ?>" class="btn btn-secondary">← Back</a>
</div>

<div class="card" style="margin-bottom:16px">
  <div class="card-body" style="font-size:.875rem">
    <strong><?php echo htmlspecialchars((string)($package['tracking_number'] ?? '')); ?></strong>
    — <?php echo htmlspecialchars((string)($package['receiver_name'] ?? '')); ?> (<?php echo htmlspecialchars((string)($package['receiver_city'] ?? '')); ?>)
  </div>
</div>

<div style="max-width:520px">
  <div class="card">
    <div class="card-header"><h3>Handover Details</h3></div>
    <div class="card-body">
      <form method="post" action="<?php echo site_url('driver/handover/'.$package['id'].'/post'); ?>">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="form-group">
          <label>Handover Type <span class="req">*</span></label>
          <select name="handover_type" id="handover_type" class="form-control" required onchange="toggleHandover()">
            <option value="">-- Select Type --</option>
            <option value="driver_to_driver">Hand to Another Driver</option>
            <option value="driver_to_branch">Drop at Branch</option>
          </select>
        </div>

        <div id="div_driver" style="display:none">
          <div class="form-group">
            <label>Select Driver <span class="req">*</span></label>
            <select name="to_driver_id" class="form-control">
              <option value="">-- Select Driver --</option>
              <?php foreach ($drivers as $d): if ($d['id'] == $current_user['id']) continue; ?>
              <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars((string)($d['full_name'] ?? '')); ?> (<?php echo $d['phone']; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div id="div_branch" style="display:none">
          <div class="form-group">
            <label>Select Branch <span class="req">*</span></label>
            <select name="to_branch_id" class="form-control">
              <option value="">-- Select Branch --</option>
              <?php foreach ($branches as $b): ?>
              <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars((string)($b['name'] ?? '')); ?> — <?php echo $b['city']; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Notes</label>
          <textarea name="notes" class="form-control" rows="2" placeholder="Reason for handover…"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Confirm Handover</button>
      </form>
    </div>
  </div>
</div>

<script>
function toggleHandover() {
    var type = document.getElementById('handover_type').value;
    document.getElementById('div_driver').style.display = type === 'driver_to_driver' ? 'block' : 'none';
    document.getElementById('div_branch').style.display = type === 'driver_to_branch' ? 'block' : 'none';
}
</script>
