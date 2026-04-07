<div class="page-header"><h1>📈 Reports</h1></div>

<!-- Status Breakdown -->
<div class="grid-2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-header"><h3>Status Breakdown</h3></div>
    <div class="card-body">
      <?php
      $total_all = array_sum(array_column($stats, 'total'));
      foreach ($stats as $s):
        $pct = $total_all ? round(($s['total'] / $total_all) * 100) : 0;
      ?>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:4px">
          <span><?php echo ucwords(str_replace('_',' ',$s['status'])); ?></span>
          <strong><?php echo $s['total']; ?></strong>
        </div>
        <div style="background:#f0f0f0;border-radius:4px;height:8px;overflow:hidden">
          <div style="width:<?php echo $pct; ?>%;background:#e84545;height:100%;border-radius:4px;transition:width .3s"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>30-Day Trend</h3></div>
    <div class="card-body">
      <?php if ($daily): ?>
      <div style="display:flex;align-items:flex-end;gap:3px;height:100px">
        <?php
        $max = 1;
        foreach ($daily as $d) if ($d['total'] > $max) $max = $d['total'];
        foreach ($daily as $d):
          $h = round(($d['total'] / $max) * 90);
        ?>
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:3px" title="<?php echo $d['date'].': '.$d['total']; ?>">
          <div style="width:100%;height:<?php echo $h; ?>px;background:#e84545;border-radius:2px 2px 0 0;min-height:3px;opacity:.85"></div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:.7rem;color:#aaa;margin-top:6px">
        <span><?php echo (!empty($daily[0]['date']) ? date('d M', strtotime($daily[0]['date'])) : '—'); ?></span>
        <span><?php echo date('d M', strtotime(end($daily)['date'])); ?></span>
      </div>
      <?php else: ?>
      <p style="color:#aaa;text-align:center;padding:20px">No data yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Branches Summary -->
<div class="card">
  <div class="card-header"><h3>Branches</h3></div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Branch</th><th>City</th><th>Phone</th><th>Manager</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($branches as $b): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars((string)($b['name'] ?? '')); ?></strong></td>
            <td><?php echo htmlspecialchars((string)($b['city'] ?? '')); ?></td>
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
