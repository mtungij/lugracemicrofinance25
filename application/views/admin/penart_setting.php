<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// Penalty settings (Admin::penart_setting / save_penalty_settings).
$pn_is_pct = $pn->action_penart === 'PERCENTAGE VALUE';
$pn_type_name = $pn->action_penart === 'PERCENTAGE VALUE' ? lang('ui_pn_pct') : ($pn->action_penart === 'MONEY VALUE' ? lang('ui_pn_money') : lang('ui_pn_not_set'));
// A radio "tile": name, value, checked, title, help.
$pn_opt = function ($name, $value, $checked, $title, $help) {
    $id = 'pn_' . $name . '_' . $value;
    return '<label class="pn-opt' . ($checked ? ' is-on' : '') . '" for="' . $id . '">'
        . '<input type="radio" id="' . $id . '" name="' . $name . '" value="' . html_escape($value) . '"' . ($checked ? ' checked' : '') . '>'
        . '<span><b>' . html_escape($title) . '</b><small>' . html_escape($help) . '</small></span></label>';
};
?>
<style>
.pn-card { background: var(--surface, #fff); border: 1px solid var(--border, #e2e8f0); border-radius: 14px; padding: 22px 26px; margin-bottom: 22px; }
.pn-card h3 { font-size: 1.15rem; font-weight: 800; margin: 0 0 4px; color: var(--text, #0f172a); }
.pn-card .pn-help { color: var(--muted, #64748b); margin: 0 0 16px; }
.pn-card .pn-help b { color: var(--text, #0f172a); }
.pn-opts { display: grid; gap: 12px; margin-bottom: 16px; }
.pn-opts.two { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
.pn-opt { display: flex; gap: 14px; align-items: flex-start; border: 1px solid var(--border, #e2e8f0); border-radius: 10px; padding: 16px 18px; margin: 0; cursor: pointer; font-weight: 400; }
.pn-opt input { margin-top: 4px; accent-color: #0891b2; width: 17px; height: 17px; flex: 0 0 17px; }
.pn-opt b { display: block; color: var(--text, #0f172a); font-weight: 700; }
.pn-opt small { display: block; color: var(--muted, #64748b); font-size: .85rem; margin-top: 3px; }
.pn-opt.is-on { border-color: #22d3ee; background: var(--primary-soft, #ecfeff); }
.pn-card label.pn-lbl { font-weight: 600; color: var(--text, #0f172a); }
.pn-card .form-control { max-width: 720px; height: 48px; border-radius: 8px; }
.pn-note { font-size: .85rem; color: var(--muted, #64748b); margin: -4px 0 14px; }
.pn-products td, .pn-products th { vertical-align: middle !important; }
.pn-products .form-control { height: 40px; max-width: none; }
</style>

<div id="main-content">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-6 col-md-8 col-sm-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('admin/index'); ?>"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item active"><?php echo lang('ui_pn_title'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php if ($das = $this->session->flashdata('massage')): ?>
            <div class="alert alert-success"><?php echo html_escape($das); ?></div>
        <?php endif; ?>
        <?php if ($das = $this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?php echo html_escape($das); ?></div>
        <?php endif; ?>

        <!-- 1. General / per loan product -->
        <div class="pn-card" id="pn-mode">
            <h3><?php echo lang('ui_pn_s1_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_s1_help'); ?></p>
            <?php echo form_open('admin/save_penalty_settings/mode'); ?>
                <div class="pn-opts two">
                    <?php echo $pn_opt('penalty_mode', 'general', $pn->penalty_mode === 'general', lang('ui_pn_general'), lang('ui_pn_general_help')); ?>
                    <?php echo $pn_opt('penalty_mode', 'product', $pn->penalty_mode === 'product', lang('ui_pn_product'), lang('ui_pn_product_help')); ?>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>

        <!-- 2. Type -->
        <div class="pn-card" id="pn-type">
            <h3><?php echo lang('ui_pn_s2_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_current'); ?>: <b><?php echo html_escape($pn_type_name); ?></b></p>
            <?php echo form_open('admin/save_penalty_settings/type'); ?>
                <div class="form-group">
                    <label class="pn-lbl"><?php echo lang('ui_pn_type'); ?> *</label>
                    <select name="action_penart" class="form-control" required>
                        <option value="PERCENTAGE VALUE"<?php echo $pn_is_pct ? ' selected' : ''; ?>><?php echo lang('ui_pn_pct'); ?></option>
                        <option value="MONEY VALUE"<?php echo $pn->action_penart === 'MONEY VALUE' ? ' selected' : ''; ?>><?php echo lang('ui_pn_money'); ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>

        <!-- 3. Amount -->
        <div class="pn-card" id="pn-amount">
            <h3><?php echo lang('ui_pn_s3_title'); ?></h3>
            <p class="pn-help"><b><?php echo html_escape($pn_type_name); ?></b>. <?php echo $pn_is_pct ? lang('ui_pn_s3_pct') : lang('ui_pn_s3_money'); ?></p>
            <?php echo form_open('admin/save_penalty_settings/amount'); ?>
                <div class="form-group">
                    <label class="pn-lbl"><?php echo lang('ui_pn_amount'); ?> (<?php echo $pn_is_pct ? '%' : 'TZS'; ?>) *</label>
                    <input type="number" step="any" min="0"<?php echo $pn_is_pct ? ' max="100"' : ''; ?> name="penart" class="form-control" value="<?php echo html_escape($pn->penart); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>

        <?php if ($pn->penalty_mode === 'product'): ?>
        <!-- Per loan product -->
        <div class="pn-card" id="pn-products">
            <h3><?php echo lang('ui_pn_products_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_products_help'); ?></p>
            <?php if (!$products): ?>
                <p class="pn-note"><?php echo lang('ui_pn_no_products'); ?></p>
            <?php else: ?>
            <?php echo form_open('admin/save_penalty_settings/products'); ?>
                <div class="table-responsive">
                    <table class="table pn-products">
                        <thead><tr><th><?php echo lang('ui_pn_product_col'); ?></th><th><?php echo lang('ui_pn_type'); ?></th><th><?php echo lang('ui_pn_amount'); ?></th></tr></thead>
                        <tbody>
                        <?php foreach ($products as $pr): $pid = (int) $pr->category_id; $pt = isset($pr->penalty_type) ? (string) $pr->penalty_type : ''; ?>
                            <tr>
                                <td><b><?php echo html_escape($pr->loan_name); ?></b></td>
                                <td>
                                    <select name="product[<?php echo $pid; ?>][type]" class="form-control">
                                        <option value="PERCENTAGE VALUE"<?php echo $pt === 'PERCENTAGE VALUE' ? ' selected' : ''; ?>><?php echo lang('ui_pn_pct'); ?></option>
                                        <option value="MONEY VALUE"<?php echo $pt === 'MONEY VALUE' ? ' selected' : ''; ?>><?php echo lang('ui_pn_money'); ?></option>
                                    </select>
                                </td>
                                <td><input type="number" step="any" min="0" name="product[<?php echo $pid; ?>][value]" class="form-control" value="<?php echo isset($pr->penalty_value) && $pr->penalty_value !== null ? html_escape($pr->penalty_value + 0) : ''; ?>" placeholder="<?php echo lang('ui_pn_use_general'); ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Partial payment -->
        <div class="pn-card" id="pn-partial">
            <h3><?php echo lang('ui_pn_partial_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_partial_help'); ?></p>
            <?php echo form_open('admin/save_penalty_settings/partial'); ?>
                <div class="pn-opts">
                    <?php echo $pn_opt('charge_partial', '1', $pn->charge_partial === 1, lang('ui_pn_partial_yes'), lang('ui_pn_partial_yes_help')); ?>
                    <?php echo $pn_opt('charge_partial', '0', $pn->charge_partial === 0, lang('ui_pn_partial_no'), lang('ui_pn_partial_no_help')); ?>
                </div>
                <p class="pn-note"><?php echo lang('ui_pn_partial_note'); ?></p>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>

        <!-- Penalty first -->
        <div class="pn-card" id="pn-first">
            <h3><?php echo lang('ui_pn_first_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_first_help'); ?></p>
            <?php echo form_open('admin/save_penalty_settings/first'); ?>
                <div class="pn-opts">
                    <?php echo $pn_opt('penalty_first', '0', $pn->penalty_first === 0, lang('ui_pn_first_no'), lang('ui_pn_first_no_help')); ?>
                    <?php echo $pn_opt('penalty_first', '1', $pn->penalty_first === 1, lang('ui_pn_first_yes'), lang('ui_pn_first_yes_help')); ?>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>

        <!-- Penalty in the payment SMS -->
        <div class="pn-card" id="pn-sms">
            <h3><?php echo lang('ui_pn_sms_title'); ?></h3>
            <p class="pn-help"><?php echo lang('ui_pn_sms_help'); ?></p>
            <?php echo form_open('admin/save_penalty_settings/sms'); ?>
                <div class="pn-opts">
                    <?php echo $pn_opt('sms_penalty', '0', $pn->sms_penalty === 0, lang('ui_pn_sms_no'), lang('ui_pn_sms_no_help')); ?>
                    <?php echo $pn_opt('sms_penalty', '1', $pn->sms_penalty === 1, lang('ui_pn_sms_yes'), lang('ui_pn_sms_yes_help')); ?>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_pn_save'); ?></button>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<script>
// Highlight the chosen option tile.
document.querySelectorAll('.pn-opt input').forEach(function (r) {
    r.addEventListener('change', function () {
        document.querySelectorAll('input[name="' + r.name + '"]').forEach(function (o) {
            o.closest('.pn-opt').classList.toggle('is-on', o.checked);
        });
    });
});
</script>
<?php include('incs/footer.php'); ?>
