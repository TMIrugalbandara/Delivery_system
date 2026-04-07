<div class="page-header">
  <h1>👤 Add User</h1>
  <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-secondary">← Back</a>
</div>
<?php if (isset($error) && $error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
<div style="max-width:520px">
  <div class="card">
    <div class="card-body">
      <form method="post" action="<?php echo site_url('admin/users/add/post'); ?>">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="form-group"><label>Full Name <span class="req">*</span></label><input type="text" name="full_name" class="form-control" value="<?php echo set_value('full_name'); ?>" required></div>
        <div class="form-group"><label>Email <span class="req">*</span></label><input type="email" name="email" class="form-control" value="<?php echo set_value('email'); ?>" required></div>
        <div class="form-group"><label>Phone <span class="req">*</span></label><input type="text" name="phone" class="form-control" value="<?php echo set_value('phone'); ?>" required></div>
        <div class="form-group"><label>Password <span class="req">*</span></label><input type="password" name="password" class="form-control" required minlength="6"></div>
        <div class="form-group">
          <label>Role <span class="req">*</span></label>
          <select name="role" class="form-control" required>
            <option value="branch_staff">Branch Staff</option>
            <option value="driver">Driver</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label>Branch</label>
          <select name="branch_id" class="form-control">
            <option value="">-- No Branch --</option>
            <?php foreach ($branches as $b): ?>
            <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars((string)($b['name'] ?? '')); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create User</button>
      </form>
    </div>
  </div>
</div>
