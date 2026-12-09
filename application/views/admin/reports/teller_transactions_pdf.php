<?php
// mPDF template: staff transactions for one day (report_teller_transactions()).
$n = function ($v) { return number_format((float) $v); };
$report_title = lang('ui_rp_teller_title');
?>
<?php include __DIR__ . '/_pdf_head.php'; ?>

<table width="100%" cellspacing="6" class="kpi" style="margin-top:8px"><tr>
    <td><div class="l"><?php echo lang('ui_rp_received'); ?></div><div class="v" style="color:#166534"><?php echo $n($totals['received']); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_withdrawn'); ?></div><div class="v" style="color:#b91c1c"><?php echo $n($totals['withdrawn']); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_net'); ?></div><div class="v"><?php echo $n($totals['received'] - $totals['withdrawn']); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_officers'); ?></div><div class="v"><?php echo count($officers); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_customers'); ?></div><div class="v"><?php echo (int) $totals['customers']; ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_transactions'); ?></div><div class="v"><?php echo (int) $totals['count']; ?></div></td>
</tr></table>

<table class="t">
    <thead><tr>
        <th width="3%">#</th>
        <th><?php echo lang('ui_rp_customer'); ?></th>
        <th><?php echo lang('ui_pd_phone'); ?></th>
        <th><?php echo lang('ui_rp_cycle'); ?></th>
        <th class="r"><?php echo lang('ui_rp_installment'); ?></th>
        <th class="r"><?php echo lang('ui_rp_received'); ?></th>
        <th><?php echo lang('ui_rp_account'); ?></th>
        <th class="r"><?php echo lang('ui_rp_withdrawn'); ?></th>
        <th><?php echo lang('ui_rp_account'); ?></th>
        <th class="c"><?php echo lang('ui_rp_time'); ?></th>
    </tr></thead>
    <tbody>
    <?php if (!$officers): ?>
        <tr><td colspan="10" class="c" style="padding:18px;color:#6b7280"><?php echo lang('ui_rp_none'); ?></td></tr>
    <?php endif; ?>
    <?php foreach ($officers as $o): ?>
        <tr class="off"><td colspan="10"><?php echo html_escape(strtoupper($o['name'])); ?><?php if (!$branch && $o['branch']): ?> &nbsp;·&nbsp; <span style="font-weight:normal"><?php echo html_escape($o['branch']); ?></span><?php endif; ?></td></tr>
        <?php foreach ($o['rows'] as $i => $r): ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>>
            <td class="c"><?php echo $i + 1; ?></td>
            <td><?php echo html_escape($r->customer); ?><?php if ($r->group_name): ?> <span style="color:#6b7280">(<?php echo html_escape($r->group_name); ?>)</span><?php endif; ?></td>
            <td><?php echo html_escape($r->phone_no); ?></td>
            <td><?php echo report_cycle_label($r->day); ?></td>
            <td class="r"><?php echo $n($r->restration); ?></td>
            <td class="r"><?php echo (float) $r->depost ? $n($r->depost) : '-'; ?></td>
            <td><?php echo (float) $r->depost ? html_escape($r->dep_account) : ''; ?></td>
            <td class="r"><?php echo (float) $r->withdraw ? $n($r->withdraw) : '-'; ?></td>
            <td><?php echo (float) $r->withdraw ? html_escape($r->wd_account) : ''; ?></td>
            <td class="c"><?php echo $r->time_rec ? date('H:i', strtotime($r->time_rec)) : ''; ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="sub">
            <td colspan="5"><?php echo lang('ui_rp_officer_total'); ?></td>
            <td class="r"><?php echo $n($o['received']); ?></td><td></td>
            <td class="r"><?php echo $n($o['withdrawn']); ?></td><td colspan="2"></td>
        </tr>
    <?php endforeach; ?>
    <?php if ($officers): ?>
        <tr class="off">
            <td colspan="5"><?php echo lang('ui_rp_grand_total'); ?></td>
            <td class="r"><?php echo $n($totals['received']); ?></td><td></td>
            <td class="r"><?php echo $n($totals['withdrawn']); ?></td><td colspan="2"></td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<?php if ($accounts): ?>
<div class="sec"><?php echo lang('ui_rp_by_account'); ?></div>
<table class="t" style="width:60%">
    <thead><tr>
        <th><?php echo lang('ui_rp_account'); ?></th>
        <th class="c"><?php echo lang('ui_rp_transactions'); ?></th>
        <th class="r"><?php echo lang('ui_rp_received'); ?></th>
        <th class="r"><?php echo lang('ui_rp_withdrawn'); ?></th>
    </tr></thead>
    <tbody>
    <?php $i = 0; foreach ($accounts as $name => $a): ?>
        <tr<?php echo $i++ % 2 ? ' class="alt"' : ''; ?>>
            <td><?php echo html_escape($name); ?></td>
            <td class="c"><?php echo (int) $a['count']; ?></td>
            <td class="r"><?php echo $n($a['received']); ?></td>
            <td class="r"><?php echo $n($a['withdrawn']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

</body></html>
