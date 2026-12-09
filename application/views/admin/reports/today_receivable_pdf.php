<?php
// mPDF template: installments due today and not paid yet (report_today_receivable()).
$n = function ($v) { return number_format((float) $v); };
if (empty($report_title)) { $report_title = lang('ui_rp_recv_title'); }
?>
<?php include __DIR__ . '/_pdf_head.php'; ?>

<table width="100%" cellspacing="6" class="kpi" style="margin-top:8px"><tr>
    <td><div class="l"><?php echo lang('ui_rp_recv_due'); ?></div><div class="v" style="color:#b91c1c"><?php echo $n($totals['due']); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_recv_count'); ?></div><div class="v"><?php echo (int) $totals['count']; ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_recv_loans'); ?></div><div class="v"><?php echo $n($totals['loans']); ?></div></td>
    <td><div class="l"><?php echo lang('ui_rp_officers'); ?></div><div class="v"><?php echo count($officers); ?></div></td>
</tr></table>

<table class="t">
    <thead><tr>
        <th width="3%">#</th>
        <th><?php echo lang('ui_rp_customer'); ?></th>
        <th><?php echo lang('ui_pd_phone'); ?></th>
        <th class="r"><?php echo lang('ui_rp_loan_amount'); ?></th>
        <th><?php echo lang('ui_rp_cycle'); ?></th>
        <th class="r"><?php echo lang('ui_rp_installment'); ?></th>
        <th><?php echo lang('ui_rp_officer'); ?></th>
        <th class="c"><?php echo lang('ui_rp_date'); ?></th>
    </tr></thead>
    <tbody>
    <?php if (!$branches): ?>
        <tr><td colspan="8" class="c" style="padding:18px;color:#6b7280"><?php echo lang('ui_rp_recv_none'); ?></td></tr>
    <?php endif; ?>
    <?php foreach ($branches as $b): ?>
        <tr class="off"><td colspan="8"><?php echo html_escape(strtoupper($b['name'])); ?> <span style="font-weight:normal">(<?php echo count($b['rows']); ?>)</span></td></tr>
        <?php foreach ($b['rows'] as $i => $r): ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>>
            <td class="c"><?php echo $i + 1; ?></td>
            <td><?php echo html_escape($r->customer); ?></td>
            <td><?php echo html_escape($r->phone_no); ?></td>
            <td class="r"><?php echo $n($r->loan_int); ?></td>
            <td><?php echo report_cycle_label($r->day); ?></td>
            <td class="r"><?php echo $n($r->restration); ?></td>
            <td><?php echo html_escape($r->officer); ?></td>
            <td class="c"><?php echo date('d/m/Y', strtotime($r->date_show)); ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="sub">
            <td colspan="5"><?php echo lang('ui_rp_branch_total'); ?></td>
            <td class="r"><?php echo $n($b['due']); ?></td><td colspan="2"></td>
        </tr>
    <?php endforeach; ?>
    <?php if (count($branches) > 1): ?>
        <tr class="off">
            <td colspan="5"><?php echo lang('ui_rp_grand_total'); ?></td>
            <td class="r"><?php echo $n($totals['due']); ?></td><td colspan="2"></td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<?php if ($officers): ?>
<div class="sec"><?php echo lang('ui_rp_by_officer'); ?></div>
<table class="t" style="width:60%">
    <thead><tr>
        <th><?php echo lang('ui_rp_officer'); ?></th>
        <?php if (!$branch): ?><th><?php echo lang('ui_sch_branch'); ?></th><?php endif; ?>
        <th class="c"><?php echo lang('ui_rp_recv_count'); ?></th>
        <th class="r"><?php echo lang('ui_rp_recv_due'); ?></th>
    </tr></thead>
    <tbody>
    <?php foreach ($officers as $i => $o): ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>>
            <td><?php echo html_escape($o['name']); ?></td>
            <?php if (!$branch): ?><td><?php echo html_escape($o['branch']); ?></td><?php endif; ?>
            <td class="c"><?php echo (int) $o['count']; ?></td>
            <td class="r"><?php echo $n($o['due']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

</body></html>
