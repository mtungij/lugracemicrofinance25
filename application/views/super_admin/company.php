<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$new_code = null;
foreach ($codes as $c) { if ((int) $c->code_id === $new_code_id) { $new_code = $c; } }
$names_of = function ($csv) use ($branch_names) {
    $out = array();
    foreach (explode(',', $csv) as $id) { $out[] = isset($branch_names[(int) $id]) ? $branch_names[(int) $id] : '#' . (int) $id; }
    return implode(', ', $out);
};
$paid_total = 0; foreach ($codes as $c) { if ($c->status === 'used') { $paid_total += $c->amount; } }
$monthly = 0; foreach ($branches as $b) { if ($b->enforce) { $monthly += $b->monthly_fee; } }
?>
<p class="small" style="margin:0 0 8px"><a href="<?php echo base_url('super_admin/index'); ?>">← Makampuni yote</a></p>
<h1><?php echo $e($company->comp_name); ?></h1>
<p class="lead"><?php echo $e($company->comp_phone); ?> · Matawi <?php echo count($branches); ?> · Ada kwa mwezi <strong><?php echo sub_money($monthly); ?></strong> · Jumla iliyolipwa <strong><?php echo sub_money($paid_total); ?></strong></p>

<?php if ($new_code):
  $msg = "Habari " . $company->comp_name . ",\n"
       . "Malipo yako ya TZS " . sub_money($new_code->amount) . " yamepokelewa.\n"
       . "Activation code: " . $new_code->code . "\n"
       . "Matawi: " . $names_of($new_code->blanch_ids) . " (miezi " . (int) $new_code->months . ")\n"
       . ($new_code->status === 'pending'
           ? "Ingia kwenye Mikoposoft, fungua \"Weka code\" kisha weka code hii. Code inaisha " . date('d/m/Y', strtotime($new_code->expires_at)) . "."
           : "Mfumo umeshawashwa, huhitaji kuweka code.");
?>
<div class="card" id="newcode" style="border-color:#67e8f9;background:#f0fdff">
  <h2>Code mpya</h2>
  <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:12px">
    <span class="code" id="newCode" style="font-size:1.6rem"><?php echo $e($new_code->code); ?></span>
    <button type="button" class="btn sm ghost" data-copy="newCode">Nakili code</button>
    <span class="pill <?php echo $e($new_code->status); ?>"><?php echo $e($code_label[$new_code->status]); ?></span>
  </div>
  <label class="f" for="newMsg">Ujumbe wa kumtumia mteja</label>
  <textarea id="newMsg" rows="5" style="height:auto;padding:10px" readonly><?php echo $e($msg); ?></textarea>
  <div style="margin-top:10px"><button type="button" class="btn sm" data-copy="newMsg">Nakili ujumbe</button></div>
</div>
<?php endif; ?>

<form class="card" id="branches" method="post" action="<?php echo base_url('super_admin/save_branches/' . (int) $company->comp_id); ?>">
  <input type="hidden" name="token" value="<?php echo $e($token); ?>">
  <h2>Matawi, ada na tarehe za malipo</h2>
  <?php if (!$branches): ?><p class="muted">Kampuni hii haina tawi bado.</p><?php else: ?>
  <div class="toolbar">
    <input type="number" id="allFee" min="0" step="1" placeholder="Ada kwa matawi yote">
    <button type="button" class="btn sm ghost" id="allFeeBtn">Weka ada kwa yote</button>
    <input type="date" id="allDue">
    <button type="button" class="btn sm ghost" id="allDueBtn">Weka tarehe kwa yote</button>
  </div>
  <div class="tbl"><table class="stack edit">
    <thead><tr><th>Tawi</th><th>Ada kwa mwezi</th><th>Tarehe ya malipo</th><th>Zima likifika</th><th>Hali</th><th>Maelezo</th></tr></thead>
    <tbody>
    <?php foreach ($branches as $b): $id = (int) $b->blanch_id; ?>
      <tr>
        <td><strong><?php echo $e($b->blanch_name); ?></strong></td>
        <td style="min-width:130px"><input type="number" min="0" step="1" name="fee[<?php echo $id; ?>]" class="fee" value="<?php echo $b->monthly_fee ? $e(0 + $b->monthly_fee) : ''; ?>" placeholder="0"></td>
        <td style="min-width:150px"><input type="date" name="due[<?php echo $id; ?>]" class="due" value="<?php echo $e($b->due_date); ?>"></td>
        <td style="text-align:center"><input type="checkbox" name="enforce[<?php echo $id; ?>]" value="1" <?php echo ($b->enforce || !$b->has_sub) ? 'checked' : ''; ?> style="width:18px;height:18px"></td>
        <td><span class="pill <?php echo $e($b->state); ?>"><?php echo $e($state_label[$b->state]); ?></span>
          <?php if ($b->due_date && $b->enforce): ?><div class="small muted"><?php echo $b->days_left > 0 ? 'Siku ' . $b->days_left . ' zimebaki' : ($b->days_left === 0 ? 'Imezimwa leo' : 'Imezimwa siku ' . abs($b->days_left)); ?></div><?php endif; ?></td>
        <td style="min-width:160px"><input type="text" name="note[<?php echo $id; ?>]" maxlength="255" value="<?php echo $e($b->note); ?>"></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="muted small">"Zima likifika": tawi litazimwa siku ya tarehe ya malipo. Ukiondoa alama, tawi halitazimwa kamwe.</p>
  <button class="btn" type="submit">Hifadhi mabadiliko</button>
  <?php endif; ?>
