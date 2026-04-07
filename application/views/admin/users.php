<div class="page-header">
  <h1>👥 Users</h1>
  <a href="<?php echo site_url('admin/users/add'); ?>" class="btn btn-primary">+ Add User</a>
</div>
<div class="card">
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Branch</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars((string)($u['full_name'] ?? '')); ?></strong></td>
            <td><?php echo htmlspecialchars((string)($u['email'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($u['phone'] ?? '')); ?></td>
            <td style="text-transform:capitalize"><?php echo str_replace('_',' ',$u['role']); ?></td>
            <td><?php echo $u['branch_id'] ?: '—'; ?></td>
            <td><span class="badge <?php echo $u['is_active'] ? 'badge-delivered' : 'badge-cancelled'; ?>"><?php echo $u['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
