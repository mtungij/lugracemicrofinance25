<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<h1>Malipo ya huduma</h1>
<p class="lead">Makampuni yote na matawi yake. Tawi linazimwa siku ya tarehe yake ya malipo mpaka activation code iwekwe.</p>

<div class="stats">
  <div class="stat"><small>Makampuni</small><b><?php echo (int) $totals['companies']; ?></b></div>
  <div class="stat"><small>Matawi</small><b><?php echo (int) $totals['branches']; ?></b></div>
  <div class="stat g"><small>Yamelipwa</small><b><?php echo (int) $totals['active']; ?></b></div>
  <div class="stat y"><small>Yanakaribia (siku <?php echo SUB_WARN_DAYS; ?>)</small><b><?php echo (int) $totals['due_soon']; ?></b></div>
  <div class="stat r"><small>Yamezimwa</small><b><?php echo (int) $totals['expired']; ?></b></div>
  <div class="stat"><small>Hayajawekwa</small><b><?php echo (int) $totals['free']; ?></b></div>
  <div class="stat c"><small>Mapato kwa mwezi</small><b><?php echo sub_money($totals['monthly']); ?></b></div>
  <div class="stat g"><small>Yaliyolipwa mwezi huu</small><b><?php echo sub_money($totals['collected']); ?></b></div>
</div>

<div class="card">
  <h2>Makampuni</h2>
  <div class="toolbar">
    <input type="search" id="q" placeholder="Tafuta kampuni au tawi...">
    <select id="st">
      <option value="">Hali zote</option>
      <option value="expired">Yenye tawi lililozimwa</option>
      <option value="due_soon">Yenye tawi linalokaribia</option>
      <option value="free">Yenye tawi lisilowekwa</option>
    </select>
  </div>
  <div class="tbl"><table id="companies" class="stack">
    <thead><tr><th>Kampuni</th><th>Matawi</th><th>Hali ya matawi</th><th class="num">Ada kwa mwezi</th><th>Malipo yajayo</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($companies as $c):
      $tags = array(); foreach ($c->counts as $k => $n) { if ($n) { $tags[] = $k; } }
      $search = strtolower($c->comp_name . ' ' . $c->comp_phone . ' ' . implode(' ', array_map(function ($b) { return $b->blanch_name; }, $c->branches)));
    ?>
      <tr data-q="<?php echo $e($search); ?>" data-st="<?php echo $e(implode(' ', $tags)); ?>">
        <td><a href="<?php echo base_url('super_admin/company/' . (int) $c->comp_id); ?>"><strong><?php echo $e($c->comp_name); ?></strong></a>
          <div class="muted small"><?php echo $e($c->comp_phone); ?><?php echo $c->comp_status !== 'open' ? ' · <span style="color:#dc2626">imefungwa</span>' : ''; ?></div></td>
        <td><?php echo count($c->branches); ?></td>
        <td><div class="dots">
          <?php foreach ($c->counts as $k => $n): if (!$n) continue; ?>
            <span class="pill <?php echo $k; ?>"><?php echo $n . ' ' . $state_label[$k]; ?></span>
          <?php endforeach; ?>
          <?php if (!$c->branches): ?><span class="muted small">Hakuna tawi</span><?php endif; ?>
        </div></td>
        <td class="num"><?php echo sub_money($c->monthly); ?></td>
        <td><?php if ($c->next_due): $d = sub_days_left($c->next_due); ?>
          <?php echo $fmt_date($c->next_due); ?>
          <div class="small" style="color:<?php echo $d <= 0 ? '#dc2626' : ($d <= SUB_WARN_DAYS ? '#d97706' : '#64748b'); ?>">
            <?php echo $d < 0 ? 'Imepita siku ' . abs($d) : ($d === 0 ? 'Leo' : 'Baada ya siku ' . $d); ?></div>
        <?php else: ?><span class="muted">—</span><?php endif; ?></td>
        <td class="num"><a class="btn sm" href="<?php echo base_url('super_admin/company/' . (int) $c->comp_id); ?>">Simamia</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="muted small" id="none" style="display:none;margin:12px 0 0">Hakuna kampuni inayolingana na utafutaji.</p>
</div>

<div class="card">
  <h2>Malipo ya karibuni</h2>
  <?php if (!$recent): ?><p class="muted">Bado hakuna malipo yaliyorekodiwa.</p><?php else: ?>
  <div class="tbl"><table class="stack">
    <thead><tr><th>Tarehe</th><th>Kampuni</th><th>Matawi</th><th>Miezi</th><th class="num">Kiasi</th><th>Code</th><th>Hali</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $r): $names = array(); foreach (explode(',', $r->blanch_ids) as $id) { $names[] = isset($branch_names[(int) $id]) ? $branch_names[(int) $id] : '#' . (int) $id; } ?>
      <tr>
        <td class="small"><?php echo $e(date('d/m/Y H:i', strtotime($r->created_at))); ?></td>
        <td><a href="<?php echo base_url('super_admin/company/' . (int) $r->comp_id); ?>"><?php echo $e($r->comp_name); ?></a></td>
        <td class="small"><?php echo $e(implode(', ', $names)); ?></td>
        <td><?php echo (int) $r->months; ?></td>
        <td class="num"><?php echo sub_money($r->amount); ?></td>
        <td class="code small"><?php echo $e($r->code); ?></td>
        <td><span class="pill <?php echo $e($r->status); ?>"><?php echo $e($code_label[$r->status]); ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>

<script>
(function () {
  var q = document.getElementById('q'), st = document.getElementById('st');
  function run() {
    var t = q.value.trim().toLowerCase(), s = st.value, shown = 0;
    document.querySelectorAll('#companies tbody tr').forEach(function (tr) {
      var ok = (!t || tr.getAttribute('data-q').indexOf(t) !== -1) && (!s || (' ' + tr.getAttribute('data-st') + ' ').indexOf(' ' + s + ' ') !== -1);
      tr.style.display = ok ? '' : 'none'; if (ok) shown++;
    });
    document.getElementById('none').style.display = shown ? 'none' : '';
  }
  q.addEventListener('input', run); st.addEventListener('change', run);
})();
</script>
