<?php
// Repayment dashboard cards (customer / loan / guarantor). Needs $customer, $customer_loan,
// $customer_extra, $guarantor, $loan_paid — see Queries::payment_dashboard_data().
// Optional $pd_ctrl = 'admin' on admin pages: the links then go to the admin controller.
$pd_ctrl = (isset($pd_ctrl) && $pd_ctrl === 'admin') ? 'admin' : 'oficer';
$pd_schedule_url = $pd_ctrl === 'admin' ? 'admin/customer_loan_schedule/' : 'oficer/loan_schedule/';
?>
<?php if (!empty($customer)):
    $pd_name = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
    $pd_nick = $customer_extra && !empty($customer_extra->nick_name) ? $customer_extra->nick_name : '';
    $pd_photo = !empty($customer->passport) ? base_url($customer->passport) : base_url('assets/img/male.jpeg');
    $pd_total = $customer_loan ? (float) $customer_loan->loan_int : 0;
    // Not yet given out (pending/approved/rejected): no interest or installment is fixed yet.
    $pd_given = $customer_loan && in_array($customer_loan->loan_status, array('disbarsed', 'withdrawal', 'out', 'done'), true);
    $pd_paid = (float) $loan_paid;
    $pd_due = max(0, $pd_total - $pd_paid);
    $pd_start = $customer_loan && $customer_loan->loan_stat_date ? substr($customer_loan->loan_stat_date, 0, 10) : '';
    $pd_end = $customer_loan && $customer_loan->loan_end_date ? substr($customer_loan->loan_end_date, 0, 10) : '';
    // Contract status + days left.
    $pd_status = ''; $pd_tone = 'muted'; $pd_left = '';
    if ($customer_loan) {
        $st = $customer_loan->loan_status;
        $days = $pd_end ? (int) floor((strtotime($pd_end) - strtotime(date('Y-m-d'))) / 86400) : null;
        if ($st === 'done') { $pd_status = lang('ui_pd_st_done'); $pd_tone = 'muted'; }
        elseif ($st === 'disbarsed') { $pd_status = lang('ui_pd_st_disbursed'); $pd_tone = 'amber'; }
        elseif ($st === 'out' || ($days !== null && $days < 0 && $st === 'withdrawal')) { $pd_status = lang('ui_pd_st_out'); $pd_tone = 'red'; }
        elseif ($st === 'withdrawal') { $pd_status = lang('ui_pd_st_in'); $pd_tone = 'green'; }
        elseif ($st === 'aproved') { $pd_status = lang('ui_pd_st_approved'); $pd_tone = 'amber'; }
        elseif ($st === 'reject') { $pd_status = lang('ui_pd_st_rejected'); $pd_tone = 'red'; }
        else { $pd_status = lang('ui_pd_st_pending'); $pd_tone = 'amber'; }
        if ($days !== null && in_array($st, array('withdrawal', 'out'), true)) {
            $pd_left = $days >= 0 ? sprintf(lang('ui_pd_days_left'), $days) : sprintf(lang('ui_pd_days_over'), -$days);
        }
    }
    $pd_code_visible = $customer_loan && in_array($customer_loan->loan_status, array('withdrawal', 'done', 'out'), true);
    $pd_doc = function ($path, $label) {
        return $path ? '<a href="' . base_url($path) . '" target="_blank" rel="noopener">&#10003; ' . html_escape($label) . '</a>' : '<span>' . html_escape($label) . '</span>';
    };
