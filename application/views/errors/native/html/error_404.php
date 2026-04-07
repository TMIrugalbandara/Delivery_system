<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 Not Found — KOTAXI</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f6fb; color: #333; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
.box { background: #fff; border-radius: 12px; padding: 48px 36px; max-width: 500px; width: 100%; box-shadow: 0 4px 24px rgba(0,0,0,.08); text-align: center; }
.code { font-size: 5rem; font-weight: 900; color: #e84545; line-height: 1; margin-bottom: 12px; }
h1 { font-size: 1.4rem; font-weight: 800; color: #1a1a2e; margin-bottom: 10px; }
p { font-size: .9rem; color: #888; margin-bottom: 24px; }
a { display: inline-block; padding: 10px 24px; background: #e84545; color: #fff; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: .875rem; }
</style>
</head>
<body>
<div class="box">
  <div class="code">404</div>
  <h1>Page Not Found</h1>
  <p><?php echo isset($heading) ? $heading : 'The page you requested was not found.'; ?></p>
  <a href="<?php echo isset($_SERVER['HTTP_HOST']) ? '//' . $_SERVER['HTTP_HOST'] : ''; ?>/">Go Home</a>
</div>
</body>
</html>
