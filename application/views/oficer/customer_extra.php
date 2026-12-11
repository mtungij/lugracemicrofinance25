<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$val = function ($field) use ($extra) {
    $posted = set_value($field);
    if ($posted !== '') return $posted;
    return $extra && isset($extra->$field) ? (string) $extra->$field : '';
};
$cust_name = trim("{$customer->f_name} {$customer->m_name} {$customer->l_name}");
?>
<style>
    .cx-title { font-size: 30px; font-weight: 800; color: var(--text); margin: 0; }
    .cx-subtitle { color: var(--muted); margin: 4px 0 22px; font-size: 15px; }
    .cx-alert { display: flex; gap: 14px; align-items: flex-start; padding: 18px 22px; border-radius: 12px;
        background: var(--primary-soft); border: 1px solid rgba(6,182,212,.35); margin-bottom: 26px; position: relative; }
    .cx-alert .cx-alert-icon { color: var(--primary-600); margin-top: 2px; }
    .cx-alert .cx-alert-icon .ui-icon { width: 22px; height: 22px; }
    .cx-alert strong { display: block; color: var(--text); }
    .cx-alert span { color: var(--text-2); }
    .cx-alert .cx-close { position: absolute; right: 14px; top: 14px; width: 32px; height: 32px; border-radius: 8px;
        border: 0; background: var(--surface); color: var(--primary-600); cursor: pointer; }
    .cx-card { padding: 34px 30px 30px !important; }
    .cx-card label { font-weight: 600; color: var(--text); margin-bottom: 8px; }
    .cx-card label .req { color: var(--text); margin-right: 3px; }
    .cx-card .form-control { height: 52px; font-size: 15px; }
    .cx-card .form-control::placeholder { text-transform: uppercase; }
    .cx-hint { color: var(--muted); font-size: 13px; margin-top: 6px; }
    .cx-file { display: flex; align-items: center; gap: 16px; }
    .cx-file input[type=file] { display: none; }
    .cx-file .cx-file-btn { background: var(--primary-soft); color: var(--primary-soft-text); font-weight: 600;
        padding: 12px 20px; border-radius: 8px; cursor: pointer; margin: 0; }
    .cx-file .cx-file-name { color: var(--text-2); }
    .cx-file .cx-file-name a { font-size: 13px; }
    .cx-actions { border-top: 1px solid var(--border); margin-top: 26px; padding-top: 30px; text-align: center; }
    .cx-actions .btn { min-width: 100px; height: 50px; font-weight: 600; font-size: 16px; }
</style>

    <div id="main-content">
        <div class="container-fluid">
            <h1 class="cx-title"><?php echo lang('ui_customer_detail'); ?></h1>
            <p class="cx-subtitle"><?php echo lang('ui_customer_detail_sub'); ?> &mdash; <strong><?php echo htmlspecialchars($cust_name); ?></strong></p>

            <?php if ($msg = $this->session->flashdata('massage')): ?>
                <div class="cx-alert" id="cxAlert">
                    <div class="cx-alert-icon"><?php echo ui_icon('check-circle'); ?></div>
                    <div>
                        <strong><?php echo lang('ui_success'); ?></strong>
                        <span><?php echo htmlspecialchars($msg); ?></span>
                    </div>
                    <button type="button" class="cx-close" onclick="document.getElementById('cxAlert').remove()" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (!empty($upload_errors) || validation_errors()): ?>
                <div class="alert alert-danger"><?php echo lang('ui_cx_fix_errors'); ?></div>
            <?php endif; ?>

            <div class="card cx-card">
                <?php echo form_open_multipart('oficer/save_customer_extra/' . (int) $customer->customer_id); ?>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="nick_name"><span class="req">*</span><?php echo lang('ui_nick_name'); ?>:</label>
                            <input type="text" id="nick_name" name="nick_name" class="form-control" maxlength="150" required
                                   placeholder="<?php echo lang('ui_nick_name_ph'); ?>" value="<?php echo htmlspecialchars($val('nick_name')); ?>">
                            <div class="cx-hint"><?php echo lang('ui_nick_name_hint'); ?></div>
                            <?php echo form_error('nick_name'); ?>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="business_place"><span class="req">*</span><?php echo lang('ui_business_place'); ?>:</label>
                            <input type="text" id="business_place" name="business_place" class="form-control" maxlength="255" required
                                   placeholder="<?php echo lang('ui_business_place_ph'); ?>" value="<?php echo htmlspecialchars($val('business_place')); ?>">
                            <div class="cx-hint"><?php echo lang('ui_business_place_hint'); ?></div>
                            <?php echo form_error('business_place'); ?>
                        </div>

                        <?php foreach (['id_letter_file' => 'ui_id_letter', 'id_card_file' => 'ui_id_card'] as $field => $label): ?>
                            <?php $existing = $extra && !empty($extra->$field) ? $extra->$field : null; ?>
                            <div class="col-md-6 form-group mt-3">
                                <label><?php echo lang($label); ?> (PDF) <span class="cx-hint" style="display:inline">(<?php echo lang('ui_optional'); ?>)</span>:</label>
                                <div class="cx-file">
                                    <label class="cx-file-btn" for="<?php echo $field; ?>"><?php echo lang('ui_choose_file'); ?></label>
                                    <input type="file" id="<?php echo $field; ?>" name="<?php echo $field; ?>" accept="application/pdf,.pdf"
                                           onchange="this.parentNode.querySelector('.cx-file-name').textContent = this.files.length ? this.files[0].name : '<?php echo lang('ui_no_file'); ?>'">
                                    <span class="cx-file-name">
                                        <?php if ($existing): ?>
                                            <a href="<?php echo base_url($existing); ?>" target="_blank" rel="noopener"><?php echo lang('ui_view_uploaded'); ?></a>
                                        <?php else: ?>
                                            <?php echo lang('ui_no_file'); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <?php if (!empty($upload_errors[$field])): ?><div class="text-danger"><?php echo htmlspecialchars($upload_errors[$field]); ?></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cx-actions">
                        <button type="submit" class="btn btn-primary"><?php echo lang('next_menu'); ?></button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>

<?php include('incs/footer.php'); ?>
