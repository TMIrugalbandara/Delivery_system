<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Error — KOTAXI</title>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: #f4f6fb;
    color: #333;
    padding: 30px 20px;
}
.box {
    background: #fff;
    border-radius: 12px;
    padding: 32px;
    max-width: 860px;
    margin: 0 auto;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    border-top: 4px solid #e84545;
}
h1 { font-size: 1.3rem; font-weight: 800; color: #c0392b; margin-bottom: 18px; }
table { width: 100%; border-collapse: collapse; font-size: .875rem; }
th {
    background: #f8f9fc;
    padding: 8px 12px;
    text-align: left;
    font-size: .75rem;
    font-weight: 700;
    color: #888;
    text-transform: uppercase;
    letter-spacing: .4px;
    border-bottom: 2px solid #eee;
}
td { padding: 10px 12px; border-bottom: 1px solid #f5f5f5; vertical-align: top; word-break: break-word; }
td:first-child { color: #888; width: 110px; white-space: nowrap; font-weight: 600; }
.mono { font-family: Consolas, 'Courier New', monospace; font-size: .82rem; color: #c0392b; }
.file { font-family: Consolas, 'Courier New', monospace; font-size: .82rem; color: #2980b9; }
.back { display: inline-block; margin-top: 20px; padding: 8px 18px; background: #e84545; color: #fff; border-radius: 8px; font-size: .875rem; font-weight: 700; text-decoration: none; }
</style>
</head>
<body>
<div class="box">
  <h1>⚠️ An Uncaught Exception Was Encountered</h1>
  <table>
    <thead><tr><th>Field</th><th>Details</th></tr></thead>
    <tbody>
      <tr>
        <td>Type</td>
        <td class="mono"><?php echo isset($type)    ? htmlspecialchars((string)($type ?? ''))    : 'Exception'; ?></td>
      </tr>
      <tr>
        <td>Message</td>
        <td class="mono"><?php echo isset($message) ? htmlspecialchars((string)($message ?? '')) : ''; ?></td>
      </tr>
      <tr>
        <td>File</td>
        <td class="file"><?php echo isset($filepath)? htmlspecialchars((string)($filepath ?? '')): ''; ?></td>
      </tr>
      <tr>
        <td>Line</td>
        <td><?php echo isset($line)     ? (int)$line                              : ''; ?></td>
      </tr>
      <?php if ( ! empty($trace)): ?>
      <tr>
        <td>Trace</td>
        <td><pre style="font-size:.75rem;white-space:pre-wrap;color:#555;margin:0"><?php echo htmlspecialchars((string)($trace ?? '')); ?></pre></td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <a href="javascript:history.back()" class="back">← Go Back</a>
</div>
</body>
</html>
