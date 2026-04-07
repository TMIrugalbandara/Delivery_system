<div class="page-header">
  <h1>📦 Add New Package</h1>
  <a href="<?php echo site_url('admin/packages'); ?>" class="btn btn-secondary">← Back</a>
</div>

<?php if ($error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="post" action="<?php echo site_url('admin/packages/add/post'); ?>">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

<div class="grid-2">

  <!-- Sender -->
  <div class="card">
    <div class="card-header"><h3>📤 Sender Details</h3></div>
    <div class="card-body">
      <div class="form-group">
        <label>Sender Name <span class="req">*</span></label>
        <input type="text" name="sender_name" class="form-control" value="<?php echo set_value('sender_name'); ?>" required>
      </div>
      <div class="form-group">
        <label>Sender Phone <span class="req">*</span></label>
        <input type="text" name="sender_phone" class="form-control" value="<?php echo set_value('sender_phone'); ?>" required placeholder="07XXXXXXXX">
      </div>
      <div class="form-group">
        <label>Sender Address <span class="req">*</span></label>
        <textarea name="sender_address" class="form-control" rows="2" required><?php echo set_value('sender_address'); ?></textarea>
      </div>
    </div>
  </div>

  <!-- Receiver -->
  <div class="card">
    <div class="card-header"><h3>📥 Receiver Details</h3></div>
    <div class="card-body">
      <div class="form-group">
        <label>Receiver Name <span class="req">*</span></label>
        <input type="text" name="receiver_name" class="form-control" value="<?php echo set_value('receiver_name'); ?>" required>
      </div>
      <div class="form-group">
        <label>Receiver Phone <span class="req">*</span></label>
        <input type="text" name="receiver_phone" class="form-control" value="<?php echo set_value('receiver_phone'); ?>" required placeholder="07XXXXXXXX">
      </div>
      <div class="form-group">
        <label>Delivery City <span class="req">*</span></label>
        <input type="text" name="receiver_city" class="form-control" value="<?php echo set_value('receiver_city'); ?>" required>
      </div>
      <div class="form-group">
        <label>Receiver Address <span class="req">*</span></label>
        <textarea name="receiver_address" class="form-control" rows="2" required><?php echo set_value('receiver_address'); ?></textarea>
      </div>
    </div>
  </div>

</div>

<div class="card" style="margin-top:18px">
  <div class="card-header"><h3>📋 Package Details</h3></div>
  <div class="card-body">
    <div class="grid-3">
      <div class="form-group">
        <label>Package Type <span class="req">*</span></label>
        <select name="package_type" class="form-control" required>
          <option value="parcel"     <?php echo set_select('package_type','parcel',TRUE); ?>>Parcel</option>
          <option value="document"   <?php echo set_select('package_type','document'); ?>>Document</option>
          <option value="fragile"    <?php echo set_select('package_type','fragile'); ?>>Fragile</option>
          <option value="perishable" <?php echo set_select('package_type','perishable'); ?>>Perishable</option>
        </select>
      </div>
      <div class="form-group">
        <label>Weight (kg)</label>
        <input type="number" name="weight_kg" class="form-control" value="<?php echo set_value('weight_kg','0'); ?>" step="0.01" min="0">
      </div>
      <div class="form-group">
        <label>Dimensions (cm)</label>
        <input type="text" name="dimensions" class="form-control" value="<?php echo set_value('dimensions'); ?>" placeholder="L x W x H">
      </div>
      <div class="form-group">
        <label>Declared Value (LKR)</label>
        <input type="number" name="declared_value" class="form-control" value="<?php echo set_value('declared_value','0'); ?>" step="0.01" min="0">
      </div>
      <div class="form-group">
        <label>Delivery Fee (LKR)</label>
        <input type="number" name="delivery_fee" class="form-control" value="<?php echo set_value('delivery_fee','0'); ?>" step="0.01" min="0">
      </div>
      <div class="form-group">
        <label>Payment Status <span class="req">*</span></label>
        <select name="payment_status" class="form-control" required>
          <option value="pending" <?php echo set_select('payment_status','pending',TRUE); ?>>Pending</option>
          <option value="paid"    <?php echo set_select('payment_status','paid'); ?>>Paid</option>
          <option value="cod"     <?php echo set_select('payment_status','cod'); ?>>Cash on Delivery</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label>Description</label>
      <input type="text" name="description" class="form-control" value="<?php echo set_value('description'); ?>" placeholder="Brief description of contents">
    </div>

    <?php if ($current_user['role'] === 'admin'): ?>
    <div class="form-group">
      <label>Origin Branch</label>
      <select name="origin_branch_id" class="form-control">
        <option value="">-- Select Branch --</option>
        <?php foreach ($branches as $b): ?>
        <option value="<?php echo $b['id']; ?>" <?php echo set_select('origin_branch_id',$b['id']); ?>>
          <?php echo htmlspecialchars((string)($b['name'] ?? '')); ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="form-group">
      <label>Internal Notes</label>
      <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes for staff"><?php echo set_value('notes'); ?></textarea>
    </div>
  </div>
</div>

<div style="margin-top:20px;display:flex;gap:12px;justify-content:flex-end;flex-wrap:wrap">
  <a href="<?php echo site_url('admin/packages'); ?>" class="btn btn-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">Create Package &amp; Send SMS</button>
</div>

</form>
