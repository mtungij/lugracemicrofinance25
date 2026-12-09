<?php
/*
 * Admin system access: actions per part (view, add, edit, delete, approve).
 * In: $pg_id (element id), $pg_values (key => checked actions), $pg_hidden (bool),
 * $pg_error (html, optional), $pg_keys (optional: key => label, default every part).
 * Only the actions the logged-in admin has can be ticked.
 */
$pg_e = function ($v) { return html_escape((string) $v); };
$pg_limited = admin_session_perms() !== null;
if (empty($GLOBALS['pg_css_done'])): $GLOBALS['pg_css_done'] = true; ?>
<style>
.emp-hint { color: var(--muted, #6b7280); font-size: .8rem; margin-top: 5px; }
.emp-perms { border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 18px; margin: 4px 0 18px; background: var(--surface-2, #f8fafc); }
.emp-perms-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
.emp-perms h5 { font-weight: 800; margin: 0 0 4px; color: var(--text, #111827); }
.emp-perm-all { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; font-size: .82rem; color: var(--muted, #6b7280); }
.emp-perm-all button { border: 1px solid var(--border, #d1d5db); background: var(--surface, #fff); border-radius: 999px; padding: 4px 12px; font-weight: 600; color: var(--text, #111827); cursor: pointer; font-size: .8rem; }
.emp-perm-all button:hover { border-color: #0891b2; color: #0891b2; }
.emp-perm-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.emp-perm { display: block; border: 1px solid var(--border, #e5e7eb); border-radius: 10px; padding: 10px 12px; background: var(--surface, #fff); }
.emp-perm.has { border-color: #67e8f9; background: rgba(8,145,178,.05); }
.emp-perm-txt { min-width: 0; }
.emp-perm b { display: block; color: var(--text, #111827); font-size: .9rem; }
.emp-perm small { display: block; color: var(--muted, #6b7280); font-size: .76rem; line-height: 1.4; margin-top: 2px; }
.emp-perm.off { opacity: .5; }
.emp-perm[hidden], .emp-perms[hidden] { display: none !important; }
.emp-acts { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.emp-act { margin: 0 !important; cursor: pointer; position: relative; }
.emp-act input { position: absolute; opacity: 0; pointer-events: none; }
.emp-act span { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; border: 1px solid var(--border, #d1d5db); border-radius: 999px; font-size: .78rem; font-weight: 600; color: var(--muted, #6b7280); background: var(--surface, #fff); white-space: nowrap; user-select: none; }
.emp-act span::before { content: ""; width: 12px; height: 12px; border: 1.5px solid currentColor; border-radius: 3px; box-sizing: border-box; }
.emp-act input:checked + span { color: #fff; border-color: transparent; }
.emp-act input:checked + span::before { content: "\2713"; border: 0; font-size: 11px; line-height: 12px; text-align: center; }
.emp-act.a-view input:checked + span { background: #d97706; }
.emp-act.a-add input:checked + span { background: #16a34a; }
.emp-act.a-edit input:checked + span { background: #0891b2; }
.emp-act.a-delete input:checked + span { background: #dc2626; }
.emp-act.a-approve input:checked + span { background: #7c3aed; }
.emp-act.a-transfer input:checked + span { background: #db2777; }
.emp-act.a-zone input:checked + span { background: #ea580c; }
.emp-act input:disabled + span { opacity: .4; cursor: not-allowed; }
.emp-act input:focus-visible + span { outline: 2px solid #0891b2; outline-offset: 2px; }
@media (max-width: 991px) { .emp-perm-grid { grid-template-columns: 1fr; } }
</style>
<?php endif; ?>
<div class="emp-perms" id="<?php echo $pg_e($pg_id); ?>" data-perm-box<?php echo !empty($pg_hidden) ? ' hidden' : ''; ?>>
  <div class="emp-perms-head">
    <div>
      <h5><?php echo lang('ui_perm_title'); ?></h5>
      <div class="emp-hint" style="margin:0"><?php echo lang('ui_perm_hint'); ?></div>
    </div>
    <div class="emp-perm-all">
      <span><?php echo lang('ui_perm_all_set'); ?></span>
      <button type="button" data-all="none"><?php echo lang('ui_perm_lvl_none'); ?></button>
      <button type="button" data-all="view"><?php echo lang('ui_perm_lvl_view'); ?></button>
      <button type="button" data-all="all"><?php echo lang('ui_perm_lvl_full'); ?></button>
    </div>
  </div>
  <div class="emp-perm-grid">
    <?php foreach ((isset($pg_keys) ? $pg_keys : admin_perm_keys()) as $pk => $plabel):
      $mine = admin_actions($pk);
      $cur = isset($pg_values[$pk]) ? array_map('strval', (array) $pg_values[$pk]) : array(); ?>
      <div class="emp-perm<?php echo $mine ? '' : ' off'; ?><?php echo $cur ? ' has' : ''; ?>" data-key="<?php echo $pg_e($pk); ?>">
        <div class="emp-perm-txt"><b><?php echo lang($plabel); ?></b><small><?php echo lang($plabel . '_d'); ?></small></div>
        <div class="emp-acts" role="group" aria-label="<?php echo $pg_e(lang($plabel)); ?>">
          <?php foreach (admin_perm_key_actions($pk) as $act): ?>
            <label class="emp-act a-<?php echo $act; ?>" title="<?php echo $pg_e(lang('ui_perm_act_' . $act . '_d')); ?>"><input type="checkbox" name="perms[<?php echo $pg_e($pk); ?>][]" value="<?php echo $act; ?>"<?php echo in_array($act, $cur, true) ? ' checked' : ''; ?><?php echo in_array($act, $mine, true) ? '' : ' disabled'; ?>><span><?php echo lang('ui_perm_act_' . $act); ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php echo isset($pg_error) ? $pg_error : ''; ?>
  <div class="emp-hint"><?php echo lang('ui_perm_levels_note'); ?><?php if ($pg_limited): ?> <?php echo lang('ui_perm_limited_note'); ?><?php endif; ?></div>
</div>
<script>
(function (box) {
  if (!box) return;
  function sync() { box.querySelectorAll('.emp-perm').forEach(function (row) { row.classList.toggle('has', !!row.querySelector('input:checked')); }); }
  box.addEventListener('change', sync); sync();
  box.querySelectorAll('[data-all]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var want = btn.getAttribute('data-all');
      box.querySelectorAll('.emp-act input').forEach(function (c) {
        if (!c.disabled) c.checked = want === 'all' || (want === 'view' && c.value === 'view');
      });
      sync();
    });
  });
})(document.getElementById(<?php echo json_encode((string) $pg_id); ?>));
</script>
