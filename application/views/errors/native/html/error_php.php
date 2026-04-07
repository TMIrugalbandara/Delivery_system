<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Error — KOTAXI</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f6fb; color: #333; padding: 30px 20px; }
.box { background: #fff; border-radius: 12px; padding: 28px; max-width: 860px; margin: 0 auto; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
h1 { font-size: 1.25rem; font-weight: 800; color: #c0392b; margin-bottom: 14px; }
table { width: 100%; border-collapse: collapse; font-size: .875rem; margin-top: 16px; }
th { background: #f8f9fc; padding: 8px 12px; text-align: left; font-size: .78rem; font-weight: 700; color: #888; text-transform: uppercase; border-bottom: 2px solid #eee; }
td { padding: 10px 12px; border-bottom: 1px solid #f5f5f5; vertical-align: top; }
td:first-child { color: #888; width: 80px; white-space: nowrap; }
.file { font-family: monospace; font-size: .82rem; color: #2980b9; }
.msg  { font-family: monospace; font-size: .82rem; color: #c0392b; }
</style>
</head>
<body>
<div class="box">
  <h1>⚠️ A PHP Error Was Encountered</h1>
  <table>
    <thead><tr><th>Type</th><th>Details</th></tr></thead>
    <tbody>
      <tr><td>Severity</td><td><?php echo $severity; ?></td></tr>
      <tr><td>Message</td><td class="msg"><?php echo $message; ?></td></tr>
      <tr><td>File</td><td class="file"><?php echo $filepath; ?></td></tr>
      <tr><td>Line</td><td><?php echo $line; ?></td></tr>
    </tbody>
  </table>
</div>
</body>
</html>
