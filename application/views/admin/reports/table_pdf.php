<?php
// Generic mPDF report: KPI boxes + one table grouped by branch + optional
// summary table. Built by report_table_pdf() in helpers/report_helper.php.
//   $report_title, $period (text under the title, optional)
//   $kpis    = [[label, value, colour|null], ...]
//   $columns = [[label, 'l'|'r'|'c'], ...]
//   $groups  = [['title' => ..., 'rows' => [[cell, ...], ...], 'total' => [cell|null, ...]|null], ...]
//   $grand   = [cell|null, ...]|null  (shown when there is more than one group)
//   $summary = ['title' => ..., 'columns' => [...], 'rows' => [[...], ...]]|null
//   $empty   = text when there are no rows
// Cells are plain text (escaped here).
$e = function ($v) { return html_escape((string) $v); };
$cls = array('l' => '', 'r' => ' class="r"', 'c' => ' class="c"');
$ncol = count($columns) + 1;
$total_row = function ($label, $cells, $class) use ($columns, $cls, $e) {
    // Put the label in the leading run of empty cells.
    $lead = 0;
    while ($lead < count($cells) && ($cells[$lead] === null || $cells[$lead] === '')) { $lead++; }
    $html = '<tr class="' . $class . '"><td colspan="' . ($lead + 1) . '">' . $e($label) . '</td>';
    for ($i = $lead; $i < count($columns); $i++) {
        $html .= '<td' . $cls[$columns[$i][1]] . '>' . $e(isset($cells[$i]) ? $cells[$i] : '') . '</td>';
    }
    return $html . '</tr>';
};
?>
<?php include __DIR__ . '/_pdf_head.php'; ?>

<?php if (!empty($period)): ?><div class="muted" style="margin-top:4px"><b><?php echo $e($period); ?></b></div><?php endif; ?>

<?php if (!empty($kpis)): ?>
<table width="100%" cellspacing="6" class="kpi" style="margin-top:6px"><tr>
    <?php foreach ($kpis as $k): ?>
    <td><div class="l"><?php echo $e($k[0]); ?></div><div class="v"<?php echo !empty($k[2]) ? ' style="color:' . $k[2] . '"' : ''; ?>><?php echo $e($k[1]); ?></div></td>
    <?php endforeach; ?>
</tr></table>
<?php endif; ?>

<table class="t">
    <thead><tr>
        <th width="3%">#</th>
        <?php foreach ($columns as $c): ?><th<?php echo $cls[$c[1]]; ?>><?php echo $e($c[0]); ?></th><?php endforeach; ?>
    </tr></thead>
    <tbody>
    <?php if (!$groups): ?>
        <tr><td colspan="<?php echo $ncol; ?>" class="c" style="padding:18px;color:#6b7280"><?php echo $e($empty); ?></td></tr>
    <?php endif; ?>
    <?php foreach ($groups as $g): ?>
        <?php if ($g['title'] !== null): ?>
        <tr class="off"><td colspan="<?php echo $ncol; ?>"><?php echo $e(strtoupper($g['title'])); ?> <span style="font-weight:normal">(<?php echo count($g['rows']); ?>)</span></td></tr>
        <?php endif; ?>
        <?php foreach ($g['rows'] as $i => $row): ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>>
            <td class="c"><?php echo $i + 1; ?></td>
            <?php foreach ($columns as $ci => $c): ?><td<?php echo $cls[$c[1]]; ?>><?php echo $e(isset($row[$ci]) ? $row[$ci] : ''); ?></td><?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
        <?php if (!empty($g['total'])) { echo $total_row(isset($g['total_label']) ? $g['total_label'] : lang('ui_rp_branch_total'), $g['total'], $g['title'] === null ? 'off' : 'sub'); } ?>
    <?php endforeach; ?>
    <?php if (!empty($grand) && count($groups) > 1) { echo $total_row(lang('ui_rp_grand_total'), $grand, 'off'); } ?>
    </tbody>
</table>

<?php if (!empty($summary['rows'])): ?>
<div class="sec"><?php echo $e($summary['title']); ?></div>
<table class="t" style="width:60%">
    <thead><tr><?php foreach ($summary['columns'] as $c): ?><th<?php echo $cls[$c[1]]; ?>><?php echo $e($c[0]); ?></th><?php endforeach; ?></tr></thead>
    <tbody>
    <?php foreach ($summary['rows'] as $i => $row): ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>><?php foreach ($summary['columns'] as $ci => $c): ?><td<?php echo $cls[$c[1]]; ?>><?php echo $e($row[$ci]); ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

</body></html>
