<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Fallback in case view is ever loaded outside render()
if ( ! isset($_is_agent))       $_is_agent       = FALSE;
if ( ! isset($_is_admin))       $_is_admin        = FALSE;
if ( ! isset($_is_super_admin)) $_is_super_admin  = FALSE;
?>
<div class="page-header">
  <h1>👥 <?php echo $_is_agent ? 'My Drivers' : 'All Users'; ?></h1>
  <a href="<?php echo site_url('admin/users/add'); ?>" class="btn btn-primary">
    + <?php echo $_is_agent ? 'Add Driver' : 'Add User'; ?>
  </a>
</div>

<div class="card">
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <?php if ( ! $_is_agent): ?><th>Agent</th><?php endif; ?>
            <th>Branch</th>
            <th>Status</th>
            <th>Created</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($users): foreach ($users as $u): ?>
          <tr>
            <td style="color:#aaa;font-size:.8rem"><?php echo $u['id']; ?></td>
            <td><strong><?php echo htmlspecialchars((string)($u['full_name'] ?? '')); ?></strong></td>
            <td style="font-size:.82rem"><?php echo htmlspecialchars((string)($u['email'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($u['phone'] ?? '')); ?></td>
            <td>
              <?php
              $role_colors = array(
                'super_admin' => '#e84545',
                'admin'       => '#2980b9',
                'agent'       => '#8e44ad',
                'driver'      => '#27ae60',
              );
              $rc = $role_colors[$u['role']] ?? '#888';
              ?>
              <span style="display:inline-block;padding:2px 10px;border-radius:20px;font-size:.73rem;
                            font-weight:700;background:<?php echo $rc; ?>22;color:<?php echo $rc; ?>">
                <?php echo ucfirst(str_replace('_', ' ', (string)($u['role'] ?? ''))); ?>
              </span>
            </td>
            <?php if ( ! $_is_agent): ?>
            <td style="font-size:.8rem;color:#888">
              <?php echo $u['agent_id'] ? 'Agent #' . $u['agent_id'] : '—'; ?>
            </td>
            <?php endif; ?>
            <td style="font-size:.8rem;color:#888">
              <?php echo $u['branch_id'] ? 'Branch #' . $u['branch_id'] : '—'; ?>
            </td>
            <td>
              <span class="badge <?php echo $u['is_active'] ? 'badge-delivered' : 'badge-cancelled'; ?>">
                <?php echo $u['is_active'] ? 'Active' : 'Inactive'; ?>
              </span>
            </td>
            <td style="font-size:.75rem;color:#aaa;white-space:nowrap">
              <?php echo (!empty($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : '—'); ?>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="9" style="text-align:center;padding:40px;color:#aaa">
              <?php echo $_is_agent ? 'No drivers yet. Add your first driver.' : 'No users found.'; ?>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
