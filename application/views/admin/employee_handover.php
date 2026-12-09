<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// Hand over an employee's customers and loans, then delete them (Admin::employee_handover).
$e = function ($v) { return html_escape((string) $v); };
$tot = array('active_customers' => 0, 'active_loans' => 0, 'customers' => 0, 'loans' => 0);
foreach ($branches as $b) { foreach ($tot as $k => $v) { $tot[$k] += (int) $b['counts'][$k]; } }
$blocked = false;
foreach ($branches as $b) { if (!$b['candidates']) { $blocked = true; } }
?>
<style>
.ho-page { padding-top: 24px; }
.ho-card { max-width: 760px; background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 26px 28px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); }
.ho-card h3 { font-weight: 800; color: var(--text, #111827); margin: 0 0 10px; }
.ho-lead { color: var(--text, #374151); line-height: 1.6; margin-bottom: 18px; }
.ho-branch { border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; background: var(--surface-2, #f8fafc); }
.ho-branch .ho-bname { font-weight: 800; color: var(--text, #111827); }
.ho-branch .ho-counts { color: var(--muted, #6b7280); font-size: .84rem; margin: 2px 0 10px; }
.ho-branch label { font-weight: 700; margin-bottom: 6px; display: block; color: var(--text, #111827); }
.ho-branch .form-control { height: 48px; border-radius: 8px; }
.ho-none { color: #b91c1c; font-size: .86rem; font-weight: 600; }
.ho-btns { display: flex; gap: 10px; justify-content: flex-end; margin-top: 18px; flex-wrap: wrap; }
.ho-btns .btn { border-radius: 8px; font-weight: 600; padding: 10px 24px; }
@media (max-width: 600px) { .ho-card { padding: 18px 16px; } .ho-btns .btn { flex: 1 1 100%; } .ho-branch .form-control { font-size: 16px; } }
</style>

<div id="main-content">
  <div class="container-fluid ho-page">
    <?php if ($m = $this->session->flashdata('error')): ?><div class="alert alert-danger" style="max-width:760px"><?php echo $e($m); ?></div><?php endif; ?>

    <form class="ho-card" method="post" action="<?php echo base_url('admin/employee_handover/' . (int) $emp->empl_id); ?>" id="hoForm">
      <h3><?php echo lang('ui_ho_title'); ?></h3>
      <div class="ho-lead">
        <?php echo sprintf(lang('ui_ho_lead'), '<b>' . $e($emp->empl_name) . '</b>', (int) $tot['active_loans'], (int) $tot['active_customers'], (int) $tot['customers'], (int) $tot['loans']); ?>
      </div>

      <?php foreach ($branches as $bid => $b): ?>
        <div class="ho-branch">
          <div class="ho-bname"><?php echo $e($b['name']); ?></div>
          <div class="ho-counts"><?php echo sprintf(lang('ui_ho_counts'), (int) $b['counts']['customers'], (int) $b['counts']['active_customers'], (int) $b['counts']['loans'], (int) $b['counts']['active_loans']); ?></div>
          <?php if ($b['candidates']): ?>
            <label for="to<?php echo (int) $bid; ?>"><?php echo lang('ui_ho_pick'); ?></label>
            <select class="form-control" name="to[<?php echo (int) $bid; ?>]" id="to<?php echo (int) $bid; ?>" required>
              <option value=""><?php echo sprintf(lang('ui_ho_pick_ph'), $e($b['name'])); ?></option>
              <?php foreach ($b['candidates'] as $c): ?>
                <option value="<?php echo (int) $c->empl_id; ?>"><?php echo $e($c->empl_name); ?><?php echo $c->position ? ' — ' . $e($c->position) : ''; ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <div class="ho-none"><?php echo sprintf(lang('ui_ho_no_staff'), $e($b['name'])); ?></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <div class="ho-btns">
        <a href="<?php echo base_url('admin/all_employee'); ?>" class="btn btn-light"><?php echo lang('ui_ho_cancel'); ?></a>
        <button type="submit" class="btn btn-danger"<?php echo $blocked ? ' disabled' : ''; ?>><?php echo lang('ui_ho_submit'); ?></button>
      </div>
    </form>
  </div>
</div>
</div>

<script>
document.getElementById('hoForm').addEventListener('submit', function (ev) {
  if (!confirm(<?php echo json_encode(sprintf(lang('ui_ho_confirm'), $emp->empl_name)); ?>)) ev.preventDefault();
});
</script>

<?php include('incs/footer.php'); ?>
