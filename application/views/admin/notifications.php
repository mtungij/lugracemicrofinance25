<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// Simamia Taarifa: recipients + the notifications each gets (Admin::notifications).
$e = function ($v) { return html_escape((string) $v); };
$o = function ($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
$so = function ($k, $d = '') use ($sold) { return isset($sold[$k]) ? $sold[$k] : $d; };
$err = function ($k, $list = null) use ($errors) { $list = $list === null ? $errors : $list; return isset($list[$k]) ? '<div class="nt-err">' . html_escape($list[$k]) . '</div>' : ''; };
$bad = function ($k, $list = null) use ($errors) { $list = $list === null ? $errors : $list; return isset($list[$k]) ? ' is-invalid' : ''; };
$branch_name = array();
foreach ($branches as $b) { $branch_name[(int) $b->blanch_id] = $b->blanch_name; }
$position_name = array();
foreach ($positions as $p) { $position_name[(int) $p->position_id] = $p->position; }
$rec = array();
foreach ($recipients as $r) { $rec[(int) $r->nr_id] = $r; }
$ids_of = function ($csv) { $csv = trim((string) $csv); return $csv === '' ? array() : array_map('intval', explode(',', $csv)); };
$scope_text = function ($ids) use ($branch_name) {
    if (!$ids) { return lang('ui_ns_all_company'); }
    $n = array(); foreach ($ids as $id) { if (isset($branch_name[$id])) { $n[] = $branch_name[$id]; } }
    return implode(', ', $n);
};
$channels_of = function ($r) { return notify_recipient_channels($r); };
$channel_label = function ($chs) { return implode(' + ', array_map(function ($c) { return $c === 'sms' ? 'SMS' : 'WhatsApp'; }, $chs)); };
$role_of = function ($r) use ($position_name) {
    if ($r->kind === 'group') { return lang('ui_nt_kind_group'); }
    return isset($position_name[(int) $r->position_id]) ? $position_name[(int) $r->position_id] : '-';
};
$type_label = function ($t) use ($events, $reports) {
    if (isset($reports[$t])) { return lang($reports[$t]['label']); }
    return isset($events[$t]) ? lang($events[$t]) : $t;
};
// Recipient form state (after a failed save, or a fresh form).
$editing = (int) $o('nr_id', 0);
$f_kind = $o('kind', 'phone');
$f_channel = $o('channel', 'sms');
$f_all = $old ? (bool) $o('all_branches', false) : true;
$f_branches = array_map('intval', (array) $o('blanch_ids', array()));
// Notification form state.
$s_editing = (int) $so('sub_id', 0);
$s_types = (array) $so('types', array());
$s_all = $sold ? (bool) $so('all_branches', false) : true;
$s_branches = array_map('intval', (array) $so('blanch_ids', array()));
$s_nr = (int) $so('nr_id', 0);
$s_kind = $s_nr && isset($rec[$s_nr]) && $rec[$s_nr]->kind === 'group' ? 'group' : 'phone';
$report_subs = array_filter($subs, function ($s) use ($reports) { return isset($reports[$s->type]); });
$event_subs = array_filter($subs, function ($s) use ($reports) { return !isset($reports[$s->type]); });
?>
<style>
.nt-page { padding-top: 24px; }
.nt-page h3 { font-weight: 800; color: var(--text, #111827); margin: 0 0 4px; }
.nt-page .nt-sub { color: var(--muted, #6b7280); margin-bottom: 22px; }
.nt-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 26px 28px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); margin-bottom: 22px; }
.nt-card h4 { font-weight: 800; color: var(--text, #111827); margin-bottom: 4px; }
.nt-card .nt-hint, .nt-hint { color: var(--muted, #6b7280); font-size: .84rem; }
.nt-card > .nt-hint { margin-bottom: 18px; }
.nt-card label.nt-l { font-weight: 700; color: var(--text, #111827); margin-bottom: 6px; display: block; }
.nt-card .form-control { height: 46px; border-radius: 8px; }
.nt-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px 22px; }
@media (max-width: 991px) { .nt-grid { grid-template-columns: 1fr; } }
.nt-field { margin-bottom: 18px; }
.nt-err { color: #ef4444; font-size: .82rem; margin-top: 5px; }
.nt-radios { display: flex; gap: 22px; flex-wrap: wrap; }
.nt-radios label { display: flex; align-items: center; gap: 8px; font-weight: 500; margin: 0; cursor: pointer; color: var(--text, #111827); }
.nt-radios input, .nt-checks input, .nt-br input { accent-color: #0891b2; width: 17px; height: 17px; margin: 0; }
.nt-checks { border: 1px solid var(--border, #d1d5db); border-radius: 10px; padding: 12px 14px; }
.nt-checks h6 { font-size: .74rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #0891b2; margin: 4px 0 8px; }
.nt-checks h6:not(:first-child) { margin-top: 14px; }
.nt-checks label { display: flex; align-items: center; gap: 10px; font-weight: 500; margin: 0 0 8px; cursor: pointer; color: var(--text, #111827); }
.nt-branches { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 12px; border: 1px solid var(--border, #d1d5db); border-radius: 10px; padding: 10px 12px; max-height: 200px; overflow: auto; margin-top: 8px; }
.nt-br { display: flex !important; align-items: center; gap: 8px; font-weight: 500 !important; margin: 0 !important; color: var(--text, #111827); }
.nt-btns { display: flex; gap: 8px; justify-content: center; border-top: 1px solid var(--border, #e5e7eb); padding-top: 18px; margin-top: 8px; }
.nt-btns .btn { border-radius: 8px; font-weight: 600; padding: 9px 26px; }
.nt-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid var(--border, #e5e7eb); border-radius: 12px; overflow: hidden; }
.nt-table th { background: var(--surface-2, #f8fafc); color: var(--muted, #6b7280); font-size: .72rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; padding: 12px 14px; border-bottom: 1px solid var(--border, #e5e7eb); }
.nt-table td { padding: 13px 14px; border-bottom: 1px solid var(--border, #e5e7eb); vertical-align: middle; color: var(--text, #111827); font-size: .9rem; }
.nt-table tr:last-child td { border-bottom: 0; }
.nt-table tr.nt-group td { background: rgba(8,145,178,.06); color: #0891b2; font-weight: 800; font-size: .75rem; letter-spacing: .04em; text-transform: uppercase; padding: 9px 14px; }
.nt-table tr.off td { opacity: .55; }
.nt-table small { display: block; color: var(--muted, #6b7280); font-size: .76rem; }
.nt-pill { display: inline-block; border-radius: 999px; padding: 3px 10px; font-size: .74rem; font-weight: 700; background: #ecfeff; color: #0e7490; }
.nt-pill.grp { background: #dcfce7; color: #047857; } .nt-pill.pdf { background: #fee2e2; color: #b91c1c; }
.nt-pill.ok { background: #dcfce7; color: #047857; } .nt-pill.off { background: #f3f4f6; color: #6b7280; } .nt-pill.fail { background: #fee2e2; color: #b91c1c; }
html[data-theme="dark"] .nt-pill { background: rgba(8,145,178,.18); color: #67e8f9; }
html[data-theme="dark"] .nt-pill.grp, html[data-theme="dark"] .nt-pill.ok { background: rgba(16,185,129,.18); color: #6ee7b7; }
html[data-theme="dark"] .nt-pill.pdf, html[data-theme="dark"] .nt-pill.fail { background: rgba(239,68,68,.18); color: #fca5a5; }
.nt-acts { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
.nt-acts form { margin: 0; }
.nt-acts .btn { border-radius: 7px; font-size: .78rem; padding: 5px 10px; white-space: nowrap; }
.nt-filters { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin: 12px 0; }
@media (max-width: 767px) { .nt-filters { grid-template-columns: 1fr; } .nt-branches { grid-template-columns: 1fr; } }
.nt-empty { text-align: center; color: var(--muted, #6b7280); padding: 26px 0; }
.nt-scope-empty { color: var(--muted, #6b7280); padding-top: 10px; }
</style>

<div id="main-content">
    <div class="container-fluid nt-page">
        <?php if ($m = $this->session->flashdata('massage')): ?><div class="alert alert-success"><?php echo $m; ?></div><?php endif; ?>
        <?php if ($m = $this->session->flashdata('error')): ?><div class="alert alert-danger"><?php echo $m; ?></div><?php endif; ?>

        <h3><?php echo lang('ui_nt_title'); ?></h3>
        <div class="nt-sub"><?php echo lang('ui_nt_sub'); ?></div>
        <?php if (!$wa_ready): ?><div class="alert alert-warning"><?php echo lang('ui_nt_wa_not_ready'); ?> <a href="<?php echo base_url('admin/company_settings'); ?>"><?php echo lang('ui_cs_title'); ?></a></div><?php endif; ?>

        <!-- 1. Register a recipient -->
        <div class="nt-card" id="recipient">
            <h4 id="ntFormTitle"><?php echo lang($editing ? 'ui_nt_edit' : 'ui_nt_add'); ?></h4>
            <div class="nt-hint"><?php echo lang('ui_nt_add_hint'); ?></div>
            <?php echo form_open('admin/notification_save', array('id' => 'ntForm', 'novalidate' => 'novalidate')); ?>
                <input type="hidden" name="nr_id" id="ntId" value="<?php echo $editing ?: ''; ?>">
                <div class="nt-field">
                    <label class="nt-l">* <?php echo lang('ui_nt_kind'); ?></label>
                    <div class="nt-radios">
                        <label><input type="radio" name="kind" value="phone"<?php echo $f_kind !== 'group' ? ' checked' : ''; ?>> <?php echo lang('ui_nt_kind_phone'); ?></label>
                        <label><input type="radio" name="kind" value="group"<?php echo $f_kind === 'group' ? ' checked' : ''; ?>> <?php echo lang('ui_nt_kind_group'); ?></label>
                    </div>
                </div>

                <div class="nt-grid nt-field" data-kind="phone">
                    <div>
                        <label class="nt-l">* <?php echo lang('ui_nt_name'); ?></label>
                        <input type="text" name="name" id="ntName" class="form-control<?php echo $bad('name'); ?>" maxlength="100" value="<?php echo $e($f_kind === 'group' ? '' : $o('name')); ?>" placeholder="<?php echo lang('ui_nt_name_ph'); ?>">
                        <?php echo $err('name'); ?>
                    </div>
                    <div>
                        <label class="nt-l">* <?php echo lang('ui_nt_phone'); ?></label>
                        <input name="phone" id="ntPhone" class="form-control<?php echo $bad('phone'); ?>" value="<?php echo $e($o('phone')); ?>" placeholder="07XXXXXXXX" <?php echo tz_phone_attrs(); ?>>
                        <?php echo $err('phone'); ?>
                    </div>
                    <div>
                        <label class="nt-l">* <?php echo lang('ui_nt_position'); ?></label>
                        <select name="position_id" id="ntPosition" class="form-control<?php echo $bad('position_id'); ?>">
                            <option value=""><?php echo lang('ui_nt_position_pick'); ?></option>
                            <?php foreach ($positions as $p): ?>
                            <option value="<?php echo (int) $p->position_id; ?>"<?php echo (int) $o('position_id', 0) === (int) $p->position_id ? ' selected' : ''; ?>><?php echo $e($p->position); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo $err('position_id'); ?>
                    </div>
                </div>

                <div class="nt-field" data-kind="group">
                    <label class="nt-l">* <?php echo lang('ui_nt_group'); ?></label>
                    <div class="d-flex" style="gap:8px">
                        <select name="wa_group" id="ntGroup" class="form-control<?php echo $bad('wa_group'); ?>" data-current="<?php echo $e($o('wa_group')); ?>">
                            <option value=""><?php echo lang('ui_nt_group_pick'); ?></option>
                            <?php if ($o('wa_group')): ?><option value="<?php echo $e($o('wa_group')); ?>" selected><?php echo $e($o('name') ?: $o('wa_group')); ?></option><?php endif; ?>
                        </select>
                        <button type="button" class="btn btn-light border" id="ntGroupLoad" style="white-space:nowrap"><?php echo lang('ui_nt_group_load'); ?></button>
                    </div>
                    <input type="hidden" name="name" id="ntGroupName" value="<?php echo $e($f_kind === 'group' ? $o('name') : ''); ?>" disabled>
                    <div class="nt-hint" id="ntGroupMsg"><?php echo lang('ui_nt_group_hint'); ?></div>
                    <?php echo $err('wa_group'); ?>
                </div>

                <div class="nt-field" data-kind="phone">
                    <label class="nt-l">* <?php echo lang('ui_nt_channel'); ?></label>
                    <div class="nt-radios">
                        <?php foreach (array('sms' => 'SMS', 'whatsapp' => 'WhatsApp', 'both' => 'SMS + WhatsApp') as $ck => $cl): ?>
                        <label><input type="radio" name="channel" value="<?php echo $ck; ?>"<?php echo $f_channel === $ck ? ' checked' : ''; ?>> <?php echo $cl; ?></label>
                        <?php endforeach; ?>
                    </div>
                    <div class="nt-hint" style="margin-top:6px"><?php echo lang('ui_nt_channel_hint'); ?></div>
                    <?php echo $err('channel'); ?>
                </div>

                <div class="nt-field">
                    <label class="nt-l"><?php echo lang('ui_nt_branches'); ?></label>
                    <div class="nt-radios"><label><input type="checkbox" name="all_branches" value="1" id="ntAll"<?php echo $f_all ? ' checked' : ''; ?>> <?php echo lang('ui_nt_all_branches'); ?></label></div>
                    <div class="nt-branches" id="ntBranches"<?php echo $f_all ? ' style="display:none"' : ''; ?>>
                        <?php foreach ($branches as $b): ?>
                        <label class="nt-br"><input type="checkbox" name="blanch_ids[]" value="<?php echo (int) $b->blanch_id; ?>"<?php echo in_array((int) $b->blanch_id, $f_branches, true) ? ' checked' : ''; ?>> <?php echo $e($b->blanch_name); ?></label>
                        <?php endforeach; ?>
                    </div>
                    <?php echo $err('blanch_ids'); ?>
                </div>

                <div class="nt-btns">
                    <button type="button" class="btn btn-light border" id="ntReset"<?php echo $editing ? '' : ' style="display:none"'; ?>><?php echo lang('ui_nt_cancel_edit'); ?></button>
                    <button type="submit" class="btn btn-primary"><?php echo lang('ui_nt_save'); ?></button>
                </div>
            <?php echo form_close(); ?>
        </div>

        <!-- 2. Recipients -->
        <div class="nt-card" id="recipients">
            <h4><?php echo lang('ui_nt_list'); ?> (<?php echo count($recipients); ?>)</h4>
            <div class="nt-hint"><?php echo lang('ui_nt_list_hint'); ?></div>
            <?php if (!$recipients): ?><div class="nt-empty"><?php echo lang('ui_nt_none'); ?></div><?php else: ?>
            <div class="table-responsive">
            <table class="nt-table">
                <thead><tr><th><?php echo lang('ui_nt_col_recipient'); ?></th><th><?php echo lang('ui_nt_col_role'); ?></th><th><?php echo lang('ui_nt_col_channel'); ?></th><th><?php echo lang('ui_nt_branches'); ?></th><th><?php echo lang('ui_nt_col_count'); ?></th><th><?php echo lang('ui_nt_col_state'); ?></th><th></th></tr></thead>
                <tbody>
                <?php foreach ($recipients as $r): $rb = $ids_of($r->blanch_ids); $chs = $channels_of($r);
                    $n_subs = count(array_filter($subs, function ($s) use ($r) { return (int) $s->nr_id === (int) $r->nr_id; })); ?>
                <tr class="<?php echo $r->active ? '' : 'off'; ?>">
                    <td><b><?php echo $e($r->name); ?></b><small><?php echo $r->kind === 'group' ? $e($r->wa_group) : $e($r->phone); ?></small></td>
                    <td><span class="nt-pill<?php echo $r->kind === 'group' ? ' grp' : ''; ?>"><?php echo $e($role_of($r)); ?></span></td>
                    <td><?php echo $e($channel_label($chs)); ?></td>
                    <td><?php echo $e($scope_text($rb)); ?></td>
                    <td><?php echo $n_subs; ?></td>
                    <td><span class="nt-pill <?php echo $r->active ? 'ok' : 'off'; ?>"><?php echo lang($r->active ? 'ui_nt_active' : 'ui_nt_paused_lbl'); ?></span></td>
                    <td>
                        <div class="nt-acts">
                            <button type="button" class="btn btn-outline-primary nt-edit"
                                data-id="<?php echo (int) $r->nr_id; ?>" data-kind="<?php echo $e($r->kind); ?>" data-name="<?php echo $e($r->name); ?>"
                                data-phone="<?php echo $e($r->phone); ?>" data-group="<?php echo $e($r->wa_group); ?>" data-position="<?php echo (int) $r->position_id; ?>"
                                data-channel="<?php echo count($chs) > 1 ? 'both' : $e($chs[0]); ?>" data-branches="<?php echo $e(implode(',', $rb)); ?>"><?php echo lang('ui_nt_edit_btn'); ?></button>
                            <?php $acts = array();
                            if ($r->kind !== 'group') { $acts['test_sms'] = array('btn-outline-secondary', 'ui_nt_test'); }
                            $acts['test_whatsapp'] = array('btn-outline-success', 'ui_nt_test_wa');
                            $acts['toggle'] = array('btn-outline-warning', $r->active ? 'ui_nt_pause' : 'ui_nt_resume');
                            $acts['delete'] = array('btn-outline-danger', 'ui_nt_delete');
                            foreach ($acts as $do => $b): ?>
                            <?php echo form_open('admin/notification_action/' . (int) $r->nr_id, $do === 'delete' ? array('class' => 'nt-del', 'data-q' => lang('ui_nt_delete_help')) : array()); ?>
                                <input type="hidden" name="do" value="<?php echo $do; ?>">
                                <button type="submit" class="btn <?php echo $b[0]; ?>"><?php echo lang($b[1]); ?></button>
                            <?php echo form_close(); ?>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- 3. Give a recipient notifications -->
        <div class="nt-card" id="subscribe">
            <h4 id="nsFormTitle"><?php echo lang($s_editing ? 'ui_ns_edit' : 'ui_ns_title'); ?></h4>
            <div class="nt-hint"><?php echo lang('ui_ns_hint'); ?></div>
            <?php echo form_open('admin/notification_sub_save', array('id' => 'nsForm', 'novalidate' => 'novalidate')); ?>
                <input type="hidden" name="sub_id" id="nsId" value="<?php echo $s_editing ?: ''; ?>">
                <div class="nt-field">
                    <div class="nt-radios">
                        <label><input type="radio" name="ns_kind" value="phone"<?php echo $s_kind === 'phone' ? ' checked' : ''; ?>> <?php echo lang('ui_ns_kind_phone'); ?></label>
                        <label><input type="radio" name="ns_kind" value="group"<?php echo $s_kind === 'group' ? ' checked' : ''; ?>> <?php echo lang('ui_nt_kind_group'); ?></label>
                    </div>
                </div>
                <div class="nt-grid">
                    <div class="nt-field">
                        <label class="nt-l">* <?php echo lang('ui_ns_recipient'); ?></label>
                        <select name="nr_id" id="nsRecipient" class="form-control<?php echo $bad('nr_id', $serrors); ?>">
                            <option value=""><?php echo lang('ui_ns_recipient_pick'); ?></option>
                            <?php foreach ($recipients as $r): ?>
                            <option value="<?php echo (int) $r->nr_id; ?>" data-kind="<?php echo $e($r->kind); ?>" data-branches="<?php echo $e(implode(',', $ids_of($r->blanch_ids))); ?>"
                                data-wa="<?php echo in_array('whatsapp', $channels_of($r), true) ? 1 : 0; ?>"<?php echo $s_nr === (int) $r->nr_id ? ' selected' : ''; ?>><?php echo $e($r->name . ' — ' . $role_of($r) . ($r->active ? '' : ' (' . lang('ui_nt_paused_lbl') . ')')); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo $err('nr_id', $serrors); ?>
                        <div class="nt-hint" id="nsNoWa" style="display:none;color:#b45309"><?php echo lang('ui_ns_no_wa_hint'); ?></div>
                    </div>
                    <div class="nt-field">
                        <label class="nt-l">* <?php echo lang('ui_ns_types'); ?></label>
                        <div class="nt-checks<?php echo $bad('types', $serrors); ?>">
                            <h6><?php echo lang('ui_ns_group_reports'); ?></h6>
                            <?php foreach ($reports as $k => $rp): ?>
                            <label><input type="checkbox" name="types[]" value="<?php echo $k; ?>" data-report="1"<?php echo in_array($k, $s_types, true) ? ' checked' : ''; ?>> <?php echo lang($rp['label']); ?></label>
                            <?php endforeach; ?>
                            <h6><?php echo lang('ui_ns_group_events'); ?></h6>
                            <?php foreach ($events as $k => $lbl): ?>
                            <label><input type="checkbox" name="types[]" value="<?php echo $k; ?>"<?php echo in_array($k, $s_types, true) ? ' checked' : ''; ?>> <?php echo lang($lbl); ?></label>
                            <?php endforeach; ?>
                        </div>
                        <?php echo $err('types', $serrors); ?>
                    </div>
                    <div>
                        <div class="nt-field">
                            <label class="nt-l"><?php echo lang('ui_ns_scope'); ?></label>
                            <div id="nsScopeEmpty" class="nt-scope-empty"><?php echo lang('ui_ns_pick_first'); ?></div>
                            <div id="nsScope" style="display:none">
                                <div class="nt-radios" id="nsAllWrap"><label><input type="checkbox" name="s_all_branches" value="1" id="nsAll"<?php echo $s_all ? ' checked' : ''; ?>> <?php echo lang('ui_nt_all_branches'); ?></label></div>
                                <div class="nt-branches" id="nsBranches">
                                    <?php foreach ($branches as $b): ?>
                                    <label class="nt-br" data-id="<?php echo (int) $b->blanch_id; ?>"><input type="checkbox" name="s_blanch_ids[]" value="<?php echo (int) $b->blanch_id; ?>"<?php echo in_array((int) $b->blanch_id, $s_branches, true) ? ' checked' : ''; ?>> <?php echo $e($b->blanch_name); ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php echo $err('s_blanch_ids', $serrors); ?>
                        </div>
                        <div class="nt-field" id="nsTimeWrap">
                            <label class="nt-l">* <?php echo lang('ui_ns_time'); ?></label>
                            <input type="time" name="send_time" id="nsTime" class="form-control<?php echo $bad('send_time', $serrors); ?>" value="<?php echo $e($so('send_time', '07:00')); ?>">
                            <div class="nt-hint"><?php echo lang('ui_ns_time_hint'); ?></div>
                            <?php echo $err('send_time', $serrors); ?>
                        </div>
                    </div>
                </div>
                <div class="nt-btns">
                    <button type="button" class="btn btn-light border" id="nsReset"<?php echo $s_editing ? '' : ' style="display:none"'; ?>><?php echo lang('ui_nt_cancel_edit'); ?></button>
                    <button type="submit" class="btn btn-primary"><?php echo lang('ui_nt_save'); ?></button>
                </div>
            <?php echo form_close(); ?>
        </div>

        <!-- 4. Notifications set up -->
        <div class="nt-card" id="subs">
            <h4><?php echo lang('ui_ns_list'); ?></h4>
            <input type="search" class="form-control" id="nfSearch" placeholder="<?php echo lang('ui_ns_search'); ?>" style="margin-top:12px">
            <div class="nt-filters">
                <select class="form-control" id="nfKind"><option value=""><?php echo lang('ui_ns_f_kind'); ?></option><option value="phone"><?php echo lang('ui_ns_kind_phone'); ?></option><option value="group"><?php echo lang('ui_nt_kind_group'); ?></option></select>
                <select class="form-control" id="nfType"><option value=""><?php echo lang('ui_ns_f_type'); ?></option>
                    <?php foreach ($reports as $k => $rp): ?><option value="<?php echo $k; ?>"><?php echo lang($rp['label']); ?></option><?php endforeach; ?>
                    <?php foreach ($events as $k => $lbl): ?><option value="<?php echo $k; ?>"><?php echo lang($lbl); ?></option><?php endforeach; ?>
                </select>
                <select class="form-control" id="nfBranch"><option value=""><?php echo lang('ui_nt_all_branches'); ?></option>
                    <?php foreach ($branches as $b): ?><option value="<?php echo (int) $b->blanch_id; ?>"><?php echo $e($b->blanch_name); ?></option><?php endforeach; ?>
                </select>
                <select class="form-control" id="nfFormat"><option value=""><?php echo lang('ui_ns_f_format'); ?></option><option value="pdf">PDF</option><option value="text"><?php echo lang('ui_ns_text'); ?></option></select>
                <select class="form-control" id="nfState"><option value=""><?php echo lang('ui_ns_f_state'); ?></option><option value="1"><?php echo lang('ui_nt_active'); ?></option><option value="0"><?php echo lang('ui_nt_paused_lbl'); ?></option></select>
            </div>
            <div class="nt-hint" style="margin-bottom:8px"><span id="nfCount"><?php echo count($subs); ?></span> <?php echo lang('ui_ns_count'); ?></div>
            <?php if (!$subs): ?><div class="nt-empty"><?php echo lang('ui_ns_none'); ?></div><?php else: ?>
            <div class="table-responsive">
            <table class="nt-table" id="nfTable">
                <thead><tr><th><?php echo lang('ui_ns_col_type'); ?></th><th><?php echo lang('ui_nt_col_recipient'); ?></th><th><?php echo lang('ui_nt_col_role'); ?></th><th><?php echo lang('ui_ns_col_branch'); ?></th><th><?php echo lang('ui_nt_col_channel'); ?></th><th><?php echo lang('ui_ns_col_schedule'); ?></th><th><?php echo lang('ui_nt_col_state'); ?></th><th></th></tr></thead>
                <tbody>
                <?php foreach (array('ui_ns_group_reports' => $report_subs, 'ui_ns_group_events' => $event_subs) as $glabel => $list): if (!$list) { continue; } ?>
                <tr class="nt-group"><td colspan="8"><?php echo lang($glabel); ?></td></tr>
                <?php foreach ($list as $s): $r = isset($rec[(int) $s->nr_id]) ? $rec[(int) $s->nr_id] : null; if (!$r) { continue; }
                    $is_report = isset($reports[$s->type]); $sb = $ids_of($s->blanch_ids); $chs = $is_report ? array('whatsapp') : $channels_of($r);
                    $live = $s->active && $r->active; $lg = isset($last[$s->sub_id]) ? $last[$s->sub_id] : null; ?>
                <tr class="nf-row<?php echo $live ? '' : ' off'; ?>" data-kind="<?php echo $e($r->kind); ?>" data-type="<?php echo $e($s->type); ?>" data-branches="<?php echo $e(implode(',', $sb)); ?>"
                    data-format="<?php echo $is_report ? 'pdf' : 'text'; ?>" data-state="<?php echo $live ? 1 : 0; ?>" data-text="<?php echo $e(mb_strtolower($type_label($s->type) . ' ' . $r->name . ' ' . $r->phone . ' ' . $role_of($r))); ?>">
                    <td><b><?php echo $e($type_label($s->type)); ?></b></td>
                    <td><?php echo $e($r->name); ?><small><?php echo $r->kind === 'group' ? '' : $e($r->phone); ?></small></td>
                    <td><span class="nt-pill<?php echo $r->kind === 'group' ? ' grp' : ''; ?>"><?php echo $e($role_of($r)); ?></span></td>
                    <td><?php echo $e($scope_text($sb)); ?></td>
                    <td><?php echo $e($channel_label($chs)); ?><?php if ($is_report): ?><br><span class="nt-pill pdf">PDF</span><?php endif; ?></td>
                    <td><?php if ($is_report): $t = substr($s->send_time, 0, 5); ?>
                        <?php echo sprintf(lang('ui_ns_daily_at'), $t); ?>
                        <?php if ($live): ?><small><?php echo lang('ui_ns_next'); ?>: <?php echo date('d/m/Y H:i', notify_next_run($s)); ?></small><?php endif; ?>
                        <?php else: ?><?php echo lang('ui_ns_instant'); ?><?php endif; ?></td>
                    <td><span class="nt-pill <?php echo $live ? 'ok' : 'off'; ?>"><?php echo lang($live ? 'ui_nt_active' : 'ui_nt_paused_lbl'); ?></span>
                        <?php if ($lg): ?><small title="<?php echo $e($lg->detail); ?>"><?php echo lang('ui_ns_last'); ?>: <span class="<?php echo $lg->status === 'sent' ? '' : 'text-danger'; ?>"><?php echo $e(lang('ui_ns_st_' . $lg->status) ?: $lg->status); ?></span> <?php echo date('d/m H:i', strtotime($lg->created_at)); ?></small><?php endif; ?></td>
                    <td>
                        <div class="nt-acts">
                            <button type="button" class="btn btn-outline-primary ns-edit" data-id="<?php echo (int) $s->sub_id; ?>" data-nr="<?php echo (int) $s->nr_id; ?>" data-kind="<?php echo $e($r->kind); ?>"
                                data-type="<?php echo $e($s->type); ?>" data-branches="<?php echo $e(implode(',', $sb)); ?>" data-time="<?php echo $e(substr((string) $s->send_time, 0, 5)); ?>"><?php echo lang('ui_nt_edit_btn'); ?></button>
                            <?php $acts = array();
                            if ($is_report) { $acts['send_now'] = array('btn-outline-success', 'ui_ns_send_now'); }
                            $acts['toggle'] = array('btn-outline-warning', $s->active ? 'ui_nt_pause' : 'ui_nt_resume');
                            $acts['delete'] = array('btn-outline-danger', 'ui_nt_delete');
                            foreach ($acts as $do => $b): ?>
                            <?php echo form_open('admin/notification_sub_action/' . (int) $s->sub_id, $do === 'delete' ? array('class' => 'nt-del', 'data-q' => lang('ui_ns_delete_help')) : ($do === 'send_now' ? array('class' => 'ns-send') : array())); ?>
                                <input type="hidden" name="do" value="<?php echo $do; ?>">
                                <button type="submit" class="btn <?php echo $b[0]; ?>"><?php echo lang($b[1]); ?></button>
                            <?php echo form_close(); ?>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endforeach; ?>
                </tbody>
            </table>
            </div>
            <div class="nt-empty" id="nfNone" style="display:none"><?php echo lang('ui_ns_none_match'); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete confirmation -->
<div class="modal fade" id="ntDelModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:14px">
            <div class="modal-body text-center p-4">
                <h5 style="font-weight:800"><?php echo lang('ui_nt_delete_q'); ?></h5>
                <p class="text-muted mb-4" id="ntDelText"></p>
                <button type="button" class="btn btn-light border mr-2" data-dismiss="modal"><?php echo lang('ui_dm_again_no'); ?></button>
                <button type="button" class="btn btn-danger" id="ntDelYes"><?php echo lang('ui_nt_delete'); ?></button>
            </div>
        </div>
    </div>
</div>

<?php include('incs/footer.php'); ?>
<script>
(function () {
    var T = <?php echo json_encode(array(
        'add' => lang('ui_nt_add'), 'edit' => lang('ui_nt_edit'), 'ns_add' => lang('ui_ns_title'), 'ns_edit' => lang('ui_ns_edit'),
        'loading' => lang('ui_nt_group_loading'), 'none' => lang('ui_nt_group_none'), 'fail' => lang('ui_nt_group_fail'),
        'pick' => lang('ui_nt_group_pick'), 'members' => lang('ui_nt_group_members'), 'sending' => lang('ui_ns_sending'),
    )); ?>;
    var $ = function (s, root) { return (root || document).querySelector(s); };
    var $$ = function (s, root) { return Array.prototype.slice.call((root || document).querySelectorAll(s)); };

    // ---- 1. Recipient form ----
    var form = $('#ntForm');
    function kind() { var r = $('input[name="kind"]:checked', form); return r ? r.value : 'phone'; }
    function syncKind() {
        var k = kind();
        $$('[data-kind]', form).forEach(function (el) {
            var on = el.getAttribute('data-kind') === k;
            el.style.display = on ? '' : 'none';
            $$('input, select', el).forEach(function (i) { if (i.id !== 'ntGroupName') { i.disabled = !on; } });
        });
        $('#ntGroupName').disabled = k !== 'group';
        if (k === 'group' && $('#ntGroup').options.length <= 1) { loadGroups(); }
    }
    $$('input[name="kind"]', form).forEach(function (r) { r.addEventListener('change', syncKind); });
    var allBox = $('#ntAll'), brBox = $('#ntBranches');
    function syncAll() { brBox.style.display = allBox.checked ? 'none' : ''; }
    allBox.addEventListener('change', syncAll);

    // WhatsApp groups of the company's number.
    var groupSel = $('#ntGroup'), groupMsg = $('#ntGroupMsg'), groupsLoaded = false;
    function loadGroups() {
        var keep = groupSel.value || groupSel.getAttribute('data-current');
        groupMsg.textContent = T.loading;
        fetch(<?php echo json_encode(base_url('admin/notification_groups')); ?>, { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { groupMsg.textContent = T.fail + (d.message ? ' (' + d.message + ')' : ''); return; }
                groupSel.innerHTML = '';
                groupSel.appendChild(new Option(T.pick, ''));
                d.groups.forEach(function (g) {
                    var o = new Option(g.name + ' (' + g.members + ' ' + T.members + ')', g.jid);
                    o.setAttribute('data-name', g.name);
                    groupSel.appendChild(o);
                });
                if (keep) { groupSel.value = keep; }
                groupsLoaded = true;
                groupMsg.textContent = d.groups.length ? '' : T.none;
                syncGroupName();
            })
            .catch(function () { groupMsg.textContent = T.fail; });
    }
    function syncGroupName() {
        var o = groupSel.options[groupSel.selectedIndex];
        $('#ntGroupName').value = o && o.value ? (o.getAttribute('data-name') || o.text) : '';
    }
    groupSel.addEventListener('change', syncGroupName);
    $('#ntGroupLoad').addEventListener('click', loadGroups);

    function fill(d) {
        $('#ntId').value = d.id || '';
        $$('input[name="kind"]', form).forEach(function (r) { r.checked = r.value === (d.kind || 'phone'); });
        $('#ntName').value = d.kind === 'group' ? '' : (d.name || '');
        $('#ntPhone').value = d.phone || '';
        $('#ntPosition').value = d.position && d.position !== '0' ? d.position : '';
        groupSel.setAttribute('data-current', d.group || '');
        if (d.group && !$$('option', groupSel).some(function (o) { return o.value === d.group; })) {
            var o = new Option(d.name || d.group, d.group); o.setAttribute('data-name', d.name || ''); groupSel.appendChild(o);
        }
        groupSel.value = d.group || '';
        syncGroupName();
        $$('input[name="channel"]', form).forEach(function (r) { r.checked = r.value === (d.channel || 'sms'); });
        var br = (d.branches || '').split(',').filter(Boolean);
        allBox.checked = br.length === 0;
        $$('input[name="blanch_ids[]"]', form).forEach(function (c) { c.checked = br.indexOf(c.value) !== -1; });
        syncAll();
        $$('.is-invalid', form).forEach(function (el) { el.classList.remove('is-invalid'); });
        $$('.nt-err', form).forEach(function (el) { el.remove(); });
        $('#ntFormTitle').textContent = d.id ? T.edit : T.add;
        $('#ntReset').style.display = d.id ? '' : 'none';
        syncKind();
    }
    $$('.nt-edit').forEach(function (b) {
        b.addEventListener('click', function () {
            var d = b.dataset;
            fill({ id: d.id, kind: d.kind, name: d.name, phone: d.phone, group: d.group, position: d.position, channel: d.channel, branches: d.branches });
            $('#recipient').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
    $('#ntReset').addEventListener('click', function () { fill({}); });
    syncKind();

    // ---- 3. Notification form ----
    var sform = $('#nsForm'), rsel = $('#nsRecipient');
    var recOptions = $$('option[value]:not([value=""])', rsel).map(function (o) { return o; });
    function nsKind() { var r = $('input[name="ns_kind"]:checked', sform); return r ? r.value : 'phone'; }
    function syncRecipients() {
        var k = nsKind();
        recOptions.forEach(function (o) { var on = o.getAttribute('data-kind') === k; o.hidden = !on; o.disabled = !on; });
        var cur = rsel.options[rsel.selectedIndex];
        if (cur && cur.value && cur.disabled) { rsel.value = ''; }
        syncScope();
    }
    $$('input[name="ns_kind"]', sform).forEach(function (r) { r.addEventListener('change', syncRecipients); });
    var nsAll = $('#nsAll'), nsBr = $('#nsBranches');
    function syncScope() {
        var o = rsel.options[rsel.selectedIndex];
        var has = o && o.value;
        $('#nsScopeEmpty').style.display = has ? 'none' : '';
        $('#nsScope').style.display = has ? '' : 'none';
        $('#nsNoWa').style.display = has && o.getAttribute('data-wa') === '0' ? '' : 'none';
        if (!has) { return; }
        // Only the branches the recipient follows can be picked.
        var allowed = (o.getAttribute('data-branches') || '').split(',').filter(Boolean);
        $('#nsAllWrap').style.display = allowed.length ? 'none' : '';
        if (allowed.length) { nsAll.checked = false; }
        $$('label[data-id]', nsBr).forEach(function (l) {
            var ok = !allowed.length || allowed.indexOf(l.getAttribute('data-id')) !== -1;
            l.style.display = ok ? '' : 'none';
            if (!ok) { $('input', l).checked = false; }
        });
        nsBr.style.display = nsAll.checked ? 'none' : '';
    }
    rsel.addEventListener('change', syncScope);
    nsAll.addEventListener('change', syncScope);
    function syncTime() {
        var anyReport = $$('input[name="types[]"][data-report]', sform).some(function (c) { return c.checked; });
        $('#nsTimeWrap').style.display = anyReport ? '' : 'none';
        $('#nsTime').disabled = !anyReport;
    }
    $$('input[name="types[]"]', sform).forEach(function (c) { c.addEventListener('change', syncTime); });
    function sfill(d) {
        $('#nsId').value = d.id || '';
        $$('input[name="ns_kind"]', sform).forEach(function (r) { r.checked = r.value === (d.kind || 'phone'); });
        syncRecipients();
        rsel.value = d.nr || '';
        $$('input[name="types[]"]', sform).forEach(function (c) { c.checked = c.value === d.type; });
        var br = (d.branches || '').split(',').filter(Boolean);
        nsAll.checked = br.length === 0;
        $$('input[name="s_blanch_ids[]"]', sform).forEach(function (c) { c.checked = br.indexOf(c.value) !== -1; });
        if (d.time) { $('#nsTime').value = d.time; }
        $$('.is-invalid', sform).forEach(function (el) { el.classList.remove('is-invalid'); });
        $$('.nt-err', sform).forEach(function (el) { el.remove(); });
        $('#nsFormTitle').textContent = d.id ? T.ns_edit : T.ns_add;
        $('#nsReset').style.display = d.id ? '' : 'none';
        syncScope(); syncTime();
    }
    $$('.ns-edit').forEach(function (b) {
        b.addEventListener('click', function () {
            sfill(b.dataset);
            $('#subscribe').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
    $('#nsReset').addEventListener('click', function () { sfill({}); });
    syncRecipients(); syncTime();

    // "Send now" can take a while (PDF + upload).
    $$('form.ns-send').forEach(function (f) {
        f.addEventListener('submit', function () { var b = $('button', f); b.disabled = true; b.textContent = T.sending; });
    });

    // ---- 4. Filters ----
    var rows = $$('#nfTable tr.nf-row');
    function applyFilters() {
        var q = ($('#nfSearch').value || '').toLowerCase().trim();
        var f = { kind: $('#nfKind').value, type: $('#nfType').value, br: $('#nfBranch').value, fmt: $('#nfFormat').value, st: $('#nfState').value };
        var shown = 0;
        rows.forEach(function (r) {
            var d = r.dataset;
            var brs = (d.branches || '').split(',').filter(Boolean);
            var ok = (!q || d.text.indexOf(q) !== -1) && (!f.kind || d.kind === f.kind) && (!f.type || d.type === f.type)
                && (!f.br || !brs.length || brs.indexOf(f.br) !== -1) && (!f.fmt || d.format === f.fmt) && (f.st === '' || d.state === f.st);
            r.style.display = ok ? '' : 'none';
            if (ok) { shown++; }
        });
        $$('#nfTable tr.nt-group').forEach(function (g) {
            var n = g.nextElementSibling, any = false;
            while (n && !n.classList.contains('nt-group')) { if (n.style.display !== 'none') { any = true; } n = n.nextElementSibling; }
            g.style.display = any ? '' : 'none';
        });
        if ($('#nfCount')) { $('#nfCount').textContent = shown; }
        if ($('#nfNone')) { $('#nfNone').style.display = rows.length && !shown ? '' : 'none'; }
    }
    ['#nfSearch', '#nfKind', '#nfType', '#nfBranch', '#nfFormat', '#nfState'].forEach(function (s) {
        var el = $(s); if (el) { el.addEventListener('input', applyFilters); el.addEventListener('change', applyFilters); }
    });

    // Delete asks first (styled dialog, no browser pop-up).
    var pending = null;
    $$('form.nt-del').forEach(function (f) {
        f.addEventListener('submit', function (ev) {
            if (f.dataset.ok) { return; }
            ev.preventDefault();
            pending = f;
            $('#ntDelText').textContent = f.getAttribute('data-q') || '';
            jQuery('#ntDelModal').modal('show');
        });
    });
    $('#ntDelYes').addEventListener('click', function () {
        if (!pending) { return; }
        pending.dataset.ok = '1';
        pending.submit();
    });
})();
</script>
