<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// System access of an admin employee (Admin::privillage / Admin::save_admin_privillage).
$e = function ($v) { return html_escape((string) $v); };
$self = (int) $emply->empl_id === (int) $this->session->userdata('empl_id') && admin_session_perms() !== null;
?>
<style>
.acc-page { padding-top: 24px; }
.acc-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
.acc-head h3 { font-weight: 800; color: var(--text, #111827); margin: 0 0 4px; }
.acc-sub { color: var(--muted, #6b7280); }
.acc-who { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 14px; padding: 14px 18px; margin-bottom: 16px; }
.acc-who b { color: var(--text, #111827); font-size: 1.02rem; }
.acc-who span { color: var(--muted, #6b7280); font-size: .86rem; }
.acc-tag { margin-left: auto; font-size: .76rem; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
.acc-tag.full { background: rgba(22,163,74,.12); color: #15803d; }
.acc-tag.old { background: rgba(217,119,6,.12); color: #b45309; }
.acc-tag.lim { background: rgba(8,145,178,.12); color: #0e7490; }
.acc-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 22px 24px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); }
.acc-btns { display: flex; gap: 10px; justify-content: flex-end; border-top: 1px solid var(--border, #e5e7eb); padding-top: 18px; flex-wrap: wrap; }
.acc-btns .btn { border-radius: 8px; font-weight: 600; padding: 10px 28px; }
@media (max-width: 600px) { .acc-card { padding: 16px 14px; } .acc-btns .btn { flex: 1 1 100%; } .acc-tag { margin-left: 0; } }
</style>

<div id="main-content">
  <div class="container-fluid acc-page">
    <div class="acc-head">
      <div>
        <h3><?php echo lang('ui_perm_page_title'); ?></h3>
        <div class="acc-sub"><?php echo lang('ui_perm_page_sub'); ?></div>
      </div>
      <a href="<?php echo base_url('admin/all_employee'); ?>" class="btn btn-outline-secondary" style="border-radius:8px"><?php echo lang('ui_emp_all'); ?></a>
    </div>

    <?php if ($m = $this->session->flashdata('massage')): ?><div class="alert alert-success"><?php echo $e($m); ?></div><?php endif; ?>
    <?php if ($m = $this->session->flashdata('error')): ?><div class="alert alert-danger"><?php echo $e($m); ?></div><?php endif; ?>

    <div class="acc-who">
      <div><b><?php echo $e($emply->empl_name); ?></b><br><span><?php echo $e($emply->empl_no); ?> · <?php echo $e($emply->blanch_name); ?></span></div>
      <?php if (empty($emply->access_limited) && !empty($is_officer)): ?>
        <span class="acc-tag old"><?php echo lang('ui_perm_state_old'); ?></span>
      <?php elseif (empty($emply->access_limited)): ?>
        <span class="acc-tag full"><?php echo lang('ui_perm_state_full'); ?></span>
      <?php else: ?>
        <span class="acc-tag lim"><?php echo lang('ui_perm_state_limited'); ?></span>
      <?php endif; ?>
    </div>

    <?php if (!empty($is_zone)): ?>
      <div class="alert alert-info" style="border-radius:12px">
        <b><?php echo lang('ui_zone_access_title'); ?></b>
        <?php foreach ($zone_list as $zb): ?><span class="badge badge-info" style="margin:0 4px 4px 0;font-size:.8rem"><?php echo $e($zb->blanch_name); ?></span><?php endforeach; ?>
        <div style="margin-top:6px;font-size:.85rem"><?php echo lang('ui_zone_access_note'); ?></div>
      </div>
    <?php endif; ?>

    <?php if (!empty($is_officer)): ?>
      <div class="alert alert-info" style="border-radius:12px">
        <b><?php echo sprintf(lang('ui_off_access_title'), $e($emply->blanch_name)); ?></b>
        <div style="margin-top:6px;font-size:.85rem"><?php echo lang('ui_off_access_note'); ?></div>
        <?php if (empty($emply->access_limited)): ?><div style="margin-top:6px;font-size:.85rem"><?php echo lang('ui_off_access_old'); ?></div><?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($self): ?>
      <div class="alert alert-warning"><?php echo lang('ui_perm_err_self'); ?></div>
    <?php endif; ?>

    <form class="acc-card" method="post" action="<?php echo base_url('admin/save_admin_privillage/' . (int) $emply->empl_id); ?>" id="accForm">
      <?php $pg_values = $values; $pg_keys = $keys; $pg_id = 'accPerms'; $pg_hidden = false; include(__DIR__ . '/_perm_box.php'); ?>
      <?php if (!$self): ?>
      <div class="acc-btns">
        <a href="<?php echo base_url('admin/privillage/' . (int) $emply->empl_id); ?>" class="btn btn-light"><?php echo lang('ui_emp_reset'); ?></a>
        <button type="submit" class="btn btn-primary"><?php echo lang('ui_emp_save'); ?></button>
      </div>
      <?php endif; ?>
    </form>
  </div>
</div>
</div>

<script>
(function () {
  var f = document.getElementById('accForm');
  <?php if ($self): ?>f.querySelectorAll('input').forEach(function (i) { i.disabled = true; }); f.querySelectorAll('[data-all]').forEach(function (b) { b.disabled = true; });<?php endif; ?>
  f.addEventListener('submit', function (ev) {
    if (!f.querySelector('input[type=checkbox]:checked')) { ev.preventDefault(); alert(<?php echo json_encode(lang('ui_perm_err_none')); ?>); }
  });
})();
</script>

<?php include('incs/footer.php'); ?>