?>
<style>
.pd-banner { background: var(--primary-grad, #0891b2); color: #fff; text-align: center; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 16px; border-radius: 4px; margin-bottom: 18px; }
.pd-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-top: 3px solid #10b981; border-radius: 6px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); padding: 14px 12px; margin-bottom: 18px; }
.pd-center { text-align: center; }
.pd-photo { width: 84px; height: 84px; border-radius: 50%; border: 3px solid #10b981; padding: 2px; margin: 0 auto 12px; }
.pd-photo img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; max-width: none; }
.pd-name { color: #059669; font-weight: 800; text-transform: uppercase; font-size: 1rem; margin: 0; }
.pd-nick { color: #059669; font-size: .8rem; font-weight: 600; }
.pd-phone { font-weight: 600; color: var(--text, #111827); margin: 6px 0 10px; }
.pd-links { display: flex; flex-direction: column; align-items: center; gap: 6px; margin-bottom: 10px; }
.pd-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; background: var(--primary-soft, #ecfeff); color: var(--primary-soft-text, #0e7490) !important; text-decoration: none !important; }
.pd-table { width: 100%; border: 1px solid var(--border, #e5e7eb); border-radius: 6px; overflow: hidden; background: var(--surface-2, #f9fafb); margin-top: 8px; }
.pd-table div { display: flex; justify-content: space-between; gap: 10px; padding: 8px 10px; font-size: .85rem; }
.pd-table div + div { border-top: 1px solid var(--border, #e5e7eb); }
.pd-table b { color: var(--text, #111827); }
.pd-table span { color: var(--text, #111827); font-weight: 600; text-align: right; }
.pd-badge { padding: 2px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; color: #fff !important; }
.pd-badge.green { background: #10b981; } .pd-badge.amber { background: #f59e0b; } .pd-badge.red { background: #ef4444; } .pd-badge.muted { background: #6b7280; }
.pd-docs { margin-top: 14px; font-size: .8rem; }
.pd-docs h6 { font-weight: 700; font-size: .85rem; margin-bottom: 8px; color: var(--text, #111827); }
.pd-docs label { display: block; color: var(--primary-600, #0891b2); margin: 8px 0 2px; font-weight: 500; }
.pd-docs a { font-weight: 600; }
.pd-docs input[type=file] { font-size: .75rem; max-width: 100%; }
.pd-docs .btn { margin-top: 10px; font-size: .75rem; padding: 4px 10px; }
.pd-loan h5 { color: #059669; font-weight: 800; font-size: 1rem; margin: 0 0 10px; }
.pd-loan table { width: 100%; }
.pd-loan th { background: #dcfce7; color: #065f46; font-size: .8rem; padding: 8px 10px; }
html[data-theme="dark"] .pd-loan th { background: rgba(16,185,129,.18); color: #6ee7b7; }
.pd-loan td { padding: 8px 10px; border-bottom: 1px solid var(--text, #111827); font-size: .85rem; color: var(--text, #111827); }
.pd-empty { color: var(--muted, #6b7280); font-size: .85rem; }
.pd-edit { display: block; width: 100%; margin: 10px 0 4px; font-weight: 700; border-radius: 10px; }
.pd-modal .modal-body label { font-weight: 600; font-size: .8rem; margin-bottom: 2px; }
</style>

<div class="col-12"><div class="pd-banner"><?php echo lang('ui_pd_title'); ?></div></div>

<!-- Customer -->
<div class="col-lg-3 col-md-6">
    <div class="pd-card">
        <div class="pd-center">
            <div class="pd-photo"><img src="<?php echo $pd_photo; ?>" alt=""></div>
            <p class="pd-name"><?php echo html_escape($pd_name); ?></p>
            <?php if ($pd_nick !== ''): ?><div class="pd-nick">(<?php echo html_escape($pd_nick); ?>)</div><?php endif; ?>
            <div class="pd-phone"><?php echo html_escape($customer->phone_no); ?></div>
            <?php if ($pd_ctrl === 'admin'): ?>
            <button type="button" class="btn btn-info pd-edit" data-toggle="modal" data-target="#pdEditCustomer">&#128100; <?php echo lang('ui_pd_edit_phone'); ?></button>
            <?php endif; ?>
            <?php if ($customer_loan): ?>
            <div class="pd-links">
                <?php if (in_array($customer_loan->loan_status, array('withdrawal', 'out', 'done'), true)): ?>
                <a class="pd-pill" href="<?php echo base_url($pd_schedule_url . (int) $customer_loan->loan_id); ?>"><?php echo lang('ui_pd_schedule'); ?></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="pd-table">
            <div><b><?php echo lang('ui_pd_status'); ?></b><span><?php if ($pd_status !== ''): ?><span class="pd-badge <?php echo $pd_tone; ?>"><?php echo html_escape($pd_status); ?></span><?php else: ?>&mdash;<?php endif; ?></span></div>
            <div><b><?php echo lang('ui_pd_code'); ?></b><span><?php echo $pd_code_visible ? html_escape($customer->customer_code) : 'C-(XXXXXX)'; ?></span></div>
            <div><b><?php echo lang('ui_pd_start'); ?></b><span><?php echo $pd_start !== '' ? html_escape($pd_start) : 'YY-MM-DD'; ?></span></div>
            <div><b><?php echo lang('ui_pd_end'); ?></b><span><?php echo $pd_end !== '' ? html_escape($pd_end) : 'YY-MM-DD'; ?></span></div>
            <div><b><?php echo lang('ui_pd_left'); ?></b><span><?php echo $pd_left !== '' ? html_escape($pd_left) : '&mdash;'; ?></span></div>
            <div><b><?php echo lang('ui_pd_installment'); ?></b><span><?php echo $pd_given && (float) $customer_loan->restration > 0 ? number_format((float) $customer_loan->restration) : '&mdash;'; ?></span></div>
        </div>
        <div class="pd-docs">
            <h6>&#128206; <?php echo lang('ui_pd_customer_docs'); ?>:</h6>
            <?php echo form_open_multipart($pd_ctrl . '/upload_loan_documents/' . (int) $customer->customer_id); ?>
                <input type="hidden" name="who" value="customer">
                <label><?php echo $pd_doc($customer_extra ? $customer_extra->id_letter_file : '', lang('ui_id_letter') . ' (PDF)'); ?></label>
                <input type="file" name="id_letter_file" accept="application/pdf,.pdf">
                <label><?php echo $pd_doc($customer_extra ? $customer_extra->id_card_file : '', lang('ui_id_card') . ' (PDF)'); ?></label>
                <input type="file" name="id_card_file" accept="application/pdf,.pdf">
                <div><button type="submit" class="btn btn-primary btn-sm"><?php echo lang('ui_pd_upload'); ?></button></div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- Loan -->
<div class="col-lg-6 col-md-12 order-lg-0 order-md-last">
    <div class="pd-card pd-loan">
        <h5><?php echo lang('ui_pd_loan_info'); ?></h5>
        <?php if ($customer_loan && !$pd_given): ?>
            <div class="pd-empty">
                <?php echo sprintf(lang('ui_pd_not_given'), html_escape($pd_status)); ?><br>
                <?php echo lang('ui_pd_requested'); ?>: <b><?php echo number_format((float) $customer_loan->how_loan); ?></b>
                <?php if (in_array($customer_loan->loan_status, array('open', 'aproved'), true)): ?>
                <div style="margin-top:10px"><a class="pd-pill" href="<?php echo base_url($pd_ctrl . '/loan_pending'); ?>"><?php echo lang('ui_pd_go_pending'); ?> &rarr;</a></div>
                <?php endif; ?>
            </div>
        <?php elseif ($customer_loan): ?>
        <div class="table-responsive">
            <table>
                <thead><tr>
                    <th><?php echo lang('ui_pd_loan'); ?></th>
                    <th><?php echo lang('ui_pd_paid'); ?></th>
                    <th><?php echo lang('ui_pd_due'); ?></th>
                </tr></thead>
                <tbody><tr>
                    <td><?php echo number_format($pd_total); ?></td>
                    <td>
                        <?php echo number_format(min($pd_paid, $pd_total)); ?>
                        <?php if ($pd_paid > $pd_total): ?><span style="color:#dc2626">(+<?php echo number_format($pd_paid - $pd_total); ?>)</span><?php endif; ?>
                    </td>
                    <td><?php echo number_format($pd_due); ?></td>
                </tr></tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="pd-empty"><?php echo lang('ui_pd_no_loan'); ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Guarantor -->
<div class="col-lg-3 col-md-6">
    <div class="pd-card">
        <?php if ($guarantor):
            $g_name = trim($guarantor->sp_name . ' ' . $guarantor->sp_mname . ' ' . $guarantor->sp_lname);
            $g_photo = !empty($guarantor->sp_passport) ? base_url($guarantor->sp_passport) : base_url('assets/img/male.jpeg'); ?>
        <div class="pd-center">
            <div class="pd-photo"><img src="<?php echo $g_photo; ?>" alt=""></div>
            <p class="pd-name"><?php echo html_escape($g_name); ?></p>
            <?php if (!empty($guarantor->sp_nickname)): ?><div class="pd-nick">(<?php echo html_escape($guarantor->sp_nickname); ?>)</div><?php endif; ?>
            <div class="pd-phone"><?php echo html_escape($guarantor->sp_phone_no); ?></div>
        </div>
        <div class="pd-table">
            <div><b><?php echo lang('ui_pd_phone'); ?></b><span><?php echo html_escape($guarantor->sp_phone_no); ?></span></div>
            <div><b><?php echo lang('ui_pd_relation'); ?></b><span><?php echo html_escape($guarantor->sp_relation); ?></span></div>
            <div><b><?php echo lang('ui_pd_business'); ?></b><span><?php echo html_escape($guarantor->sp_bussines_area); ?></span></div>
        </div>
        <?php if ($pd_ctrl === 'admin'): ?>
        <button type="button" class="btn btn-info pd-edit" data-toggle="modal" data-target="#pdEditSponsor">&#129309; <?php echo lang('ui_pd_edit_sp_btn'); ?></button>
        <?php endif; ?>
        <div class="pd-docs">
            <h6>&#128206; <?php echo lang('ui_pd_sponsor_docs'); ?>:</h6>
            <?php echo form_open_multipart($pd_ctrl . '/upload_loan_documents/' . (int) $customer->customer_id); ?>
                <input type="hidden" name="who" value="sponsor">
                <label><?php echo $pd_doc($guarantor->sp_id_letter, lang('ui_sp_id_letter') . ' (PDF)'); ?></label>
                <input type="file" name="sp_id_letter" accept="application/pdf,.pdf">
                <label><?php echo $pd_doc($guarantor->sp_id_card, lang('ui_sp_id_card') . ' (PDF)'); ?></label>
                <input type="file" name="sp_id_card" accept="application/pdf,.pdf">
                <div><button type="submit" class="btn btn-primary btn-sm"><?php echo lang('ui_pd_upload'); ?></button></div>
            <?php echo form_close(); ?>
        </div>
        <?php else: ?>
            <div class="pd-empty pd-center"><?php echo lang('ui_pd_no_guarantor'); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php if ($pd_ctrl === 'admin'): // edit modals: admin only ?>
<?php
// Edit modals (borrower / guarantor). Saved by {ctrl}/update_party_info.
$pd_field = function ($name, $label, $value, $extra = '') {
    return '<div class="col-sm-6 mb-2"><label>' . $label . '</label><input type="text" class="form-control" name="' . $name . '" value="'
        . html_escape((string) $value) . '" ' . $extra . '></div>';
};
?>
<div class="modal fade pd-modal" id="pdEditCustomer" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document"><div class="modal-content">
    <?php echo form_open($pd_ctrl . '/update_party_info/' . (int) $customer->customer_id); ?>
    <input type="hidden" name="who" value="customer">
    <div class="modal-header"><h5 class="modal-title"><?php echo lang('ui_pd_edit_customer'); ?></h5>
      <button type="button" class="close" data-dismiss="modal">&times;</button></div>
    <div class="modal-body"><div class="row">
      <?php echo $pd_field('f_name', lang('ui_pd_first'), $customer->f_name, 'required maxlength="100"');
            echo $pd_field('m_name', lang('ui_pd_middle'), $customer->m_name, 'maxlength="100"');
            echo $pd_field('l_name', lang('ui_pd_last'), $customer->l_name, 'required maxlength="100"');
            echo $pd_field('nick', lang('ui_pd_nick'), $pd_nick, 'maxlength="100"'); ?>
      <div class="col-sm-12 mb-2"><label><?php echo lang('ui_pd_phone'); ?></label>
        <input <?php echo tz_phone_attrs(); ?> class="form-control" name="phone" value="<?php echo html_escape($customer->phone_no); ?>" required></div>
    </div></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo lang('ui_pd_cancel'); ?></button>
      <button type="submit" class="btn btn-primary"><?php echo lang('ui_pd_save'); ?></button>
    </div>
    <?php echo form_close(); ?>
  </div></div>
</div>
<?php if ($guarantor): ?>
<div class="modal fade pd-modal" id="pdEditSponsor" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document"><div class="modal-content">
    <?php echo form_open($pd_ctrl . '/update_party_info/' . (int) $customer->customer_id); ?>
    <input type="hidden" name="who" value="sponsor">
    <div class="modal-header"><h5 class="modal-title"><?php echo lang('ui_pd_edit_sponsor'); ?></h5>
      <button type="button" class="close" data-dismiss="modal">&times;</button></div>
    <div class="modal-body"><div class="row">
      <?php echo $pd_field('f_name', lang('ui_pd_first'), $guarantor->sp_name, 'required maxlength="100"');
            echo $pd_field('m_name', lang('ui_pd_middle'), $guarantor->sp_mname, 'maxlength="100"');
            echo $pd_field('l_name', lang('ui_pd_last'), $guarantor->sp_lname, 'required maxlength="100"');
            echo $pd_field('nick', lang('ui_pd_nick'), @$guarantor->sp_nickname, 'maxlength="100"'); ?>
      <div class="col-sm-6 mb-2"><label><?php echo lang('ui_pd_phone'); ?></label>
        <input <?php echo tz_phone_attrs(); ?> class="form-control" name="phone" value="<?php echo html_escape($guarantor->sp_phone_no); ?>" required></div>
      <?php echo $pd_field('relation', lang('ui_pd_relation'), $guarantor->sp_relation, 'maxlength="100"'); ?>
      <div class="col-sm-12 mb-2"><label><?php echo lang('ui_pd_business'); ?></label>
        <input type="text" class="form-control" name="business" value="<?php echo html_escape($guarantor->sp_bussines_area); ?>" maxlength="255"></div>
    </div></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo lang('ui_pd_cancel'); ?></button>
      <button type="submit" class="btn btn-primary"><?php echo lang('ui_pd_save'); ?></button>
    </div>
    <?php echo form_close(); ?>
  </div></div>
</div>
<?php endif; ?>
<?php endif; // admin edit modals ?>
<?php endif; ?>

