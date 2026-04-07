<div class="page-header">
  <h1>🏢 Add Branch</h1>
  <a href="<?php echo site_url('admin/branches'); ?>" class="btn btn-secondary">← Back</a>
</div>

<?php if (isset($error) && $error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

<div style="max-width:520px">
  <div class="card">
    <div class="card-body">
      <form method="post" action="<?php echo site_url('admin/branches/add/post'); ?>">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="form-group"><label>Branch Name <span class="req">*</span></label><input type="text" name="name" class="form-control" value="<?php echo set_value('name'); ?>" required></div>
        <div class="form-group"><label>City <span class="req">*</span></label><input type="text" name="city" class="form-control" value="<?php echo set_value('city'); ?>" required></div>
        <div class="form-group"><label>Address <span class="req">*</span></label><textarea name="address" class="form-control" required><?php echo set_value('address'); ?></textarea></div>
        <div class="form-group"><label>Phone <span class="req">*</span></label><input type="text" name="phone" class="form-control" value="<?php echo set_value('phone'); ?>" required></div>
        <div class="form-group"><label>Manager Name</label><input type="text" name="manager_name" class="form-control" value="<?php echo set_value('manager_name'); ?>"></div>
        <button type="submit" class="btn btn-primary btn-block">Save Branch</button>
      </form>
    </div>
  </div>
</div>
