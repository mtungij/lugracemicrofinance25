<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// Register Staff (Admin::employee / Admin::create_employee).
$e = function ($v) { return html_escape((string) $v); };
$o = function ($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
$err = function ($k) use ($errors) { return isset($errors[$k]) ? '<div class="emp-err">' . html_escape($errors[$k]) . '</div>' : ''; };
$bad = function ($k) use ($errors) { return isset($errors[$k]) ? ' is-invalid' : ''; };
$sel = function ($k, $v) use ($o) { return (string) $o($k) === (string) $v ? ' selected' : ''; };
?>
<style>
.emp-page { padding-top: 24px; }
.emp-page h3 { font-weight: 800; color: var(--text, #111827); margin: 0 0 4px; }
.emp-page .emp-sub { color: var(--muted, #6b7280); margin-bottom: 22px; }
.emp-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 26px 28px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); margin-bottom: 22px; }
.emp-card h4 { font-weight: 800; color: var(--text, #111827); margin: 0 0 20px; font-size: 1.35rem; }
.emp-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 4px 28px; }
.emp-field { margin-bottom: 18px; }
.emp-field label { font-weight: 700; color: var(--text, #111827); margin-bottom: 8px; display: block; }
.emp-field label .req { color: #ef4444; margin-right: 2px; }
.emp-card .form-control { height: 48px; border-radius: 8px; font-size: .95rem; }
.emp-card .form-control.is-invalid { border-color: #ef4444; }
.emp-err { color: #ef4444; font-size: .82rem; margin-top: 5px; }
.emp-pass { position: relative; }
.emp-pass .form-control { padding-right: 46px; }
.emp-eye { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: var(--muted, #6b7280); padding: 8px; border-radius: 8px; cursor: pointer; line-height: 0; }
.emp-eye svg { width: 18px; height: 18px; }
.emp-hint { color: var(--muted, #6b7280); font-size: .8rem; margin-top: 5px; }
.emp-btns { display: flex; gap: 10px; justify-content: flex-end; border-top: 1px solid var(--border, #e5e7eb); padding-top: 20px; margin-top: 6px; flex-wrap: wrap; }
.emp-btns .btn { border-radius: 8px; font-weight: 600; padding: 10px 28px; }
.emp-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
@media (max-width: 991px) { .emp-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 600px) { .emp-grid { grid-template-columns: 1fr; } .emp-card { padding: 18px 16px; } .emp-btns .btn { flex: 1 1 100%; } .emp-card .form-control { font-size: 16px; } }
</style>

<div id="main-content">
  <div class="container-fluid emp-page">
    <div class="emp-head">
      <div>
        <h3><?php echo lang('ui_emp_title'); ?></h3>
        <div class="emp-sub"><?php echo lang('ui_emp_sub'); ?></div>
      </div>
      <a href="<?php echo base_url('admin/all_employee'); ?>" class="btn btn-outline-secondary" style="border-radius:8px"><?php echo lang('ui_emp_all'); ?></a>
    </div>

    <?php if ($m = $this->session->flashdata('massage')): ?><div class="alert alert-success"><?php echo $e($m); ?></div><?php endif; ?>
    <?php if ($m = $this->session->flashdata('error')): ?><div class="alert alert-danger"><?php echo $e($m); ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="alert alert-danger"><?php echo lang('ui_emp_fix_errors'); ?></div><?php endif; ?>

    <form class="emp-card" method="post" action="<?php echo base_url('admin/create_employee'); ?>" autocomplete="off" novalidate id="empForm">
      <h4><?php echo lang('ui_emp_register'); ?></h4>
      <div class="emp-grid">
        <div class="emp-field">
          <label for="empl_name"><span class="req">*</span><?php echo lang('ui_emp_full_name'); ?>:</label>
          <input id="empl_name" name="empl_name" class="form-control<?php echo $bad('empl_name'); ?>" placeholder="<?php echo lang('ui_emp_full_name'); ?>" value="<?php echo $e($o('empl_name')); ?>" maxlength="120" required>
          <?php echo $err('empl_name'); ?>
        </div>
        <div class="emp-field">
          <label for="empl_no"><span class="req">*</span><?php echo lang('ui_emp_mobile'); ?>:</label>
          <input id="empl_no" name="empl_no" class="form-control<?php echo $bad('empl_no'); ?>" placeholder="07XXXXXXXX" value="<?php echo $e($o('empl_no')); ?>" <?php echo tz_phone_attrs(); ?> required>
          <?php echo $err('empl_no'); ?>
        </div>
        <div class="emp-field">
          <label for="empl_email"><span class="req">*</span><?php echo lang('ui_emp_email'); ?>:</label>
          <input id="empl_email" type="email" name="empl_email" class="form-control<?php echo $bad('empl_email'); ?>" placeholder="<?php echo lang('ui_emp_email'); ?>" value="<?php echo $e($o('empl_email')); ?>" required>
          <?php echo $err('empl_email'); ?>
        </div>

        <div class="emp-field">
          <label for="blanch_id"><span class="req">*</span><?php echo lang('ui_emp_branch'); ?>:</label>
          <select id="blanch_id" name="blanch_id" class="form-control<?php echo $bad('blanch_id'); ?>" required>
            <option value=""><?php echo lang('ui_emp_select_branch'); ?></option>
            <?php foreach ($blanch as $b): ?><option value="<?php echo (int) $b->blanch_id; ?>"<?php echo $sel('blanch_id', $b->blanch_id); ?>><?php echo $e($b->blanch_name); ?></option><?php endforeach; ?>
          </select>
          <?php echo $err('blanch_id'); ?>
        </div>
        <div class="emp-field">
          <label for="position_id"><span class="req">*</span><?php echo lang('ui_emp_position'); ?>:</label>
          <select id="position_id" name="position_id" class="form-control<?php echo $bad('position_id'); ?>" required>
            <option value=""><?php echo lang('ui_emp_select_position'); ?></option>
            <?php foreach ($position as $p): ?><option value="<?php echo (int) $p->position_id; ?>"<?php echo $sel('position_id', $p->position_id); ?>><?php echo $e($p->position); ?></option><?php endforeach; ?>
          </select>
          <?php echo $err('position_id'); ?>
        </div>
        <div class="emp-field">
          <label for="username"><span class="req">*</span><?php echo lang('ui_emp_username'); ?>:</label>
          <input id="username" name="username" class="form-control<?php echo $bad('username'); ?>" placeholder="<?php echo lang('ui_emp_username'); ?>" value="<?php echo $e($o('username')); ?>" maxlength="120" required>
          <?php echo $err('username'); ?>
          <div class="emp-hint"><?php echo lang('ui_emp_username_hint'); ?></div>
        </div>

        <div class="emp-field">
          <label for="empl_sex"><span class="req">*</span><?php echo lang('ui_emp_gender'); ?>:</label>
          <select id="empl_sex" name="empl_sex" class="form-control<?php echo $bad('empl_sex'); ?>" required>
            <option value=""><?php echo lang('ui_emp_select_gender'); ?></option>
            <option value="male"<?php echo $sel('empl_sex', 'male'); ?>><?php echo lang('ui_emp_male'); ?></option>
            <option value="female"<?php echo $sel('empl_sex', 'female'); ?>><?php echo lang('ui_emp_female'); ?></option>
          </select>
          <?php echo $err('empl_sex'); ?>
        </div>
        <div class="emp-field">
          <label for="bank_account"><span class="req">*</span><?php echo lang('ui_emp_bank'); ?>:</label>
          <select id="bank_account" name="bank_account" class="form-control<?php echo $bad('bank_account'); ?>" required>
            <option value=""><?php echo lang('ui_emp_select_bank'); ?></option>
            <?php foreach ($banks as $bk): ?><option value="<?php echo $e($bk); ?>"<?php echo $sel('bank_account', $bk); ?>><?php echo $e($bk); ?></option><?php endforeach; ?>
          </select>
          <?php echo $err('bank_account'); ?>
        </div>
        <div class="emp-field">
          <label for="salary"><span class="req">*</span><?php echo lang('ui_emp_salary'); ?>:</label>
          <input id="salary" type="number" min="0" step="any" inputmode="decimal" name="salary" class="form-control<?php echo $bad('salary'); ?>" placeholder="<?php echo lang('ui_emp_salary'); ?>" value="<?php echo $e($o('salary')); ?>" required>
          <?php echo $err('salary'); ?>
        </div>

        <div class="emp-field">
          <label for="daily_allowance"><?php echo lang('ui_emp_allowance'); ?>:</label>
          <input id="daily_allowance" type="number" min="0" step="any" inputmode="decimal" name="daily_allowance" class="form-control<?php echo $bad('daily_allowance'); ?>" placeholder="<?php echo lang('ui_emp_allowance'); ?>" value="<?php echo $e($o('daily_allowance')); ?>">
          <?php echo $err('daily_allowance'); ?>
        </div>
        <div class="emp-field">
          <label for="account_no"><span class="req" id="accReq">*</span><?php echo lang('ui_emp_account_no'); ?>:</label>
          <input id="account_no" name="account_no" class="form-control<?php echo $bad('account_no'); ?>" placeholder="<?php echo lang('ui_emp_account_no'); ?>" value="<?php echo $e($o('account_no')); ?>" maxlength="60">
          <?php echo $err('account_no'); ?>
        </div>
        <div class="emp-field">
          <label for="password"><span class="req">*</span><?php echo lang('ui_emp_password'); ?>:</label>
          <div class="emp-pass">
            <input id="password" type="password" name="password" class="form-control<?php echo $bad('password'); ?>" placeholder="<?php echo lang('ui_emp_password_ph'); ?>" minlength="6" autocomplete="new-password" required>
            <button type="button" class="emp-eye" data-eye="password" aria-label="show"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
          <?php echo $err('password'); ?>
          <div class="emp-hint"><?php echo lang('ui_emp_password_hint'); ?></div>
        </div>

        <div class="emp-field">
          <label for="password_confirm"><span class="req">*</span><?php echo lang('ui_emp_password_confirm'); ?>:</label>
          <div class="emp-pass">
            <input id="password_confirm" type="password" name="password_confirm" class="form-control<?php echo $bad('password_confirm'); ?>" placeholder="<?php echo lang('ui_emp_password_confirm'); ?>" autocomplete="new-password" required>
            <button type="button" class="emp-eye" data-eye="password_confirm" aria-label="show"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
          <?php echo $err('password_confirm'); ?>
        </div>
      </div>

      <?php if (!empty($zone_pos)): $z_old = array_map('intval', (array) $o('zone_branches', array())); ?>
      <div class="emp-perms" id="empZone"<?php echo (int) $o('position_id') === (int) $zone_pos ? '' : ' hidden'; ?>>
        <div class="emp-perms-head">
          <div>
            <h5><?php echo lang('ui_zone_title'); ?></h5>
            <div class="emp-hint" style="margin:0"><?php echo lang('ui_zone_hint'); ?></div>
          </div>
          <div class="emp-perm-all">
            <button type="button" data-zone-all="1"><?php echo lang('ui_zone_all'); ?></button>
            <button type="button" data-zone-all="0"><?php echo lang('ui_perm_lvl_none'); ?></button>
          </div>
        </div>
        <div class="emp-acts zone-list">
          <?php foreach ($blanch as $b): ?>
            <label class="emp-act a-zone"><input type="checkbox" name="zone_branches[]" value="<?php echo (int) $b->blanch_id; ?>"<?php echo in_array((int) $b->blanch_id, $z_old, true) ? ' checked' : ''; ?>><span><?php echo $e($b->blanch_name); ?></span></label>
          <?php endforeach; ?>
        </div>
        <?php echo $err('zone_branches'); ?>
      </div>
      <?php endif; ?>

      <?php
        // Admin position: the system access (actions per part) to give.
        $p_old = (array) $o('perms', array());
        $pg_values = array();
        foreach (admin_perm_keys() as $pk => $pl) { $pg_values[$pk] = array_map('strval', isset($p_old[$pk]) ? (array) $p_old[$pk] : array()); }
        $pg_id = 'empPerms'; $pg_error = $err('perms');
        $pg_hidden = !(int) $o('position_id');
        include(__DIR__ . '/_perm_box.php');
      ?>

      <div class="emp-btns">
        <button type="reset" class="btn btn-light"><?php echo lang('ui_emp_reset'); ?></button>
        <button type="submit" class="btn btn-primary"><?php echo lang('ui_emp_save'); ?></button>
      </div>
    </form>
  </div>
</div>
</div>

<script>
(function () {
  document.querySelectorAll('[data-eye]').forEach(function (b) {
    b.addEventListener('click', function () { var i = document.getElementById(b.getAttribute('data-eye')); i.type = i.type === 'password' ? 'text' : 'password'; });
  });
  // Username follows the full name until the user types their own.
  var nm = document.getElementById('empl_name'), un = document.getElementById('username');
  var own = un.value !== '' && un.value !== nm.value;
  nm.addEventListener('input', function () { if (!own) un.value = nm.value.replace(/\s+/g, ' ').trim(); });
  un.addEventListener('input', function () { own = un.value !== '' && un.value !== nm.value.replace(/\s+/g, ' ').trim(); });
  document.getElementById('empForm').addEventListener('reset', function () { own = false; setTimeout(function () { syncPos(); syncAll(); syncAcc(); }, 0); });
  // Admin position: show the system access levels.
  var pos = document.getElementById('position_id'), box = document.getElementById('empPerms');
  function syncAll() { box.dispatchEvent(new Event('change')); }
  var zone = document.getElementById('empZone'), zonePos = <?php echo json_encode((string) (int) ($zone_pos ?? 0)); ?>, home = document.getElementById('blanch_id');
  function syncZone() {
    if (!zone) return;
    zone.hidden = pos.value !== zonePos || zonePos === '0';
    // Their own branch is always one of the zone branches.
    zone.querySelectorAll('input').forEach(function (c) { var own = c.value === home.value; if (own) c.checked = true; c.disabled = own && !zone.hidden; });
  }
  if (zone) {
    pos.addEventListener('change', syncZone); home.addEventListener('change', syncZone); syncZone();
    zone.querySelectorAll('[data-zone-all]').forEach(function (b) { b.addEventListener('click', function () {
      zone.querySelectorAll('input').forEach(function (c) { if (!c.disabled) c.checked = b.getAttribute('data-zone-all') === '1'; });
    }); });
  }
  function zoneCount() { return zone ? zone.querySelectorAll('input:checked').length : 0; }
  // Every position gets System Access: admin all parts, officers and zone
  // managers only the parts that work on their branch(es).
  var branchKeys = <?php echo json_encode(array_keys(admin_perm_keys_for(-1))); ?>;
  function syncPos() {
    var branchOnly = pos.value !== '22';
    box.hidden = pos.value === '';
    box.querySelectorAll('.emp-perm').forEach(function (row) {
      var off = branchOnly && branchKeys.indexOf(row.getAttribute('data-key')) === -1;
      row.hidden = off; row.querySelectorAll('input').forEach(function (c) { if (off) c.checked = false; });
    });
    syncZone();
  }
  function anyAccess() { return !!box.querySelector('.emp-perm:not([hidden]) input[type=checkbox]:checked'); }
  pos.addEventListener('change', syncPos); syncPos();
  var bank = document.getElementById('bank_account'), acc = document.getElementById('account_no'), req = document.getElementById('accReq');
  function syncAcc() { var cash = bank.value === 'CASH'; acc.required = !cash; req.style.visibility = cash ? 'hidden' : 'visible'; }
  bank.addEventListener('change', syncAcc); syncAcc();
  var f = document.getElementById('empForm'), p1 = document.getElementById('password'), p2 = document.getElementById('password_confirm');
  function syncPw() { p2.setCustomValidity(p2.value && p2.value !== p1.value ? <?php echo json_encode(lang('ui_emp_err_password_match')); ?> : ''); }
  p1.addEventListener('input', syncPw); p2.addEventListener('input', syncPw);
  f.addEventListener('submit', function (ev) {
    syncPw();
    if (!f.checkValidity()) { ev.preventDefault(); f.reportValidity(); return; }
    if (zone && !zone.hidden && zoneCount() < 2) { ev.preventDefault(); alert(<?php echo json_encode(lang('ui_zone_err_min')); ?>); zone.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
    if (!box.hidden && !anyAccess()) { ev.preventDefault(); alert(<?php echo json_encode(lang('ui_perm_err_none')); ?>); box.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
    // Saving: block a second click so the employee is registered once.
    if (f.dataset.sent) { ev.preventDefault(); return; }
    f.dataset.sent = '1';
    var btn = f.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; }
  });
})();
</script>

<?php include('incs/footer.php'); ?>
