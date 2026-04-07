<!-- BRANCHES VIEW -->
<?php if (isset($branches) && !isset($users) && !isset($stats)): ?>
<div class="page-header">
  <h1>🏢 Branches</h1>
  <a href="<?php echo site_url('admin/branches/add'); ?>" class="btn btn-primary">+ Add Branch</a>
</div>
<div class="card">
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Name</th><th>City</th><th>Address</th><th>Phone</th><th>Manager</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($branches as $b): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars((string)($b['name'] ?? '')); ?></strong></td>
            <td><?php echo htmlspecialchars((string)($b['city'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($b['address'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($b['phone'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($b['manager_name'] ?? '')); ?></td>
            <td><span class="badge <?php echo $b['is_active'] ? 'badge-delivered' : 'badge-cancelled'; ?>"><?php echo $b['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
