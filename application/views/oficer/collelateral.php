<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$loan_id = (int) $loan_attach->loan_id;
$opt = $col_options;
$old = $this->session->flashdata('col_old');
$old = is_array($old) ? $old : array();
$err = $this->session->flashdata('col_errors');
$err = is_array($err) ? $err : array();
$v = function ($k) use ($old) { return isset($old[$k]) ? html_escape($old[$k]) : ''; };
$bad = function ($k) use ($err) { return isset($err[$k]) ? ' is-invalid' : ''; };
$msg = function ($k) use ($err) { return isset($err[$k]) ? '<div class="cl-err">' . html_escape($err[$k]) . '</div>' : ''; };
$sel = function ($k, $val) use ($old) { return isset($old[$k]) && (string) $old[$k] === (string) $val ? ' selected' : ''; };
// Label for a stored value (old rows may contain free text).
$label = function ($group, $val) use ($opt) {
    return isset($opt[$group][$val]) ? lang($opt[$group][$val]) : (string) $val;
};
?>
<style>
    .cl-title { font-size: 30px; font-weight: 800; color: var(--text); margin: 0; }
    .cl-subtitle { color: var(--muted); margin: 4px 0 22px; font-size: 15px; }
    .cl-alert { display: flex; gap: 14px; align-items: flex-start; padding: 18px 22px; border-radius: 12px; margin-bottom: 26px; position: relative;
        background: var(--primary-soft); border: 1px solid rgba(6,182,212,.35); }
    .cl-alert.err { background: #fef2f2; border-color: #fecaca; }
    html[data-theme="dark"] .cl-alert.err { background: rgba(220,38,38,.12); border-color: rgba(220,38,38,.4); }
    .cl-alert .ic { color: var(--primary-600); margin-top: 2px; }
    .cl-alert.err .ic { color: #dc2626; }
    .cl-alert .ic .ui-icon, .cl-alert .ic svg { width: 22px; height: 22px; }
    .cl-alert strong { display: block; color: var(--text); }
    .cl-alert span, .cl-alert li { color: var(--text-2); }
    .cl-alert ul { margin: 4px 0 0 18px; padding: 0; }
    .cl-alert .x { position: absolute; right: 14px; top: 14px; width: 32px; height: 32px; border-radius: 8px; border: 0;
        background: var(--surface); color: var(--primary-600); cursor: pointer; }
    .cl-card { background: var(--surface); border: 1px solid var(--text); border-radius: 12px; padding: 30px 30px 26px; margin-bottom: 26px; }
    html[data-theme="dark"] .cl-card { border-color: var(--border); }
    .cl-card h2 { font-size: 1.5rem; font-weight: 800; color: var(--text); margin: 0 0 24px; }
    .cl-card label { font-weight: 600; color: var(--text); margin-bottom: 8px; }
    .cl-card .form-control { height: 52px; font-size: 15px; }
    .cl-card .form-control.is-invalid { border-color: #dc2626; }
    .cl-err { color: #dc2626; font-size: .875rem; margin-top: 6px; }
    .cl-actions { border-top: 1px solid var(--border); margin-top: 18px; padding-top: 28px; text-align: center; }
    .cl-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
    .cl-actions .btn { min-width: 90px; display: inline-flex; align-items: center; justify-content: center; height: 46px; font-weight: 600; font-size: 16px; }
    .cl-table { width: 100%; }
    .cl-table th { background: var(--surface-2); text-transform: uppercase; font-size: .8rem; font-weight: 700; padding: 14px 16px; color: var(--text); white-space: nowrap; }
    .cl-table td { padding: 12px 16px; border-top: 1px solid var(--border); color: var(--text-2); vertical-align: middle; }
    .cl-table td.empty { text-align: center; }
    .cl-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .cl-badge.yes { background: #dcfce7; color: #166534; }
    .cl-badge.no { background: #fee2e2; color: #991b1b; }
    .cl-thumb { width: 54px; height: 54px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); max-width: none; }
    .cl-act { display: inline-flex; gap: 6px; }
    .cl-act a { padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: .85rem; text-decoration: none !important; }
    .cl-act .ed { background: var(--primary-soft); color: var(--primary-soft-text); }
    .cl-act .dl { background: #fee2e2; color: #b91c1c; }
    .cl-next { display: flex; justify-content: flex-end; margin-top: 22px; }
    .cl-next .btn { height: 46px; font-weight: 600; min-width: 160px; }
</style>

<div id="main-content">
    <div class="container-fluid">
        <h1 class="cl-title"><?php echo lang('ui_col_title'); ?></h1>
        <p class="cl-subtitle"><?php echo lang('ui_col_sub'); ?></p>

        <?php if ($m = $this->session->flashdata('massage')): ?>
            <div class="cl-alert" id="clAlert">
                <div class="ic"><?php echo ui_icon('check-circle'); ?></div>
                <div><strong><?php echo lang('ui_success'); ?></strong><span><?php echo html_escape($m); ?></span></div>
                <button type="button" class="x" onclick="document.getElementById('clAlert').remove()" aria-label="Close">&times;</button>
            </div>
        <?php endif; ?>
        <?php if ($e = $this->session->flashdata('error')): ?>
            <div class="cl-alert err">
                <div class="ic"><?php echo ui_icon('alert-circle'); ?></div>
                <div><strong><?php echo lang('ui_form_errors_title'); ?></strong><span><?php echo $e; ?></span></div>
            </div>
        <?php endif; ?>
        <?php if ($err): ?>
            <div class="cl-alert err">
                <div class="ic"><?php echo ui_icon('alert-circle'); ?></div>
                <div><strong><?php echo lang('ui_form_errors_title'); ?></strong>
                    <ul><?php foreach ($err as $x): ?><li><?php echo html_escape($x); ?></li><?php endforeach; ?></ul></div>
            </div>
        <?php endif; ?>

        <div class="cl-card">
            <h2><?php echo lang('ui_col_form_title'); ?></h2>
            <?php echo form_open("oficer/create_colateral/{$loan_id}", array('id' => 'colForm', 'novalidate' => 'novalidate')); ?>
            <div class="row">
                <div class="col-lg-4 col-md-6 form-group">
                    <label for="description">* <?php echo lang('ui_col_name'); ?>:</label>
                    <input type="text" class="form-control<?php echo $bad('description'); ?>" id="description" name="description" value="<?php echo $v('description'); ?>" placeholder="<?php echo lang('ui_col_name_ph'); ?>" autocomplete="off" required>
                    <?php echo $msg('description'); ?>
                </div>
                <div class="col-lg-4 col-md-6 form-group">
                    <label for="co_condition">* <?php echo lang('ui_col_condition'); ?>:</label>
                    <select class="form-control<?php echo $bad('co_condition'); ?>" id="co_condition" name="co_condition" required>
                        <option value=""><?php echo lang('ui_col_condition_ph'); ?></option>
                        <?php foreach ($opt['condition'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $sel('co_condition', $val); ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php echo $msg('co_condition'); ?>
                </div>
                <div class="col-lg-4 col-md-6 form-group">
                    <label for="co_type">* <?php echo lang('ui_col_type'); ?>:</label>
                    <select class="form-control<?php echo $bad('co_type'); ?>" id="co_type" name="co_type" required>
                        <option value=""><?php echo lang('ui_col_type_ph'); ?></option>
                        <?php foreach ($opt['type'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $sel('co_type', $val); ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php echo $msg('co_type'); ?>
                </div>
                <div class="col-lg-4 col-md-6 form-group">
                    <label for="co_submitted">* <?php echo lang('ui_col_submitted'); ?></label>
                    <select class="form-control<?php echo $bad('co_submitted'); ?>" id="co_submitted" name="co_submitted" required>
                        <option value=""><?php echo lang('ui_col_choose'); ?></option>
                        <?php foreach ($opt['submitted'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $sel('co_submitted', $val); ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php echo $msg('co_submitted'); ?>
                </div>
                <div class="col-lg-4 col-md-6 form-group">
                    <label for="value">* <?php echo lang('ui_col_value'); ?>:</label>
                    <input type="text" inputmode="numeric" data-money class="form-control<?php echo $bad('value'); ?>" id="value" name="value" value="<?php echo $v('value'); ?>" placeholder="<?php echo lang('ui_col_value_ph'); ?>" autocomplete="off" required>
                    <?php echo $msg('value'); ?>
                </div>
            </div>
            <div class="cl-actions">
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_save'); ?></button>
                <?php if (!empty($collateral)): ?>
                    <!-- Collateral already registered: the officer can move on. -->
                    <a href="<?php echo base_url("oficer/finish_loan_application/{$loan_id}"); ?>" class="btn btn-success"><?php echo lang('ui_col_finish'); ?> &rarr;</a>
                <?php endif; ?>
            </div>
            <?php echo form_close(); ?>
        </div>

        <div class="cl-card">
            <h2><?php echo lang('ui_col_list_title'); ?></h2>
            <div class="table-responsive">
                <table class="cl-table">
                    <thead><tr>
                        <th>#</th>
                        <th><?php echo lang('ui_col_name'); ?></th>
                        <th><?php echo lang('ui_col_condition'); ?></th>
                        <th><?php echo lang('ui_col_type'); ?></th>
                        <th><?php echo lang('ui_col_in_office'); ?></th>
                        <th><?php echo lang('ui_col_value'); ?></th>
                        <th><?php echo $this->lang->line('picture_menu'); ?></th>
                        <th></th>
                    </tr></thead>
                    <tbody>
                    <?php if (empty($collateral)): ?>
                        <tr><td colspan="8" class="empty"><?php echo lang('ui_col_none'); ?></td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($collateral as $c): $cid = (int) $c->col_id; ?>
                        <tr>
                            <td><?php echo $no++; ?>.</td>
                            <td><?php echo html_escape($c->description); ?></td>
                            <td><?php echo html_escape($label('condition', $c->co_condition)); ?></td>
                            <td><?php echo $c->co_type ? html_escape($label('type', $c->co_type)) : '&mdash;'; ?></td>
                            <td>
                                <?php if ($c->co_submitted === 'yes' || $c->co_submitted === 'no'): ?>
                                    <span class="cl-badge <?php echo $c->co_submitted; ?>"><?php echo lang($c->co_submitted === 'yes' ? 'ui_yes' : 'ui_no'); ?></span>
                                <?php else: ?>&mdash;<?php endif; ?>
                            </td>
                            <td>TZS <?php echo number_format((float) $c->value); ?></td>
                            <td>
                                <a href="#" data-toggle="modal" data-target="#colPic<?php echo $cid; ?>">
                                    <?php if (!empty($c->file_name)): ?>
                                        <img src="<?php echo base_url('assets/img/' . rawurlencode($c->file_name)); ?>" class="cl-thumb" alt="">
                                    <?php else: ?>
                                        <?php echo lang('ui_col_add_picture'); ?>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td>
                                <span class="cl-act">
                                    <a href="#" class="ed" data-toggle="modal" data-target="#colEdit<?php echo $cid; ?>"><?php echo lang('ui_edit'); ?></a>
                                    <a href="<?php echo base_url("oficer/delete_colateral/{$loan_id}/{$cid}"); ?>" class="dl" onclick="return confirm(<?php echo html_escape(json_encode(lang('ui_col_delete_confirm'))); ?>)"><?php echo lang('ui_delete'); ?></a>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($collateral as $c): $cid = (int) $c->col_id; ?>
<!-- Edit collateral -->
<div class="modal fade" id="colEdit<?php echo $cid; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title"><?php echo lang('ui_edit'); ?></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <?php echo form_open("oficer/modify_colateral/{$loan_id}/{$cid}"); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label>* <?php echo lang('ui_col_name'); ?>:</label>
                    <input type="text" class="form-control" name="description" value="<?php echo html_escape($c->description); ?>" required>
                </div>
                <div class="form-group">
                    <label>* <?php echo lang('ui_col_condition'); ?>:</label>
                    <select class="form-control" name="co_condition" required>
                        <option value=""><?php echo lang('ui_col_condition_ph'); ?></option>
                        <?php foreach ($opt['condition'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $c->co_condition === $val ? ' selected' : ''; ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>* <?php echo lang('ui_col_type'); ?>:</label>
                    <select class="form-control" name="co_type" required>
                        <option value=""><?php echo lang('ui_col_type_ph'); ?></option>
                        <?php foreach ($opt['type'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $c->co_type === $val ? ' selected' : ''; ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>* <?php echo lang('ui_col_submitted'); ?></label>
                    <select class="form-control" name="co_submitted" required>
                        <option value=""><?php echo lang('ui_col_choose'); ?></option>
                        <?php foreach ($opt['submitted'] as $val => $key): ?>
                            <option value="<?php echo $val; ?>"<?php echo $c->co_submitted === $val ? ' selected' : ''; ?>><?php echo lang($key); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>* <?php echo lang('ui_col_value'); ?>:</label>
                    <input type="text" inputmode="numeric" data-money class="form-control" name="value" value="<?php echo number_format((float) $c->value); ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_cancel'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_save'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- Collateral picture -->
<div class="modal fade" id="colPic<?php echo $cid; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title"><?php echo $this->lang->line('picture_menu'); ?></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <?php echo form_open_multipart("oficer/modify_colateral_picture/{$loan_id}/{$cid}"); ?>
            <div class="modal-body">
                <?php if (!empty($c->file_name)): ?>
                    <img src="<?php echo base_url('assets/img/' . rawurlencode($c->file_name)); ?>" alt="" style="max-width:100%;border-radius:8px;margin-bottom:12px;">
                <?php endif; ?>
                <input type="file" class="form-control" name="file_name" accept="image/*" capture="environment" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_cancel'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_save'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include('incs/footer.php'); ?>

<script>
// Collateral value: thousand separators while typing; digits only are sent.
(function () {
    function digits(v) { return String(v || '').replace(/[^0-9]/g, ''); }
    function fmt(v) { var d = digits(v).replace(/^0+(?=\d)/, ''); return d ? Number(d).toLocaleString('en-US') : ''; }
    document.querySelectorAll('input[data-money]').forEach(function (el) {
        el.value = fmt(el.value);
        el.addEventListener('input', function () {
            var before = el.value.length, pos = el.selectionStart;
            el.value = fmt(el.value);
            var p = Math.max(0, pos + (el.value.length - before));
            try { el.setSelectionRange(p, p); } catch (e) {}
        });
        if (el.form) el.form.addEventListener('submit', function () { el.value = digits(el.value); });
    });
})();
</script>
