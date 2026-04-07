<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — KOTAXI Delivery Service</title>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.login-wrap {
    width: 100%;
    max-width: 420px;
}
.login-logo {
    text-align: center;
    margin-bottom: 28px;
}
.login-logo h1 {
    font-size: 2rem;
    font-weight: 900;
    color: #fff;
    letter-spacing: -1px;
}
.login-logo h1 span { color: #e84545; }
.login-logo p { color: #aaa; font-size: .9rem; margin-top: 4px; }
.login-card {
    background: #fff;
    border-radius: 16px;
    padding: 32px 28px;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}
.login-card h2 {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1a1a2e;
    margin-bottom: 22px;
    text-align: center;
}
.alert-error {
    background: #fdecea;
    border-left: 4px solid #e74c3c;
    color: #c0392b;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: .875rem;
    margin-bottom: 18px;
}
.form-group { margin-bottom: 16px; }
.form-group label {
    display: block;
    font-size: .875rem;
    font-weight: 600;
    margin-bottom: 6px;
    color: #444;
}
.form-control {
    width: 100%;
    padding: 11px 13px;
    border: 1.5px solid #dde;
    border-radius: 8px;
    font-size: .95rem;
    color: #1a1a2e;
    outline: none;
    transition: border-color .15s;
}
.form-control:focus { border-color: #e84545; }
.btn-submit {
    display: block;
    width: 100%;
    padding: 12px;
    background: #e84545;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: 6px;
    transition: background .15s;
}
.btn-submit:hover { background: #c73333; }
.track-link {
    text-align: center;
    margin-top: 20px;
    font-size: .875rem;
    color: #aaa;
}
.track-link a { color: #e84545; font-weight: 600; }
</style>
</head>
<body>

<div class="login-wrap">
  <div class="login-logo">
    <h1>🚚 KOTAXI <span>DELIVERY</span></h1>
    <p>Staff &amp; Driver Portal</p>
  </div>

  <div class="login-card">
    <h2>Sign In</h2>

    <?php if ($error): ?>
    <div class="alert-error"><?php echo htmlspecialchars((string)($error ?? '')); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo site_url('login/post'); ?>">
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               value="<?php echo set_value('email'); ?>"
               placeholder="you@kotaxi.lk" required autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="••••••••" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn-submit">Sign In →</button>
    </form>
  </div>

  <div class="track-link">
    Customer? <a href="<?php echo site_url('track'); ?>">Track your package here</a>
  </div>
</div>

</body>
</html>
