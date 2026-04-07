<div class="page-header"><h1>📱 SMS Logs</h1></div>
<div class="card">
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Tracking #</th><th>Phone</th><th>Message</th><th>Status</th><th>Sent At</th></tr></thead>
        <tbody>
          <?php if ($logs): foreach ($logs as $l): ?>
          <tr>
            <td><?php echo htmlspecialchars((string)($l['tracking_number'] ?: '—' ?? '')); ?></td>
            <td><?php echo htmlspecialchars((string)($l['phone'] ?? '')); ?></td>
            <td style="max-width:300px;font-size:.8rem;color:#555"><?php echo htmlspecialchars((string)($l['message'] ?? '')); ?></td>
            <td><span class="badge <?php echo $l['status']==='sent' ? 'badge-delivered' : ($l['status']==='failed' ? 'badge-cancelled' : 'badge-pending'); ?>"><?php echo ucfirst($l['status']); ?></span></td>
            <td style="font-size:.78rem;color:#888"><?php echo $l['sent_at'] ? (!empty($l['sent_at']) ? date('d M Y H:i', strtotime($l['sent_at'])) : '—') : '—'; ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="5" style="text-align:center;padding:30px;color:#aaa">No SMS logs.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
