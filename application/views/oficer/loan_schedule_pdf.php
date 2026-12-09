<?php
// mPDF template for the loan schedule (Oficer::loan_schedule_pdf).
$n = function ($v) { return number_format((float) $v); };
$img = function ($path) {
    $path = ltrim((string) $path, '/');
    return ($path !== '' && is_file(FCPATH . $path)) ? FCPATH . $path : '';
};
$logo = ($company && $company->comp_logo) ? $img('assets/img/' . $company->comp_logo) : '';
$photo = $extra ? $img($extra->passport) : '';
$name = $customer ? strtoupper(trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name)) : '';
$days = array(lang('ui_sch_sun'), lang('ui_sch_mon'), lang('ui_sch_tue'), lang('ui_sch_wed'), lang('ui_sch_thu'), lang('ui_sch_fri'), lang('ui_sch_sat'));
$status = array(
    'paid' => array('#166534', lang('ui_sch_paid')),
    'partly' => array('#b45309', lang('ui_sch_partly')),
    'not_paid' => array('#dc2626', lang('ui_sch_not_paid')),
    'upcoming' => array('#c2410c', lang('ui_sch_upcoming')),
);
$cycle_label = array('daily' => lang('ui_sch_daily'), 'weekly' => lang('ui_sch_weekly'), 'monthly' => lang('ui_sch_monthly'), 'days' => sprintf(lang('ui_sch_n_days'), $step));
$cyan = '#0891b2';
$line = '#a5f3fc';
?>
<html><head><style>
body { font-family: dejavusans, sans-serif; font-size: 9.5pt; color: #111827; }
.frame { border: 1.2px solid #22b8cf; border-radius: 10px; padding: 14px 18px; }
.box { border: 1px solid <?php echo $line; ?>; }
.title { color: <?php echo $cyan; ?>; font-size: 17pt; font-weight: bold; }
.comp { font-size: 13pt; font-weight: bold; }
.muted { color: #374151; font-size: 9pt; }
.lbl { color: #155e75; font-size: 8pt; font-weight: bold; }
table.sch { width: 100%; border-collapse: collapse; margin-top: 12px; }
table.sch th { background: <?php echo $cyan; ?>; color: #fff; font-size: 8pt; font-weight: bold; text-align: left; padding: 7px 6px; border: 1px solid <?php echo $line; ?>; }
table.sch td { padding: 7px 6px; border: 1px solid <?php echo $line; ?>; font-size: 9pt; }
table.sch tr.alt td { background: #ecfeff; }
.r { text-align: right; } .c { text-align: center; }
</style></head><body>
<div class="frame">

<table width="100%" cellspacing="0" cellpadding="0"><tr>
    <td width="110" class="box" style="background:#ecfeff;text-align:center;padding:8px;">
        <?php if ($logo): ?><img src="<?php echo $logo; ?>" width="80"><?php else: ?><div style="height:80px"></div><?php endif; ?>
    </td>
    <td style="padding-left:14px;vertical-align:middle">
        <div class="title"><?php echo strtoupper(lang('ui_sch_report_title')); ?></div>
        <div class="comp"><?php echo html_escape($company ? $company->comp_name : ''); ?></div>
        <div class="muted"><?php echo html_escape($company ? $company->adress : ''); ?></div>
        <div class="muted"><?php echo html_escape($company ? $company->comp_phone : ''); ?></div>
        <div class="muted"><?php echo lang('ui_sch_issued'); ?>: <?php echo date('d M Y'); ?></div>
    </td>
</tr></table>

<hr style="color:#9ca3af;margin:14px 0">

<table width="100%" cellspacing="0" cellpadding="0" class="box"><tr>
    <td width="100" style="padding:8px;border-right:1px solid <?php echo $line; ?>">
        <?php if ($photo): ?><img src="<?php echo $photo; ?>" width="85" height="85" style="border:1px solid <?php echo $line; ?>"><?php else: ?><div style="height:85px"></div><?php endif; ?>
    </td>
    <td style="padding:8px 12px;vertical-align:middle">
        <div style="font-size:12pt;font-weight:bold"><?php echo html_escape($name); ?></div>
        <div class="muted"><b><?php echo lang('ui_pd_phone'); ?>:</b> <?php echo html_escape($customer ? $customer->phone_no : ''); ?></div>
        <div class="muted"><b><?php echo lang('ui_sch_branch'); ?>:</b> <?php echo html_escape(($company ? $company->comp_name : '') . ($branch ? ' - ' . $branch->blanch_name : '')); ?></div>
        <div class="muted"><b><?php echo lang('ui_sch_loan_no'); ?>:</b> <?php echo html_escape($loan->loan_code); ?></div>
    </td>
</tr></table>

<table width="100%" cellspacing="0" cellpadding="0" style="margin-top:12px"><tr>
    <td class="box" style="padding:7px 8px" width="25%"><div class="lbl"><?php echo strtoupper(lang('ui_sch_amount')); ?></div><b><?php echo $n($loan->loan_aprove ?: $loan->how_loan); ?></b></td>
    <td class="box" style="padding:7px 8px" width="25%"><div class="lbl"><?php echo strtoupper(lang('ui_sch_start')); ?></div><b><?php echo html_escape($start); ?></b></td>
    <td class="box" style="padding:7px 8px" width="25%"><div class="lbl"><?php echo strtoupper(lang('ui_sch_end')); ?></div><b><?php echo html_escape($end); ?></b></td>
    <td class="box" style="padding:7px 8px" width="25%"><div class="lbl"><?php echo strtoupper(lang('ui_sch_cycle')); ?></div><b><?php echo $cycle_label[$cycle]; ?> / <?php echo (int) $count; ?></b></td>
</tr></table>

<table class="sch">
    <thead><tr>
        <th class="c" width="7%"><?php echo strtoupper(lang('ui_sch_no')); ?>.</th>
        <th width="14%"><?php echo strtoupper(lang('ui_sch_date')); ?></th>
        <th width="11%"><?php echo strtoupper(lang('ui_sch_day')); ?></th>
        <th class="r" width="13%"><?php echo strtoupper(lang('ui_sch_collection')); ?></th>
        <th class="r" width="14%"><?php echo strtoupper(lang('ui_sch_amount_paid')); ?></th>
        <th class="r" width="15%"><?php echo strtoupper(lang('ui_sch_balance')); ?></th>
        <th class="r" width="10%"><?php echo strtoupper(lang('ui_sch_penalty')); ?></th>
        <th width="16%"><?php echo strtoupper(lang('ui_sch_status')); ?></th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $r): $st = $status[$r['status']]; ?>
        <tr<?php echo $i % 2 ? ' class="alt"' : ''; ?>>
            <td class="c"><?php echo (int) $r['no']; ?></td>
            <td><?php echo $r['date']; ?></td>
            <td><?php echo $days[(int) date('w', strtotime($r['date']))]; ?></td>
            <td class="r"><?php echo $n($r['due']); ?></td>
            <td class="r"><?php echo $r['paid'] > 0 ? $n($r['paid']) : '-'; ?></td>
            <td class="r"><?php echo $n($r['balance']); ?></td>
            <td class="r"><?php echo $r['penalty'] > 0 ? $n($r['penalty']) : '-'; ?></td>
            <td style="color:<?php echo $st[0]; ?>;font-weight:bold"><?php echo $st[1]; ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</div>
</body></html>
