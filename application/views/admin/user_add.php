<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Fallback in case view is ever loaded outside render()
if ( ! isset($_is_agent))       $_is_agent       = FALSE;
if ( ! isset($_is_admin))       $_is_admin        = FALSE;
if ( ! isset($_is_super_admin)) $_is_super_admin  = FALSE;
if ( ! isset($allowed_roles))   $allowed_roles    = array('driver');
if ( ! isset($branches))        $branches         = array();
?>
<div class="page-header">
  <h1>👤 <?php echo $_is_agent ? 'Add Driver' : 'Add User'; ?></h1>
  <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-secondary">← Back</a>
</div>

<?php if (isset($error) && $error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div style="max-width:520px">
  <div class="card">
    <div class="card-body">
      <form method="post" action="<?php echo site_url('admin/users/add/post'); ?>">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>"
               value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="form-group">
          <label>Full Name <span class="req">*</span></label>
          <input type="text" name="full_name" class="form-control"
                 value="<?php echo htmlspecialchars((string)(set_value('full_name') ?? '')); ?>" required>
        </div>

        <div class="form-group">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="<?php echo htmlspecialchars((string)(set_value('email') ?? '')); ?>" required>
        </div>

        <div class="form-group">
          <label>Phone <span class="req">*</span></label>
          <input type="text" name="phone" class="form-control"
                 value="<?php echo htmlspecialchars((string)(set_value('phone') ?? '')); ?>" required>
        </div>

        <div class="form-group">
          <label>Password <span class="req">*</span></label>
          <input type="password" name="password" class="form-control" required minlength="6"
                 placeholder="Minimum 6 characters">
        </div>

        <?php if ($_is_agent): ?>
          <!-- Agents can only create drivers; role is forced server-side -->
          <input type="hidden" name="role" value="driver">
          <div class="alert alert-info" style="margin-bottom:16px">
            As an Agent, you can only create <strong>Driver</strong> accounts.
            These drivers will be assigned to your account.
          </div>
        <?php else: ?>
          <div class="form-group">
            <label>Role <span class="req">*</span></label>
            <select name="role" class="form-control" required>
              <option value="">-- Select Role --</option>
              <?php
              $role_labels = array(
                'super_admin' => 'Super Admin',
                'admin'       => 'Admin',
                'agent'       => 'Agent',
                'driver'      => 'Driver',
              );
              foreach ($allowed_roles as $r):
              ?>
              <option value="<?php echo $r; ?>"
                      <?php echo set_select('role', $r); ?>>
                <?php echo $role_labels[$r] ?? ucfirst($r); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>

        <?php if ( ! $_is_agent): ?>
        <div class="form-group">
          <label>Branch</label>
          <select name="branch_id" class="form-control">
            <option value="">-- No Branch --</option>
            <?php foreach ($branches as $b): ?>
            <option value="<?php echo $b['id']; ?>"
                    <?php echo set_select('branch_id', (string)$b['id']); ?>>
              <?php echo htmlspecialchars((string)($b['name'] ?? '')); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary btn-block">
          <?php echo $_is_agent ? 'Create Driver' : 'Create User'; ?>
        </button>
      </form>
    </div>
  </div>
</div>