</form>

<?php if ($branches): ?>
<form class="card" id="codes" method="post" action="<?php echo base_url('super_admin/create_code/' . (int) $company->comp_id); ?>">
  <input type="hidden" name="token" value="<?php echo $e($token); ?>">
  <h2>Rekodi malipo na tengeneza activation code</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px">
    <div>
      <label class="f">Matawi yaliyolipiwa</label>
      <div class="tbl" style="max-height:260px;overflow:auto">
        <table><tbody>
        <tr><td colspan="3"><label style="display:flex;gap:8px;align-items:center;font-weight:600"><input type="checkbox" id="pickAll"> Chagua yote</label></td></tr>
        <?php foreach ($branches as $b): ?>
          <tr>
            <td style="width:28px"><input type="checkbox" class="pick" name="blanch_ids[]" value="<?php echo (int) $b->blanch_id; ?>" data-fee="<?php echo $e(0 + $b->monthly_fee); ?>" data-due="<?php echo $e($b->due_date); ?>" <?php echo $b->state === 'expired' || $b->state === 'due_soon' ? 'checked' : ''; ?>></td>
            <td><?php echo $e($b->blanch_name); ?><div class="small muted">Sasa: <?php echo $fmt_date($b->due_date); ?> → <span class="newdue" style="color:#047857;font-weight:600"></span></div></td>
            <td class="num small"><?php echo sub_money($b->monthly_fee); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody></table>
      </div>
    </div>
    <div>
      <label class="f" for="months">Miezi</label>
      <select name="months" id="months">
        <?php foreach (array(1, 2, 3, 4, 5, 6, 9, 12, 18, 24) as $m): ?><option value="<?php echo $m; ?>"><?php echo $m; ?> <?php echo $m === 1 ? 'mwezi' : 'miezi'; ?></option><?php endforeach; ?>
      </select>
      <label class="f" for="amount" style="margin-top:12px">Kiasi kilicholipwa (TZS)</label>
      <input type="number" min="0" step="1" name="amount" id="amount" required>
      <div class="small muted" id="amountHint" style="margin-top:4px"></div>
      <label class="f" for="expires_days" style="margin-top:12px">Code itumike ndani ya siku</label>
      <input type="number" min="1" max="90" name="expires_days" id="expires_days" value="7">
      <label class="f" for="note" style="margin-top:12px">Maelezo (mf. namba ya muamala)</label>
      <input type="text" name="note" id="note" maxlength="255">
      <label style="display:flex;gap:8px;align-items:flex-start;margin:14px 0 4px;font-size:.88rem">
        <input type="checkbox" name="apply_now" value="1" style="margin-top:4px">
        <span>Washa matawi sasa hivi <span class="muted">(mteja hatahitaji kuweka code)</span></span></label>
      <button class="btn" type="submit" style="margin-top:10px;width:100%">Rekodi malipo</button>
    </div>
  </div>
  <p class="muted small" style="margin:12px 0 0">Tarehe mpya inahesabiwa kuanzia tarehe ya sasa ya malipo. Kama imeshapita, inahesabiwa kuanzia siku code inapowekwa.</p>
</form>
<?php endif; ?>

