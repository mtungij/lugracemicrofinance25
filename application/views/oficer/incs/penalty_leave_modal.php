<?php
// "Ruhusa ya Faini" modal: officer asks an admin to waive the penalty for
// today / tomorrow. Needs $customer_loan and $penalty_leaves (latest requests).
$pl_today = date('Y-m-d');
$pl_tomorrow = date('Y-m-d', strtotime('+1 day'));
$pl_short = function ($d) { return date('d/m', strtotime($d)); };
$pl_badge = array(
    'pending' => array('#b45309', '#fef3c7', lang('ui_pl_st_pending')),
    'approved' => array('#047857', '#dcfce7', lang('ui_pl_st_approved')),
    'rejected' => array('#dc2626', '#fee2e2', lang('ui_pl_st_rejected')),
);
?>
<style>
#penaltyLeave .modal-content { border-radius: 14px; overflow: hidden; }
#penaltyLeave .modal-header { padding: 18px 22px; }
#penaltyLeave .modal-title { font-weight: 800; }
#penaltyLeave .modal-body { padding: 20px 22px; }
#penaltyLeave .pl-intro { color: var(--text, #111827); margin-bottom: 18px; }
#penaltyLeave label.pl-lbl { font-weight: 700; font-size: .9rem; margin-bottom: 10px; display: block; color: var(--text, #111827); }
#penaltyLeave .pl-choices { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px; }
@media (max-width: 575px) { #penaltyLeave .pl-choices { grid-template-columns: 1fr; } }
#penaltyLeave .pl-choice { position: relative; display: flex; gap: 10px; align-items: flex-start; border: 1px solid var(--border, #d1d5db); border-radius: 10px; padding: 12px 14px; cursor: pointer; margin: 0; }
#penaltyLeave .pl-choice input { margin-top: 4px; accent-color: #0891b2; }
#penaltyLeave .pl-choice b { display: block; color: var(--text, #111827); }
#penaltyLeave .pl-choice small { color: var(--muted, #6b7280); }
#penaltyLeave .pl-choice:has(input:checked) { border-color: #0891b2; background: rgba(8,145,178,.08); }
#penaltyLeave textarea { border-radius: 8px; min-height: 52px; }
#penaltyLeave .pl-history { margin-top: 18px; border-top: 1px solid var(--border, #e5e7eb); padding-top: 14px; }
#penaltyLeave .pl-history h6 { font-weight: 700; font-size: .85rem; color: var(--text, #111827); }
#penaltyLeave .pl-row { display: flex; justify-content: space-between; gap: 10px; font-size: .82rem; padding: 6px 0; color: var(--text, #111827); }
#penaltyLeave .pl-row + .pl-row { border-top: 1px dashed var(--border, #e5e7eb); }
#penaltyLeave .pl-tag { padding: 2px 10px; border-radius: 999px; font-weight: 700; font-size: .75rem; white-space: nowrap; }
#penaltyLeave .pl-err { color: #dc2626; font-size: .8rem; margin-top: 6px; display: none; }
#penaltyLeave .modal-footer .btn { padding: 9px 16px; border-radius: 8px; font-weight: 600; }
</style>
<div class="modal fade" id="penaltyLeave" tabindex="-1" role="dialog" aria-labelledby="penaltyLeaveTitle">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="penaltyLeaveTitle"><?php echo lang('ui_pl_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <?php echo form_open('oficer/request_penalty_leave/' . (int) $customer_loan->loan_id, array('id' => 'plForm', 'novalidate' => 'novalidate')); ?>
            <div class="modal-body">
                <p class="pl-intro"><?php echo lang('ui_pl_intro'); ?></p>

                <label class="pl-lbl">* <?php echo lang('ui_pl_when'); ?></label>
                <div class="pl-choices">
                    <label class="pl-choice"><input type="radio" name="pl_when" value="today" checked>
                        <span><b><?php echo lang('ui_pl_today'); ?></b><small><?php echo $pl_short($pl_today); ?></small></span></label>
                    <label class="pl-choice"><input type="radio" name="pl_when" value="tomorrow">
                        <span><b><?php echo lang('ui_pl_tomorrow'); ?></b><small><?php echo $pl_short($pl_tomorrow); ?></small></span></label>
                    <label class="pl-choice"><input type="radio" name="pl_when" value="both">
                        <span><b><?php echo lang('ui_pl_both'); ?></b><small><?php echo $pl_short($pl_today); ?> &ndash; <?php echo $pl_short($pl_tomorrow); ?></small></span></label>
                </div>

                <label class="pl-lbl" for="plReason">* <?php echo lang('ui_pl_reason'); ?></label>
                <textarea class="form-control" name="pl_reason" id="plReason" rows="2" maxlength="500" placeholder="<?php echo lang('ui_pl_reason_ph'); ?>"></textarea>
                <div class="pl-err" id="plReasonErr"><?php echo lang('ui_pl_err_reason'); ?></div>

                <?php if (!empty($penalty_leaves)): ?>
                <div class="pl-history">
                    <h6><?php echo lang('ui_pl_history'); ?></h6>
                    <?php foreach ($penalty_leaves as $pl): $b = isset($pl_badge[$pl->status]) ? $pl_badge[$pl->status] : $pl_badge['pending']; ?>
                    <div class="pl-row">
                        <span>
                            <b><?php echo $pl_short($pl->date_from); ?><?php echo $pl->date_to !== $pl->date_from ? ' &ndash; ' . $pl_short($pl->date_to) : ''; ?></b>
                            &middot; <?php echo html_escape($pl->reason); ?>
                            <?php if (!empty($pl->decided_note)): ?><br><small><?php echo lang('ui_pl_admin_note'); ?>: <?php echo html_escape($pl->decided_note); ?></small><?php endif; ?>
                        </span>
                        <span class="pl-tag" style="color:<?php echo $b[0]; ?>;background:<?php echo $b[1]; ?>"><?php echo $b[2]; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-dismiss="modal"><?php echo lang('ui_dm_close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pl_submit'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<script>
(function () {
    var form = document.getElementById('plForm');
    var reason = document.getElementById('plReason');
    var err = document.getElementById('plReasonErr');
    form.addEventListener('submit', function (e) {
        if (!reason.value.trim()) {
            e.preventDefault();
            err.style.display = 'block';
            reason.classList.add('is-invalid');
            reason.focus();
        }
    });
    reason.addEventListener('input', function () { err.style.display = 'none'; reason.classList.remove('is-invalid'); });
    $('#penaltyLeave').on('shown.bs.modal', function () { reason.focus(); });
})();
</script>
