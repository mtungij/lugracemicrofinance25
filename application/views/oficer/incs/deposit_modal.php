<?php
// "Lipisha" (repayment) modal. Needs $customer, $customer_loan, $acount and the
// figures the payments page computes: $total_recovery, $total_deposit,
// $total_penart, $total_deposit_penart, $end_deposit, $today_dep.
// Optional $pd_ctrl = 'admin': posts to admin/deposit_loan, and the admin may change
// the payment date (backdated payment); for the officer it is always today.
$dm_ctrl = (isset($pd_ctrl) && $pd_ctrl === 'admin') ? 'admin' : 'oficer';
$dm_date_locked = $dm_ctrl === 'oficer';
$dm_name = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
$dm_start = @$customer_loan->loan_stat_date ? substr($customer_loan->loan_stat_date, 0, 10) : 'YY-MM-DD';
$dm_end = @$customer_loan->loan_end_date ? substr($customer_loan->loan_end_date, 0, 10) : 'YY-MM-DD';
// Arrears: what is overdue inside the contract, or the whole balance once it is out of contract.
if (@$customer_loan->loan_status === 'out') {
    $dm_back = max(0, (float) @$customer_loan->loan_int - (float) @$total_deposit->total_Deposit);
} else {
    $dm_back = (float) @$total_recovery->total_pending;
}
$dm_penalty = max(0, (float) @$total_penart->total_penart - (float) @$total_deposit_penart->total_penart_paid);
$dm_again = !empty($today_dep->deposit_day);
?>
<style>
#addcontact1 .modal-content { border-radius: 14px; border: 1px solid var(--border, #e5e7eb); overflow: hidden; }
#addcontact1 .modal-header { display: block; position: relative; padding: 18px 22px; border-bottom: 1px solid var(--border, #e5e7eb); }
#addcontact1 .dm-name { font-size: 1.15rem; font-weight: 800; color: var(--text, #111827); margin: 0 0 4px; }
#addcontact1 .dm-meta { font-size: .85rem; color: var(--muted, #4b5563); line-height: 1.45; }
#addcontact1 .dm-meta b { color: var(--text, #111827); }
#addcontact1 .close { position: absolute; right: 22px; top: 18px; font-size: 1.6rem; }
#addcontact1 .modal-body { padding: 22px; }
#addcontact1 label { font-weight: 600; color: var(--text, #111827); margin-bottom: 8px; display: block; }
#addcontact1 label .req { color: var(--text, #111827); }
#addcontact1 .form-control { height: 48px; border-radius: 8px; font-size: 1rem; }
#addcontact1 .dm-help { font-size: .8rem; color: var(--muted, #4b5563); margin-top: 6px; }
#addcontact1 .dm-red { color: #dc2626 !important; }
#addcontact1 .form-group { margin-bottom: 18px; }
#addcontact1 .modal-footer { border-top: 0; padding: 0 22px 22px; }
#addcontact1 .modal-footer .btn { padding: 9px 16px; border-radius: 8px; font-weight: 600; }
#addcontact1 .modal-content { position: relative; }
#addcontact1 .dm-confirm { display: none; position: absolute; inset: 0; background: rgba(15,23,42,.55); align-items: center; justify-content: center; padding: 20px; z-index: 5; border-radius: 14px; }
#addcontact1 .dm-confirm.show { display: flex; }
#addcontact1 .dm-confirm-box { background: var(--surface, #fff); border-radius: 14px; padding: 26px 24px 20px; max-width: 420px; width: 100%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,.25); }
#addcontact1 .dm-confirm-icon { width: 54px; height: 54px; border-radius: 50%; background: #fef3c7; color: #b45309; font-size: 1.7rem; font-weight: 800; line-height: 54px; margin: 0 auto 12px; }
#addcontact1 .dm-confirm-box h5 { font-weight: 800; color: var(--text, #111827); margin-bottom: 6px; }
#addcontact1 .dm-confirm-box p { color: var(--muted, #4b5563); margin-bottom: 12px; }
#addcontact1 .dm-confirm-sum { background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 8px; margin-bottom: 18px; color: var(--text, #111827); }
#addcontact1 .dm-confirm-actions { display: flex; gap: 10px; justify-content: center; }
#addcontact1 .dm-confirm-actions .btn { min-width: 120px; padding: 9px 16px; border-radius: 8px; font-weight: 600; }
</style>
<div class="modal fade" id="addcontact1" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <p class="dm-name"><?php echo html_escape($dm_name); ?></p>
                <div class="dm-meta">
                    <?php echo lang('ui_dm_from'); ?>: <b><?php echo html_escape($dm_start); ?></b> &middot; <?php echo lang('ui_dm_to'); ?>: <b><?php echo html_escape($dm_end); ?></b><br>
                    <?php echo lang('ui_dm_last'); ?>: <b><?php echo number_format((float) @$end_deposit->depost); ?></b><?php if (!empty($end_deposit->deposit_day)): ?> &middot; <?php echo html_escape($end_deposit->deposit_day); ?><?php endif; ?>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="text-center">
                <img id="loaderIcons" style="visibility:hidden; display:none;width: 100px; height: 100px;" src="https://c.tenor.com/I6kN-6X7nhAAAAAj/loading-buffering.gif" alt="Please wait" />
            </div>
            <?php echo form_open("{$dm_ctrl}/deposit_loan/{$customer->customer_id}", ['id' => 'login_data']); ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label><span class="req">*</span> <?php echo lang('ui_dm_amount'); ?>:</label>
                        <input type="text" inputmode="numeric" class="form-control" name="depost" id="dmAmount" placeholder="<?php echo lang('ui_dm_amount_ph'); ?>" autocomplete="off" required>
                        <div class="dm-help"><?php echo lang('ui_dm_amount_help'); ?></div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label><span class="req">*</span> <?php echo lang('ui_dm_method'); ?>:</label>
                        <select class="form-control" name="p_method" id="dmMethod" required>
                            <option value=""><?php echo lang('ui_dm_method_ph'); ?></option>
                            <?php foreach ($acount as $acounts): ?>
                            <option value="<?php echo $acounts->trans_id; ?>"><?php echo html_escape($acounts->account_name); ?> &mdash; <?php echo lang('ui_acc_balance'); ?>: <?php echo number_format((float) $acounts->blanch_capital); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-group" id="dmAgentBox" style="display:none;margin:14px 0 0">
                            <label><span class="req">*</span> <?php echo lang('ui_dm_agent'); ?>:</label>
                            <input type="text" class="form-control" name="jina_wakala" id="dmAgent" placeholder="<?php echo lang('ui_dm_agent'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label><?php echo lang('ui_dm_arrears'); ?></label>
                        <input type="text" class="form-control dm-red" value="<?php echo number_format($dm_back, 2); ?>" readonly>
                    </div>
                    <?php if ($dm_penalty > 0): ?>
                    <div class="col-md-6 form-group">
                        <label><?php echo lang('ui_dm_penalty'); ?></label>
                        <input type="text" class="form-control dm-red" value="<?php echo number_format($dm_penalty, 2); ?>" readonly>
                    </div>
                    <?php endif; ?>
                    <div class="col-12 form-group">
                        <label><span class="req">*</span> <?php echo lang('ui_dm_date'); ?>:</label>
                        <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" name="deposit_date"<?php echo $dm_date_locked ? ' readonly' : ' max="' . date('Y-m-d') . '"'; ?> required>
                    </div>
                </div>
                <input type="hidden" value="<?php echo $customer->customer_id; ?>" name="customer_id">
                <input type="hidden" value="<?php echo $customer->comp_id; ?>" name="comp_id">
                <input type="hidden" value="<?php echo $customer->blanch_id; ?>" name="blanch_id">
                <input type="hidden" value="<?php echo $customer_loan->loan_id; ?>" name="loan_id">
                <input type="hidden" value="LOAN RETURN" name="description">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-dismiss="modal"><?php echo lang('ui_dm_close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_dm_submit'); ?></button>
            </div>
            <?php echo form_close(); ?>
            <!-- Confirmation shown inside the modal (customer already paid today) -->
            <div class="dm-confirm" id="dmConfirm" aria-hidden="true">
                <div class="dm-confirm-box" role="alertdialog" aria-labelledby="dmConfirmTitle">
                    <div class="dm-confirm-icon">!</div>
                    <h5 id="dmConfirmTitle"><?php echo lang('ui_dm_again_title'); ?></h5>
                    <p><?php echo lang('ui_dm_again'); ?></p>
                    <div class="dm-confirm-sum"><?php echo lang('ui_dm_again_amount'); ?>: <b id="dmConfirmAmount">0</b></div>
                    <div class="dm-confirm-actions">
                        <button type="button" class="btn btn-light border" id="dmConfirmNo"><?php echo lang('ui_dm_again_no'); ?></button>
                        <button type="button" class="btn btn-primary" id="dmConfirmYes"><?php echo lang('ui_dm_again_yes'); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    var amount = document.getElementById('dmAmount');
    var method = document.getElementById('dmMethod');
    var box = document.getElementById('dmAgentBox');
    var agent = document.getElementById('dmAgent');
    var digits = function (v) { return String(v).replace(/[^0-9]/g, ''); };
    // 10000 -> 10,000 while typing; plain digits are sent.
    amount.addEventListener('input', function () {
        var d = digits(amount.value);
        amount.value = d ? Number(d).toLocaleString('en-US') : '';
    });
    // Already paid today: ask inside the modal (no browser pop-up) before saving.
    var askAgain = <?php echo $dm_again ? 'true' : 'false'; ?>;
    var confirmed = false;
    var form = amount.form;
    var box2 = document.getElementById('dmConfirm');
    var hideAsk = function () { box2.classList.remove('show'); box2.setAttribute('aria-hidden', 'true'); };
    form.addEventListener('submit', function (e) {
        if (askAgain && !confirmed) {
            e.preventDefault();
            e.stopImmediatePropagation(); // keep the loading spinner hidden
            document.getElementById('dmConfirmAmount').textContent = amount.value || '0';
            box2.classList.add('show');
            box2.setAttribute('aria-hidden', 'false');
            document.getElementById('dmConfirmYes').focus();
            return;
        }
        amount.value = digits(amount.value);
    }, true);
    document.getElementById('dmConfirmNo').addEventListener('click', hideAsk);
    document.getElementById('dmConfirmYes').addEventListener('click', function () {
        confirmed = true;
        hideAsk();
        if (form.requestSubmit) { form.requestSubmit(); } else { $(form).trigger('submit'); }
    });
    $('#addcontact1').on('hidden.bs.modal', function () { confirmed = false; hideAsk(); });
    // Mobile money needs the agent's name.
    method.addEventListener('change', function () {
        var t = (method.options[method.selectedIndex].text || '').split('\u2014')[0].toUpperCase();
        var mobile = /PESA|MONEY|AIRTEL|HALO|TIGO|MIXX|T-?PESA/.test(t);
        box.style.display = mobile ? 'block' : 'none';
        if (mobile) { agent.setAttribute('required', 'required'); } else { agent.removeAttribute('required'); agent.value = ''; }
    });
})();
</script>
