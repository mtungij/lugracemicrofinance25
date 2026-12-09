<?php
// Shared top of every report PDF: styles + company header.
// Needs $company, $branch, $date, $report_title.
$logo = ($company && $company->comp_logo && is_file(FCPATH . 'assets/img/' . $company->comp_logo)) ? FCPATH . 'assets/img/' . $company->comp_logo : '';
$cyan = '#0891b2';
$line = '#a5f3fc';
?>
<html><head><style>
body { font-family: dejavusans, sans-serif; font-size: 8.5pt; color: #111827; }
.title { color: <?php echo $cyan; ?>; font-size: 16pt; font-weight: bold; }
.comp { font-size: 12pt; font-weight: bold; }
.muted { color: #374151; font-size: 8.5pt; }
.kpi td { border: 1px solid <?php echo $line; ?>; padding: 7px 10px; background: #ecfeff; }
.kpi .l { color: #155e75; font-size: 7.5pt; font-weight: bold; }
.kpi .v { font-size: 12pt; font-weight: bold; }
table.t { width: 100%; border-collapse: collapse; margin-top: 10px; }
table.t th { background: <?php echo $cyan; ?>; color: #fff; font-size: 7.5pt; font-weight: bold; text-align: left; padding: 6px 5px; border: 1px solid <?php echo $line; ?>; }
table.t td { padding: 5px; border: 1px solid <?php echo $line; ?>; }
table.t tr.off td { background: #cffafe; font-weight: bold; color: #155e75; font-size: 9pt; }
table.t tr.sub td { background: #f0fdf4; font-weight: bold; color: #166534; }
table.t tr.alt td { background: #f8fafc; }
.r { text-align: right; } .c { text-align: center; }
.sec { color: <?php echo $cyan; ?>; font-size: 11pt; font-weight: bold; margin-top: 16px; }
</style></head><body>

<table width="100%" cellspacing="0" cellpadding="0"><tr>
    <?php if ($logo): ?><td width="80" style="vertical-align:middle"><img src="<?php echo $logo; ?>" width="70"></td><?php endif; ?>
    <td style="vertical-align:middle">
        <div class="title"><?php echo strtoupper($report_title); ?></div>
        <div class="comp"><?php echo html_escape($company ? $company->comp_name : ''); ?></div>
        <div class="muted"><?php echo html_escape(trim(($company ? $company->adress : '') . ' · ' . ($company ? $company->comp_phone : ''), ' ·')); ?></div>
    </td>
    <td style="text-align:right;vertical-align:middle" class="muted">
        <b><?php echo lang('ui_rp_date'); ?>:</b> <?php echo date('d/m/Y', strtotime($date)); ?><br>
        <b><?php echo lang('ui_sch_branch'); ?>:</b> <?php echo html_escape($branch ? $branch->blanch_name : lang('ui_nt_all_branches')); ?><br>
        <b><?php echo lang('ui_rp_printed'); ?>:</b> <?php echo date('d/m/Y H:i'); ?>
    </td>
</tr></table>