<div class="card">
  <h2>Historia ya malipo na code</h2>
  <?php if (!$codes): ?><p class="muted">Bado hakuna malipo.</p><?php else: ?>
  <div class="tbl"><table class="stack">
    <thead><tr><th>Imetengenezwa</th><th>Code</th><th>Matawi</th><th>Miezi</th><th class="num">Kiasi</th><th>Hali</th><th>Maelezo</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($codes as $c): ?>
      <tr<?php echo (int) $c->code_id === $new_code_id ? ' style="background:#f0fdff"' : ''; ?>>
        <td class="small"><?php echo $e(date('d/m/Y H:i', strtotime($c->created_at))); ?></td>
        <td style="white-space:nowrap"><span class="code small"><?php echo $e($c->code); ?></span>
          <button type="button" class="copy-ic" data-copy-text="<?php echo $e($c->code); ?>" title="Nakili code" aria-label="Nakili code <?php echo $e($c->code); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg></button></td>
        <td class="small"><?php echo $e($names_of($c->blanch_ids)); ?></td>
        <td><?php echo (int) $c->months; ?></td>
        <td class="num"><?php echo sub_money($c->amount); ?></td>
        <td><span class="pill <?php echo $e($c->status); ?>"><?php echo $e($code_label[$c->status]); ?></span>
          <div class="small muted"><?php
            if ($c->status === 'used') { echo $e(date('d/m/Y H:i', strtotime($c->used_at)) . ' · ' . $c->used_by); }
            elseif ($c->status === 'pending') { echo $c->expires_at < date('Y-m-d H:i:s') ? 'Muda wake umeisha' : 'Inaisha ' . $e(date('d/m/Y', strtotime($c->expires_at))); }
          ?></div></td>
        <td class="small"><?php echo $e($c->note); ?></td>
        <td class="num"><?php if ($c->status === 'pending'): ?>
          <form method="post" action="<?php echo base_url('super_admin/cancel_code/' . (int) $c->code_id); ?>" data-confirm="Futa code <?php echo $e($c->code); ?>? Mteja hataweza kuitumia tena.">
            <input type="hidden" name="token" value="<?php echo $e($token); ?>">
            <button class="btn sm red" type="submit">Futa</button>
          </form>
        <?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>

<script>
(function () {
  var fb = document.getElementById('allFeeBtn');
  if (fb) {
    fb.onclick = function () { var v = document.getElementById('allFee').value; if (v === '') return; document.querySelectorAll('input.fee').forEach(function (i) { i.value = v; }); };
    document.getElementById('allDueBtn').onclick = function () { var v = document.getElementById('allDue').value; if (!v) return; document.querySelectorAll('input.due').forEach(function (i) { i.value = v; }); };
  }
  var months = document.getElementById('months'); if (!months) return;
  var amount = document.getElementById('amount'), hint = document.getElementById('amountHint'), touched = false;
  var today = '<?php echo date('Y-m-d'); ?>';
  amount.addEventListener('input', function () { touched = true; });
  function extend(due, m) {
    var base = (due && due > today) ? due : today, p = base.split('-'), y = +p[0], mo = +p[1] - 1 + m, d = +p[2];
    y += Math.floor(mo / 12); mo = mo % 12;
    var last = new Date(y, mo + 1, 0).getDate(), dd = Math.min(d, last);
    return ('0' + dd).slice(-2) + '/' + ('0' + (mo + 1)).slice(-2) + '/' + y;
  }
  function calc() {
    var m = +months.value, sum = 0;
    document.querySelectorAll('input.pick').forEach(function (c) {
      var nd = c.closest('tr').querySelector('.newdue');
      if (c.checked) { sum += (+c.getAttribute('data-fee') || 0) * m; nd.textContent = extend(c.getAttribute('data-due'), m); }
      else { nd.textContent = ''; }
    });
    hint.textContent = 'Kiasi kinachotarajiwa: ' + sum.toLocaleString('en-US');
    if (!touched) amount.value = sum || '';
  }
  document.getElementById('pickAll').addEventListener('change', function () { var on = this.checked; document.querySelectorAll('input.pick').forEach(function (c) { c.checked = on; }); calc(); });
  document.querySelectorAll('input.pick').forEach(function (c) { c.addEventListener('change', calc); });
  months.addEventListener('change', calc);
  calc();
})();
</script>
