<?php
// Shared by the officer (oficer/loan_schedule) and the admin (admin/customer_loan_schedule,
// which passes $pd_ctrl = 'admin'): each gets its own header, menu and links.
$pd_ctrl = (isset($pd_ctrl) && $pd_ctrl === 'admin') ? 'admin' : 'oficer';
$sch_pdf_url = $pd_ctrl === 'admin' ? 'admin/customer_loan_schedule_pdf/' : 'oficer/loan_schedule_pdf/';
$sch_incs = APPPATH . 'views/' . $pd_ctrl . '/incs/';
include $sch_incs . 'header.php';
include $sch_incs . 'nav.php';
include $sch_incs . 'side.php';
?>
<?php
$n = function ($v) { return number_format((float) $v); };
$cycle_label = array('daily' => lang('ui_sch_daily'), 'weekly' => lang('ui_sch_weekly'), 'monthly' => lang('ui_sch_monthly'), 'days' => sprintf(lang('ui_sch_n_days'), $step));
$pending = max(0, $count - $paid_count);
$pen_due = max(0, $pen_total - $pen_paid);
$name = $customer ? trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name) : '';
$status_label = array(
    'paid' => array('ls-paid', lang('ui_sch_paid')),
    'partly' => array('ls-partly', lang('ui_sch_partly')),
    'not_paid' => array('ls-notpaid', lang('ui_sch_not_paid')),
    'upcoming' => array('ls-upcoming', lang('ui_sch_upcoming')),
);
$days = array(lang('ui_sch_sun'), lang('ui_sch_mon'), lang('ui_sch_tue'), lang('ui_sch_wed'), lang('ui_sch_thu'), lang('ui_sch_fri'), lang('ui_sch_sat'));
?>
<style>
.ls-wrap { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); overflow: hidden; margin-top: 10px; }
.ls-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; padding: 26px 30px; background: var(--surface-2, #f9fafb); border-bottom: 1px solid var(--border, #e5e7eb); }
.ls-kicker { color: var(--primary-600, #0891b2); font-size: .75rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; }
.ls-code { font-size: 1.9rem; font-weight: 800; color: var(--text, #111827); margin: 4px 0; letter-spacing: .5px; }
.ls-sub { color: var(--muted, #4b5563); }
.ls-body { padding: 26px 30px; }
.ls-grid { display: grid; gap: 18px; margin-bottom: 18px; }
.ls-grid.g4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.ls-grid.g3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
@media (max-width: 991px) { .ls-grid.g4, .ls-grid.g3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 575px) { .ls-grid.g4, .ls-grid.g3 { grid-template-columns: 1fr; } .ls-code { font-size: 1.4rem; } }
.ls-box { border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 18px 20px; background: var(--surface, #fff); }
.ls-box small { display: block; font-size: .72rem; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--muted, #4b5563); margin-bottom: 10px; }
.ls-box b { font-size: 1.35rem; font-weight: 800; color: var(--text, #111827); }
.ls-box.cyan { background: #ecfeff; border-color: #a5f3fc; } .ls-box.cyan small { color: #0e7490; } .ls-box.cyan b { color: #155e75; font-size: 1.8rem; }
.ls-box.green { border-color: #bbf7d0; } .ls-box.green small, .ls-box.green b { color: #047857; }
.ls-box.amber { border-color: #fde68a; } .ls-box.amber small, .ls-box.amber b { color: #b45309; }
.ls-box.red small, .ls-box.red b { color: #dc2626; }
.ls-grid.g3 .ls-box b { font-size: 1.6rem; }
html[data-theme="dark"] .ls-box.cyan { background: rgba(8,145,178,.15); border-color: rgba(8,145,178,.4); }
html[data-theme="dark"] .ls-box.cyan b, html[data-theme="dark"] .ls-box.cyan small { color: #67e8f9; }
.ls-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid var(--border, #e5e7eb); border-radius: 12px; overflow: hidden; }
.ls-table th { background: #0aa5c2; color: #fff; font-size: .75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 14px 18px; white-space: nowrap; }
.ls-table td { padding: 14px 18px; border-top: 1px solid var(--border, #e5e7eb); color: var(--text, #111827); white-space: nowrap; }
.ls-table td.num { font-weight: 600; }
.ls-table td.paid { color: #059669; font-weight: 600; }
.ls-table td.pen { color: #ea580c; font-weight: 600; }
.ls-table td.dash { color: #ea580c; }
.ls-table tr.today td { background: rgba(8,145,178,.06); }
.ls-badge { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: .8rem; font-weight: 700; }
.ls-paid { background: #dcfce7; color: #047857; }
.ls-partly { background: #fef3c7; color: #b45309; }
.ls-notpaid { background: #fee2e2; color: #dc2626; }
.ls-upcoming { background: #fef9c3; color: #a16207; }
@media print {
    #left-sidebar, .navbar-fecebook, .navbar, .ls-actions, .page-loader-wrapper { display: none !important; }
    #main-content { width: 100% !important; margin: 0 !important; padding: 0 !important; }
    .ls-wrap { box-shadow: none; border: 0; }
    .ls-table th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>

<div id="main-content">
    <div class="container-fluid">
        <div class="ls-wrap">
            <div class="ls-head">
                <div>
                    <div class="ls-kicker"><?php echo lang('ui_sch_title'); ?></div>
                    <div class="ls-code"><?php echo html_escape($loan->loan_code); ?></div>
                    <div class="ls-sub">
                        <?php if ($name !== ''): ?><?php echo html_escape($name); ?> &middot; <?php endif; ?>
                        <?php echo lang('ui_sch_amount'); ?>: <?php echo $n($loan->loan_aprove ?: $loan->how_loan); ?>
                    </div>
                </div>
                <div class="ls-actions">
                    <a href="<?php echo base_url($pd_ctrl . '/data_with_depost/' . (int) $loan->customer_id); ?>" class="btn btn-outline-secondary"><?php echo lang('ui_sch_back'); ?></a>
                    <button type="button" class="btn btn-outline-primary" onclick="window.print()"><?php echo lang('ui_sch_print'); ?></button>
                    <a href="<?php echo base_url($sch_pdf_url . (int) $loan->loan_id); ?>" class="btn btn-primary"><?php echo lang('ui_sch_download'); ?></a>
                </div>
            </div>

            <div class="ls-body">
                <div class="ls-grid g4">
                    <div class="ls-box"><small><?php echo lang('ui_sch_start'); ?></small><b><?php echo html_escape($start); ?></b></div>
                    <div class="ls-box"><small><?php echo lang('ui_sch_end'); ?></small><b><?php echo html_escape($end); ?></b></div>
                    <div class="ls-box"><small><?php echo lang('ui_sch_cycle'); ?></small><b><?php echo $cycle_label[$cycle]; ?></b></div>
                    <div class="ls-box"><small><?php echo lang('ui_sch_sessions'); ?></small><b><?php echo (int) $count; ?></b></div>
                </div>
                <div class="ls-grid g3">
                    <div class="ls-box cyan"><small><?php echo lang('ui_sch_total'); ?></small><b><?php echo $n($total); ?></b></div>
                    <div class="ls-box green"><small><?php echo lang('ui_sch_paid_dates'); ?></small><b><?php echo (int) $paid_count; ?></b></div>
                    <div class="ls-box amber"><small><?php echo lang('ui_sch_pending'); ?></small><b><?php echo (int) $pending; ?></b></div>
                </div>
                <div class="ls-grid g3">
                    <div class="ls-box red"><small style="color:#ea580c"><?php echo lang('ui_sch_pen_charged'); ?></small><b style="color:#ea580c"><?php echo $n($pen_total); ?></b></div>
                    <div class="ls-box green"><small><?php echo lang('ui_sch_pen_paid'); ?></small><b><?php echo $n($pen_paid); ?></b></div>
                    <div class="ls-box red"><small><?php echo lang('ui_sch_pen_due'); ?></small><b><?php echo $n($pen_due); ?></b></div>
                </div>

                <div class="table-responsive">
                    <table class="ls-table">
                        <thead><tr>
                            <th><?php echo lang('ui_sch_no'); ?></th>
                            <th><?php echo lang('ui_sch_date'); ?></th>
                            <th><?php echo lang('ui_sch_day'); ?></th>
                            <th><?php echo lang('ui_sch_collection'); ?></th>
                            <th><?php echo lang('ui_sch_amount_paid'); ?></th>
                            <th><?php echo lang('ui_sch_balance'); ?></th>
                            <th><?php echo lang('ui_sch_penalty'); ?></th>
                            <th><?php echo lang('ui_sch_status'); ?></th>
                        </tr></thead>
                        <tbody>
                        <?php $today = date('Y-m-d'); foreach ($rows as $r): $st = $status_label[$r['status']]; ?>
                            <tr<?php echo $r['date'] === $today ? ' class="today"' : ''; ?>>
                                <td class="num"><?php echo (int) $r['no']; ?>.</td>
                                <td class="num"><?php echo $r['date']; ?></td>
                                <td><?php echo $days[(int) date('w', strtotime($r['date']))]; ?></td>
                                <td><?php echo $n($r['due']); ?></td>
                                <?php if ($r['paid'] > 0): ?><td class="paid"><?php echo $n($r['paid']); ?></td><?php else: ?><td class="dash">-</td><?php endif; ?>
                                <td class="num"><?php echo $n($r['balance']); ?></td>
                                <?php if ($r['penalty'] > 0): ?><td class="pen"><?php echo $n($r['penalty']); ?></td><?php else: ?><td class="dash">-</td><?php endif; ?>
                                <td><span class="ls-badge <?php echo $st[0]; ?>"><?php echo $st[1]; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include $sch_incs . 'footer.php'; ?>
