<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $heading; ?> — KOTAXI</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f6fb; color: #333; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
.box { background: #fff; border-radius: 12px; padding: 36px; max-width: 600px; width: 100%; box-shadow: 0 4px 24px rgba(0,0,0,.08); text-align: center; }
.icon { font-size: 3rem; margin-bottom: 16px; }
h1 { font-size: 1.4rem; font-weight: 800; color: #1a1a2e; margin-bottom: 12px; }
p { font-size: .9rem; color: #666; line-height: 1.6; margin-bottom: 8px; }
a { color: #e84545; }
</style>
</head>
<body>
<div class="box">
  <div class="icon">⚠️</div>
  <h1><?php echo $heading; ?></h1>
  <?php if (is_array($message)): ?>
    <?php foreach ($message as $m): ?>
    <p><?php echo $m; ?></p>
    <?php endforeach; ?>
  <?php else: ?>
  <p><?php echo $message; ?></p>
  <?php endif; ?>
  <p style="margin-top:20px"><a href="javascript:history.back()">← Go back</a></p>
</div>
</body>
</html>
