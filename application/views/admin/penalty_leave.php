<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$fmt = function ($d) { return date('d/m/Y', strtotime($d)); };
$tab_label = array('pending' => lang('ui_pl_st_pending'), 'approved' => lang('ui_pl_st_approved'), 'rejected' => lang('ui_pl_st_rejected'), 'all' => lang('ui_pl_all'));
$badge = array('pending' => 'pl-b-pending', 'approved' => 'pl-b-approved', 'rejected' => 'pl-b-rejected');
?>
<style>
.pl-wrap { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 14px; box-shadow: var(--shadow, 0 1px 4px rgba(0,0,0,.06)); padding: 22px; margin-top: 10px; }
.pl-wrap h4 { font-weight: 800; color: var(--text, #111827); margin-bottom: 4px; }
.pl-wrap .pl-sub { color: var(--muted, #6b7280); margin-bottom: 18px; }
.pl-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
.pl-tabs a { padding: 7px 14px; border-radius: 999px; border: 1px solid var(--border, #d1d5db); color: var(--text, #111827); font-weight: 600; font-size: .85rem; text-decoration: none; }
.pl-tabs a.on { background: #0891b2; border-color: #0891b2; color: #fff; }
.pl-tabs a span { margin-left: 6px; background: rgba(0,0,0,.12); border-radius: 999px; padding: 0 7px; font-size: .75rem; }
.pl-card { border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 16px 18px; margin-bottom: 12px; display: flex; gap: 18px; justify-content: space-between; flex-wrap: wrap; }
.pl-card .pl-main { flex: 1 1 380px; min-width: 0; }
.pl-card .pl-name { font-weight: 800; color: var(--text, #111827); font-size: 1rem; }
.pl-card .pl-meta { color: var(--muted, #6b7280); font-size: .82rem; margin: 2px 0 10px; }
.pl-card .pl-days { display: inline-block; background: #ecfeff; color: #0e7490; border-radius: 8px; padding: 4px 10px; font-weight: 700; font-size: .85rem; margin-bottom: 8px; }
html[data-theme="dark"] .pl-card .pl-days { background: rgba(8,145,178,.18); color: #67e8f9; }
.pl-card .pl-reason { color: var(--text, #111827); white-space: pre-line; }
.pl-card .pl-note { color: var(--muted, #6b7280); font-size: .82rem; margin-top: 8px; }
.pl-card .pl-act { flex: 0 0 280px; display: flex; flex-direction: column; gap: 8px; justify-content: center; }
.pl-card .pl-act textarea { border-radius: 8px; font-size: .85rem; min-height: 40px; }
.pl-card .pl-act .btns { display: flex; gap: 8px; }
.pl-card .pl-act .btn { flex: 1; font-weight: 600; border-radius: 8px; }
.pl-b { padding: 3px 12px; border-radius: 999px; font-weight: 700; font-size: .78rem; }
.pl-b-pending { background: #fef3c7; color: #b45309; }
.pl-b-approved { background: #dcfce7; color: #047857; }
.pl-b-rejected { background: #fee2e2; color: #dc2626; }
.pl-empty { text-align: center; color: var(--muted, #6b7280); padding: 30px 0; }
</style>

<div id="main-content">
    <div class="container-fluid">
        <?php if ($m = $this->session->flashdata('massage')): ?><div class="alert alert-success mt-3"><?php echo $m; ?></div><?php endif; ?>
        <?php if ($m = $this->session->flashdata('error')): ?><div class="alert alert-danger mt-3"><?php echo $m; ?></div><?php endif; ?>

        <div class="pl-wrap">
            <h4><?php echo lang('ui_pl_admin_title'); ?></h4>
            <div class="pl-sub"><?php echo lang('ui_pl_admin_sub'); ?></div>

            <div class="pl-tabs">
                <?php foreach ($tabs as $t): $n = $t === 'all' ? array_sum($counts) : (isset($counts[$t]) ? $counts[$t] : 0); ?>
                <a href="<?php echo base_url('admin/penalty_leave?status=' . $t); ?>" class="<?php echo $t === $status ? 'on' : ''; ?>"><?php echo $tab_label[$t]; ?><span><?php echo $n; ?></span></a>
                <?php endforeach; ?>
            </div>

            <?php if (!$rows): ?>
                <div class="pl-empty"><?php echo lang('ui_pl_none'); ?></div>
            <?php endif; ?>

            <?php foreach ($rows as $r): ?>
            <div class="pl-card">
                <div class="pl-main">
                    <div class="pl-name"><?php echo html_escape(trim($r->f_name . ' ' . $r->m_name . ' ' . $r->l_name)); ?></div>
                    <div class="pl-meta">
                        <?php echo html_escape($r->phone_no); ?> &middot; <?php echo html_escape($r->blanch_name); ?> &middot;
                        <?php echo lang('ui_sch_loan_no'); ?>: <?php echo html_escape($r->loan_code); ?> &middot;
                        <?php echo lang('ui_pd_installment'); ?>: <?php echo number_format((float) $r->restration); ?><br>
                        <?php echo lang('ui_pl_by'); ?>: <b><?php echo html_escape($r->empl_name); ?></b> &middot; <?php echo date('d/m/Y H:i', strtotime($r->created_at)); ?>
                    </div>
                    <div class="pl-days">
                        <?php echo $fmt($r->date_from); ?><?php echo $r->date_to !== $r->date_from ? ' &ndash; ' . $fmt($r->date_to) : ''; ?>
                    </div>
                    <div class="pl-reason"><?php echo html_escape($r->reason); ?></div>
                    <?php if ($r->status !== 'pending'): ?>
                    <div class="pl-note">
                        <?php echo html_escape($r->decided_by); ?> &middot; <?php echo $r->decided_at ? date('d/m/Y H:i', strtotime($r->decided_at)) : ''; ?>
                        <?php if ($r->decided_note): ?><br><?php echo lang('ui_pl_admin_note'); ?>: <?php echo html_escape($r->decided_note); ?><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="pl-act">
                    <?php if ($r->status === 'pending'): ?>
                        <?php echo form_open('admin/decide_penalty_leave/' . (int) $r->pl_id); ?>
                            <textarea class="form-control mb-2" name="note" maxlength="500" placeholder="<?php echo lang('ui_pl_note_ph'); ?>"></textarea>
                            <div class="btns">
                                <button type="submit" name="decision" value="reject" class="btn btn-outline-danger"><?php echo lang('ui_pl_reject'); ?></button>
                                <button type="submit" name="decision" value="approve" class="btn btn-success"><?php echo lang('ui_pl_approve'); ?></button>
                            </div>
                        <?php echo form_close(); ?>
                    <?php else: ?>
                        <div class="text-right"><span class="pl-b <?php echo $badge[$r->status]; ?>"><?php echo $tab_label[$r->status]; ?></span></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include('incs/footer.php'); ?>
