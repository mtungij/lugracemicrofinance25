<?php
// Used by pdf_table_download(). $part: 'css' | 'head' | 'rows'.
$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
if ($part === 'css'): ?>
body { font-family: sans-serif; font-size: 9px; }
.title { text-align: center; text-transform: uppercase; }
table.list { border-collapse: collapse; width: 100%; }
table.list th { background-color: #0891b2; color: #ffffff; padding: 4px; border: 1px solid #0891b2; text-align: left; }
table.list td { padding: 3px 4px; border: 1px solid #dddddd; }
table.list tr.total td { font-weight: bold; background-color: #eef6f8; }
<?php elseif ($part === 'head'):
$logo = '';
if (!empty($compdata->comp_logo) && is_file(FCPATH . 'assets/img/' . $compdata->comp_logo)) {
    $logo = FCPATH . 'assets/img/' . $compdata->comp_logo;
} ?>
<table width="100%">
<tr>
<td width="15%"><?php if ($logo): ?><img src="<?php echo $h($logo); ?>" style="width:90px;height:70px;"><?php endif; ?></td>
<td class="title">
  <b style="font-size:14px;"><?php echo $h(@$compdata->comp_name); ?></b><br>
  <?php echo $h(@$compdata->adress); ?><br>
  <b style="font-size:12px;"><?php echo $h($title); ?></b>
</td>
<td width="15%"></td>
</tr>
</table>
<br>
<?php else: ?>
<table class="list" repeat_header="1">
<thead><tr><?php foreach ($headers as $th): ?><th><?php echo $h($th); ?></th><?php endforeach; ?></tr></thead>
<tbody>
<?php foreach ($chunk as $row): $row = array_values($row); ?>
<tr<?php echo (isset($row[0]) && $row[0] === 'TOTAL') ? ' class="total"' : ''; ?>><?php foreach ($row as $v): ?><td><?php echo $h(is_float($v) || is_int($v) ? number_format($v) : $v); ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif;
