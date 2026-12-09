<?php
/*
 * Shown instead of the guarantor form / guarantor question when the customer
 * still owes on a loan. Nothing can be done until the loan is fully paid.
 * Needs: $customer, $active_loan (from Oficer::unfinished_loan()).
 */
$ob_name = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
$ob_status = $active_loan->loan_status === 'out' ? lang('ui_owing_status_out') : lang('ui_owing_status_active');
?>
<style>
.ob-box { background: var(--surface, #fff); border: 1px solid #fecaca; border-left: 5px solid #dc2626; border-radius: var(--radius, 12px); padding: 24px 26px; margin-bottom: 24px; }
.ob-head { display: flex; align-items: center; gap: 12px; color: #b91c1c; font-weight: 800; font-size: 1.3rem; margin-bottom: 10px; }
.ob-head svg { width: 28px; height: 28px; }
.ob-text { color: var(--text-2, #374151); font-size: 1rem; margin-bottom: 18px; }
.ob-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 20px; }
.ob-stat { background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 10px; padding: 12px 14px; }
.ob-stat span { display: block; color: var(--muted, #6b7280); font-size: .85rem; }
.ob-stat b { font-size: 1.1rem; color: var(--text, #111827); }
.ob-stat.due b { color: #dc2626; }
html[data-theme="dark"] .ob-box { border-color: rgba(220,38,38,.45); }
</style>
<div class="ob-box">
    <div class="ob-head"><?php echo ui_icon('alert-triangle'); ?> <?php echo lang('ui_owing_title'); ?></div>
    <div class="ob-text"><?php echo sprintf(lang('ui_owing_text'), '<strong>' . html_escape($ob_name) . '</strong>'); ?></div>
    <div class="ob-stats">
        <div class="ob-stat"><span><?php echo lang('ui_owing_status'); ?></span><b><?php echo html_escape($ob_status); ?></b></div>
        <div class="ob-stat"><span><?php echo lang('ui_owing_total'); ?></span><b>TZS <?php echo number_format((float) $active_loan->loan_int); ?></b></div>
        <div class="ob-stat"><span><?php echo lang('ui_owing_paid'); ?></span><b>TZS <?php echo number_format((float) $active_loan->paid); ?></b></div>
        <div class="ob-stat due"><span><?php echo lang('ui_owing_remain'); ?></span><b>TZS <?php echo number_format((float) $active_loan->remain); ?></b></div>
    </div>
    <a href="<?php echo base_url('oficer/loan_application'); ?>" class="btn btn-primary">&larr; <?php echo lang('ui_owing_back'); ?></a>
</div>
