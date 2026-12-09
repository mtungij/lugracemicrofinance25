<?php
/*
 * Customer profile card + guarantors table (shared by customer_profile,
 * search_customer and sponser_view).
 * Needs: $cc_customer (customer row with passport, customer_status, reg_date),
 *        $cc_guarantors (array of tbl_sponser rows),
 *        $cc_can_delete (optional, true = show a delete button per guarantor).
 */
if (empty($cc_customer)) {
    return;
}
$cc_del = !empty($cc_can_delete);
?>
<?php
$cp = $cc_customer;
$cp_photo = !empty($cp->passport) ? base_url($cp->passport) : base_url('assets/img/male.jpeg');
$cp_name = trim($cp->f_name . ' ' . $cp->m_name . ' ' . $cp->l_name);
$cp_status_map = array('open' => 'green', 'pending' => 'amber', 'close' => 'muted', 'out' => 'red');
$cp_status = isset($cp->customer_status) ? $cp->customer_status : '';
$cp_tone = isset($cp_status_map[$cp_status]) ? $cp_status_map[$cp_status] : 'muted';
$cp_label = $cp_status !== '' && lang('ui_cs_' . $cp_status) ? lang('ui_cs_' . $cp_status) : ucfirst($cp_status);
?>
<style>
.cp-banner { background: var(--primary-grad, #0891b2); color: #fff; border-radius: var(--radius, 12px); padding: 22px 28px; margin-bottom: 20px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; font-size: 1.25rem; }
.cp-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-top: 4px solid #10b981; border-radius: var(--radius, 12px); box-shadow: var(--shadow, none); padding: 22px 16px 16px; text-align: center; height: 100%; }
.cp-photo { width: 150px; height: 150px; margin: 0 auto 16px; border-radius: 50%; border: 5px solid #10b981; padding: 4px; background: var(--surface, #fff); }
.cp-photo img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; max-width: none; }
.cp-btn { display: inline-flex; align-items: center; gap: 6px; background: var(--primary, #0891b2); color: #fff !important; border-radius: 6px; padding: 8px 16px; font-weight: 600; font-size: .9rem; text-decoration: none !important; }
.cp-btn:hover { background: var(--primary-700, #0e7490); }
.cp-btn svg { width: 16px; height: 16px; }
.cp-name { color: #10b981; font-weight: 800; font-size: 1.45rem; text-transform: uppercase; margin: 22px 0 6px; }
.cp-phone { color: var(--text, #111827); font-weight: 800; font-size: 1.15rem; letter-spacing: .5px; margin-bottom: 18px; }
.cp-meta { background: var(--surface-2, #f9fafb); border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.06); padding: 6px 16px; text-align: left; }
.cp-meta .row-i { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; color: var(--text-2, #4b5563); font-size: 1rem; }
.cp-meta .row-i + .row-i { border-top: 1px solid var(--border, #e5e7eb); }
.cp-meta .row-i b { font-weight: 500; color: var(--text, #111827); }
.cp-badge { padding: 4px 10px; border-radius: 4px; font-weight: 500; color: #fff; }
.cp-badge.green { background: #10b981; } .cp-badge.amber { background: #f59e0b; } .cp-badge.red { background: #ef4444; } .cp-badge.muted { background: #6b7280; }
.cp-guar h3 { font-weight: 800; font-size: 1.5rem; color: var(--text, #111827); margin: 6px 0 16px; }
.cp-guar .tbl-wrap { border: 1px solid var(--border, #e5e7eb); border-radius: 6px; overflow-x: auto; background: var(--surface, #fff); }
.cp-guar table { width: 100%; margin: 0; }
.cp-guar th { background: var(--surface-2, #f3f4f6); text-transform: uppercase; font-weight: 700; font-size: .85rem; padding: 16px 20px; white-space: nowrap; color: var(--text, #111827); }
.cp-guar td { padding: 14px 20px; border-top: 1px solid var(--border, #e5e7eb); color: var(--text-2, #374151); }
.cp-guar td.empty { text-align: center; }
.cp-g { display: flex; align-items: center; gap: 10px; }
.cp-g img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; max-width: none; display: block; border: 2px solid #10b981; }
.cp-g small { display: block; color: var(--muted, #6b7280); }
.cp-docs a { display: inline-block; margin-right: 8px; font-size: .85rem; font-weight: 600; }
.cp-del { background: #fee2e2; color: #b91c1c; border: 0; border-radius: 6px; padding: 6px 12px; font-weight: 600; cursor: pointer; }
.cp-del:hover { background: #ef4444; color: #fff; }
</style>

<div class="cp-banner"><?php echo lang('ui_cp_title'); ?></div>

<div class="row clearfix mb-4">
    <div class="col-lg-4 col-md-5 mb-3">
        <div class="cp-card">
            <div class="cp-photo"><img src="<?php echo $cp_photo; ?>" alt=""></div>
            <a href="<?php echo base_url('oficer/customer_details/' . $cp->customer_id); ?>" class="cp-btn"><?php echo ui_icon('camera'); ?> <?php echo lang('ui_cp_update_passport'); ?></a>
            <div class="cp-name"><?php echo html_escape($cp_name); ?></div>
            <div class="cp-phone"><?php echo html_escape($cp->phone_no); ?></div>
            <div class="cp-meta">
                <div class="row-i"><span><?php echo lang('ui_cp_status'); ?></span><span class="cp-badge <?php echo $cp_tone; ?>"><?php echo html_escape($cp_label); ?></span></div>
                <div class="row-i"><span><?php echo lang('ui_cp_member_since'); ?></span><b><?php echo html_escape(isset($cp->reg_date) ? $cp->reg_date : ''); ?></b></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8 col-md-7 cp-guar">
        <h3><?php echo lang('ui_cp_guarantors'); ?></h3>
        <div class="tbl-wrap">
            <table>
                <thead><tr>
                    <th><?php echo lang('ui_cp_sno'); ?></th>
                    <th><?php echo lang('ui_cp_full_name'); ?></th>
                    <th><?php echo lang('ui_cp_mobile'); ?></th>
                    <th><?php echo lang('ui_cp_relation'); ?></th>
                    <th><?php echo lang('ui_cp_business'); ?></th>
                    <th><?php echo lang('ui_cp_docs'); ?></th>
                    <?php if ($cc_del): ?><th></th><?php endif; ?>
                </tr></thead>
                <tbody>
                <?php if (empty($cc_guarantors)): ?>
                    <tr><td colspan="<?php echo $cc_del ? 7 : 6; ?>" class="empty"><?php echo lang('ui_cp_no_guarantors'); ?></td></tr>
                <?php else: $n = 1; foreach ($cc_guarantors as $g): ?>
                    <tr>
                        <td><?php echo $n++; ?>.</td>
                        <td>
                            <div class="cp-g">
                                <img src="<?php echo !empty($g->sp_passport) ? base_url($g->sp_passport) : base_url('assets/img/male.jpeg'); ?>" alt="">
                                <div>
                                    <?php echo html_escape(trim($g->sp_name . ' ' . $g->sp_mname . ' ' . $g->sp_lname)); ?>
                                    <?php if (!empty($g->sp_nickname)): ?><small>(<?php echo html_escape($g->sp_nickname); ?>)</small><?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><?php echo html_escape($g->sp_phone_no); ?></td>
                        <td><?php echo html_escape($g->sp_relation); ?></td>
                        <td><?php echo html_escape($g->sp_bussines_area); ?></td>
                        <td class="cp-docs">
                            <?php if (!empty($g->sp_id_card)): ?><a href="<?php echo base_url($g->sp_id_card); ?>" target="_blank" rel="noopener"><?php echo lang('ui_sp_id_card_short'); ?></a><?php endif; ?>
                            <?php if (!empty($g->sp_id_letter)): ?><a href="<?php echo base_url($g->sp_id_letter); ?>" target="_blank" rel="noopener"><?php echo lang('ui_sp_id_letter_short'); ?></a><?php endif; ?>
                            <?php if (empty($g->sp_id_card) && empty($g->sp_id_letter)): ?>&mdash;<?php endif; ?>
                        </td>
                        <?php if ($cc_del): ?>
                        <td>
                            <?php echo form_open('oficer/delete_sponser/' . (int) $g->sp_id, array('onsubmit' => 'return confirm(' . html_escape(json_encode(sprintf(lang('ui_sp_delete_confirm'), trim($g->sp_name . ' ' . $g->sp_lname)))) . ');', 'style' => 'margin:0')); ?>
                                <button type="submit" class="cp-del"><?php echo lang('ui_delete'); ?></button>
                            <?php echo form_close(); ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

