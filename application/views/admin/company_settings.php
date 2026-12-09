<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$val = function ($k) use ($old, $company) {
    return html_escape(array_key_exists($k, $old) ? $old[$k] : (isset($company->$k) ? $company->$k : ''));
};
$bad = function ($k) use ($errors) { return isset($errors[$k]) ? ' is-invalid' : ''; };
$err = function ($k) use ($errors) { return isset($errors[$k]) ? '<div class="cs-err">' . html_escape($errors[$k]) . '</div>' : ''; };
$logo_url = $company->comp_logo && is_file(FCPATH . 'assets/img/' . $company->comp_logo) ? base_url('assets/img/' . $company->comp_logo) : '';
$region_now = array_key_exists('region_id', $old) ? (int) $old['region_id'] : (int) $company->region_id;
?>
<style>
.cs-page { padding-top: 24px; }
.cs-page h3 { font-weight: 800; color: var(--text, #111827); margin: 0 0 4px; }
.cs-page .cs-sub { color: var(--muted, #6b7280); margin-bottom: 24px; }
.cs-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 30px 34px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); }
.cs-card h5 { font-weight: 800; color: var(--text, #111827); margin-bottom: 18px; }
.cs-logo { display: flex; gap: 28px; align-items: flex-start; flex-wrap: wrap; padding-bottom: 28px; margin-bottom: 28px; border-bottom: 1px solid var(--border, #e5e7eb); }
.cs-logo-box { text-align: center; }
.cs-logo-img { width: 160px; height: 160px; border: 1px solid var(--border, #d1d5db); border-radius: 10px; background: var(--surface-2, #f3f4f6); display: flex; align-items: center; justify-content: center; overflow: hidden; }
.cs-logo-img img { max-width: 80%; max-height: 80%; object-fit: contain; }
.cs-logo-img span { color: var(--muted, #9ca3af); font-size: .8rem; padding: 10px; }
.cs-logo-box small { display: block; margin-top: 10px; color: var(--muted, #6b7280); }
.cs-upload { flex: 1 1 320px; }
.cs-upload label { font-weight: 700; color: var(--text, #111827); }
.cs-upload input[type=file] { width: 100%; padding: 4px; border: 1px solid var(--border, #d1d5db); border-radius: 6px; background: var(--surface-2, #f3f4f6); color: var(--text, #111827); }
.cs-hint { color: var(--muted, #6b7280); font-size: .82rem; margin-top: 8px; }
.cs-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 30px; }
@media (max-width: 767px) { .cs-grid { grid-template-columns: 1fr; } .cs-card { padding: 22px 18px; } }
.cs-grid label { font-weight: 700; color: var(--text, #111827); margin-bottom: 8px; display: block; }
.cs-grid label .req { color: #ef4444; }
.cs-grid .form-control { height: 52px; border-radius: 8px; font-size: 1rem; }
.cs-grid textarea.form-control { height: auto; min-height: 52px; }
.cs-err { color: #ef4444; font-size: .82rem; margin-top: 6px; }
.cs-full { grid-column: 1 / -1; }
.cs-token { display: flex; gap: 8px; }
.cs-token .form-control { flex: 1; font-family: monospace; }
.cs-token .btn { border-radius: 8px; min-width: 90px; }
.cs-pill { display: inline-block; margin-left: 8px; padding: 2px 10px; border-radius: 999px; font-size: .72rem; font-weight: 700; background: #fef3c7; color: #b45309; vertical-align: middle; }
.cs-pill.ok { background: #dcfce7; color: #047857; }
.cs-check { display: flex !important; align-items: center; gap: 8px; font-weight: 500 !important; margin-top: 10px; color: var(--text, #111827); }
.cs-wa-state { display: inline-block; margin-left: 10px; font-size: .82rem; font-weight: 600; }
.cs-wa-state.ok { color: #047857; } .cs-wa-state.bad { color: #b91c1c; }
.cs-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 28px; }
.cs-actions .btn { padding: 10px 22px; border-radius: 8px; font-weight: 600; }
</style>

<div id="main-content">
    <div class="container-fluid cs-page">
        <?php if ($m = $this->session->flashdata('massage')): ?><div class="alert alert-success"><?php echo $m; ?></div><?php endif; ?>
        <?php if ($errors): ?><div class="alert alert-danger"><?php echo lang('ui_cs_fix'); ?></div><?php endif; ?>

        <h3><?php echo lang('ui_cs_title'); ?></h3>
        <div class="cs-sub"><?php echo lang('ui_cs_sub'); ?></div>

        <?php echo form_open_multipart('admin/company_settings', array('novalidate' => 'novalidate')); ?>
        <div class="cs-card">
            <h5><?php echo lang('ui_cs_logo'); ?></h5>
            <div class="cs-logo">
                <div class="cs-logo-box">
                    <div class="cs-logo-img" id="csLogoPreview">
                        <?php if ($logo_url): ?><img src="<?php echo $logo_url; ?>" alt=""><?php else: ?><span><?php echo lang('ui_cs_no_logo'); ?></span><?php endif; ?>
                    </div>
                    <small><?php echo lang('ui_cs_current_logo'); ?></small>
                </div>
                <div class="cs-upload">
                    <label for="csLogo"><?php echo lang('ui_cs_upload_logo'); ?></label>
                    <input type="file" name="comp_logo" id="csLogo" accept="image/png,image/jpeg,image/gif,image/webp">
                    <div class="cs-hint"><?php echo lang('ui_cs_logo_hint'); ?></div>
                    <?php echo $err('comp_logo'); ?>
                </div>
            </div>

            <div class="cs-grid">
                <div>
                    <label><?php echo lang('ui_cs_name'); ?> <span class="req">*</span></label>
                    <input type="text" name="comp_name" class="form-control<?php echo $bad('comp_name'); ?>" value="<?php echo $val('comp_name'); ?>" maxlength="150">
                    <?php echo $err('comp_name'); ?>
                </div>
                <div>
                    <label><?php echo lang('ui_cs_phone'); ?> <span class="req">*</span></label>
                    <input type="tel" name="comp_phone" class="form-control<?php echo $bad('comp_phone'); ?>" value="<?php echo $val('comp_phone'); ?>" maxlength="16">
                    <?php echo $err('comp_phone'); ?>
                </div>
                <div>
                    <label><?php echo lang('ui_cs_email'); ?> <span class="req">*</span></label>
                    <input type="email" name="comp_email" class="form-control<?php echo $bad('comp_email'); ?>" value="<?php echo $val('comp_email'); ?>" maxlength="150">
                    <?php echo $err('comp_email'); ?>
                </div>
                <div>
                    <label><?php echo lang('ui_cs_reg_no'); ?></label>
                    <input type="text" name="comp_number" class="form-control" value="<?php echo $val('comp_number'); ?>" maxlength="60">
                </div>
                <div>
                    <label><?php echo lang('ui_cs_region'); ?></label>
                    <select name="region_id" class="form-control">
                        <option value="">&mdash;</option>
                        <?php foreach ($region as $r): ?>
                        <option value="<?php echo (int) $r->region_id; ?>"<?php echo (int) $r->region_id === $region_now ? ' selected' : ''; ?>><?php echo html_escape($r->region_name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><?php echo lang('ui_cs_address'); ?></label>
                    <input type="text" name="adress" class="form-control" value="<?php echo $val('adress'); ?>" maxlength="200">
                </div>
                <?php if ($sms_supported): $has_token = trim((string) @$company->sms_token) !== ''; ?>
                <div class="cs-full">
                    <label for="csSmsToken"><?php echo lang('ui_cs_sms_token'); ?>
                        <?php if ($has_token): ?><span class="cs-pill ok"><?php echo lang('ui_cs_sms_set'); ?></span><?php else: ?><span class="cs-pill"><?php echo lang('ui_cs_sms_default'); ?></span><?php endif; ?>
                    </label>
                    <div class="cs-token">
                        <input type="password" name="sms_token" id="csSmsToken" class="form-control<?php echo $bad('sms_token'); ?>" autocomplete="new-password" spellcheck="false"
                               placeholder="<?php echo $has_token ? lang('ui_cs_sms_keep_ph') : lang('ui_cs_sms_new_ph'); ?>">
                        <button type="button" class="btn btn-light border" id="csTokenShow"><?php echo lang('ui_cs_show'); ?></button>
                    </div>
                    <div class="cs-hint"><?php echo lang('ui_cs_sms_hint'); ?></div>
                    <?php echo $err('sms_token'); ?>
                    <?php if ($has_token): ?>
                    <label class="cs-check"><input type="checkbox" name="sms_token_clear" value="1"> <?php echo lang('ui_cs_sms_clear'); ?></label>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php if ($wa_supported): $has_wa = trim((string) @$company->wa_device_id) !== ''; ?>
                <div class="cs-full">
                    <label for="csWaDevice"><?php echo lang('ui_cs_wa_device'); ?>
                        <?php if ($has_wa && $wa_configured): ?><span class="cs-pill ok"><?php echo lang('ui_cs_wa_on'); ?></span><?php else: ?><span class="cs-pill"><?php echo lang('ui_cs_wa_off'); ?></span><?php endif; ?>
                    </label>
                    <div class="cs-token">
                        <input type="text" name="wa_device_id" id="csWaDevice" class="form-control<?php echo $bad('wa_device_id'); ?>" value="<?php echo $val('wa_device_id'); ?>" maxlength="120" spellcheck="false" autocomplete="off" placeholder="mf. 255712345678@s.whatsapp.net">
                        <?php if ($has_wa && $wa_configured): ?>
                        <button type="button" class="btn btn-light border" id="csWaCheck"><?php echo lang('ui_cs_wa_check'); ?></button>
                        <?php endif; ?>
                    </div>
                    <div class="cs-hint"><?php echo lang('ui_cs_wa_hint'); ?><span class="cs-wa-state" id="csWaState"></span></div>
                    <?php if (!$wa_configured): ?><div class="cs-hint" style="color:#b45309"><?php echo lang('ui_cs_wa_not_configured'); ?></div><?php endif; ?>
                    <?php echo $err('wa_device_id'); ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="cs-actions">
                <a href="<?php echo base_url('admin/index'); ?>" class="btn btn-light border"><?php echo lang('ui_cs_cancel'); ?></a>
                <button type="submit" class="btn btn-primary"><?php echo lang('ui_cs_save'); ?></button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<?php include('incs/footer.php'); ?>
<script>
// Show / hide the SMS token while typing.
(function () {
    var btn = document.getElementById('csTokenShow');
    if (!btn) { return; }
    var input = document.getElementById('csSmsToken');
    btn.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.textContent = show ? <?php echo json_encode(lang('ui_cs_hide')); ?> : <?php echo json_encode(lang('ui_cs_show')); ?>;
    });
})();
// Ask gowa whether the company's WhatsApp number is connected.
(function () {
    var btn = document.getElementById('csWaCheck');
    if (!btn) { return; }
    var out = document.getElementById('csWaState');
    btn.addEventListener('click', function () {
        btn.disabled = true;
        out.className = 'cs-wa-state';
        out.textContent = <?php echo json_encode(lang('ui_cs_wa_checking')); ?>;
        fetch(<?php echo json_encode(base_url('admin/company_wa_status')); ?>, { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                out.className = 'cs-wa-state ' + (d.connected ? 'ok' : 'bad');
                var who = [d.name, d.number ? '+' + d.number : ''].filter(Boolean).join(' \u00b7 ');
                out.textContent = d.connected ? <?php echo json_encode(lang('ui_cs_wa_connected')); ?> + (who ? ' \u2014 ' + who : '')
                    : <?php echo json_encode(lang('ui_cs_wa_not_connected')); ?> + (d.ok ? (d.state ? ' (' + d.state + ')' : '') : (d.message ? ' (' + d.message + ')' : ''));
            })
            .catch(function () { out.className = 'cs-wa-state bad'; out.textContent = <?php echo json_encode(lang('ui_cs_wa_not_connected')); ?>; })
            .then(function () { btn.disabled = false; });
    });
})();
// Preview the chosen logo before saving.
document.getElementById('csLogo').addEventListener('change', function () {
    var f = this.files && this.files[0];
    if (!f || !/^image\//.test(f.type)) { return; }
    var box = document.getElementById('csLogoPreview');
    box.innerHTML = '';
    var img = document.createElement('img');
    img.src = URL.createObjectURL(f);
    box.appendChild(img);
});
</script>
