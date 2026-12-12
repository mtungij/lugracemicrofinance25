<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

    <div id="main-content" class="profilepage_2 blog-page">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>
                            
                            <li class="breadcrumb-item active">Loan</li>
                            <li class="breadcrumb-item active">View Loan Customer Information</li>
                        </ul>
                    </div>            
                 
                </div>
            </div>

            <?php if ($das = $this->session->flashdata('massage')): ?> 
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <div class="alert alert-dismisible alert-success"> <a href="" class="close">&times;</a> 
                                    <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>
                     <?php if ($das = $this->session->flashdata('error')): ?> 
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <div class="alert alert-dismisible alert-danger"> <a href="" class="close">&times;</a> 
                                    <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>

            <div class="row clearfix">
                <div class="col-lg-12 col-md-12">

<?php
// Customer + guarantor cards. A customer can have several guarantors: the
// first is shown in full, the others are listed by name under it.
$vc_photo = !empty($customer->passport) ? base_url($customer->passport) : base_url('assets/img/male.jpeg');
$vc_name = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
$vc_loans = is_array($loan_history) ? count($loan_history) : 0;
$vc_new = $vc_loans <= 1;
$vc_sps = is_array($sponser_detail) ? array_values($sponser_detail) : array();
$vc_sp = $vc_sps ? $vc_sps[0] : null;
$vc_docs = array();
if (!empty($customer->id_letter_file)) { $vc_docs[] = array($customer->id_letter_file, lang('ui_id_letter')); }
if (!empty($customer->id_card_file)) { $vc_docs[] = array($customer->id_card_file, lang('ui_id_card')); }
?>
<style>
.vc-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-top: 4px solid #10b981; border-radius: 14px; padding: 24px 20px 18px; height: 100%; box-shadow: 0 4px 14px rgba(0,0,0,.05); }
.vc-card.sp { border-top-color: #f97316; background: linear-gradient(180deg, rgba(249,115,22,.07), var(--surface, #fff) 45%); }
.vc-card.cu { background: linear-gradient(180deg, rgba(16,185,129,.07), var(--surface, #fff) 45%); }
.vc-photo { width: 130px; height: 130px; margin: 0 auto 14px; border-radius: 50%; border: 4px solid #10b981; padding: 3px; background: var(--surface, #fff); }
.vc-card.sp .vc-photo { border-color: #f97316; }
.vc-photo img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; max-width: none; }
.vc-name { text-align: center; font-weight: 800; font-size: 1.2rem; text-transform: uppercase; color: #059669; margin: 0 0 6px; line-height: 1.25; }
.vc-card.sp .vc-name { color: #ea580c; }
.vc-phone { text-align: center; color: var(--text-2, #4b5563); margin-bottom: 18px; }
.vc-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--border, #e5e7eb); color: var(--text-2, #4b5563); }
.vc-row b { color: var(--text, #111827); text-align: right; }
.vc-pill { background: #10b981; color: #fff; border-radius: 999px; padding: 3px 12px; font-size: .8rem; font-weight: 600; }
.vc-pill.old { background: #0891b2; }
.vc-docs { margin-top: 14px; }
.vc-docs h6 { font-weight: 800; color: var(--text, #111827); margin-bottom: 8px; }
.vc-docs a { display: block; padding: 3px 0; color: var(--primary, #0891b2); }
.vc-docs .none { color: var(--muted, #9ca3af); font-size: .9rem; }
.vc-more { margin-top: 14px; border-top: 1px dashed var(--border, #e5e7eb); padding-top: 12px; }
.vc-more h6 { font-weight: 800; color: var(--text, #111827); margin-bottom: 8px; }
.vc-more div { display: flex; justify-content: space-between; gap: 10px; padding: 4px 0; color: var(--text-2, #4b5563); }
.vc-more div b { color: var(--text, #111827); text-transform: uppercase; }
</style>
                    <div class="row" style="margin-bottom:20px;">
                        <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-3">
                            <div class="vc-card cu">
                                <div class="vc-photo"><img src="<?php echo $vc_photo; ?>" alt=""></div>
                                <h3 class="vc-name"><?php echo html_escape($vc_name); ?></h3>
                                <div class="vc-phone"><?php echo html_escape($customer->phone_no); ?></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_status'); ?></span><span class="vc-pill<?php echo $vc_new ? '' : ' old'; ?>"><?php echo lang($vc_new ? 'ui_vc_new' : 'ui_vc_returning'); ?></span></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_member_since'); ?></span><b><?php echo html_escape($customer->reg_date); ?></b></div>
                                <?php if (!empty($customer->ward) || !empty($customer->street)): ?>
                                <div class="vc-row"><span><?php echo lang('ui_vc_address'); ?></span><b><?php echo html_escape(trim($customer->ward . ', ' . $customer->street, ', ')); ?></b></div>
                                <?php endif; ?>
                                <div class="vc-docs">
                                    <h6>&#128206; <?php echo lang('ui_vc_cu_docs'); ?>:</h6>
                                    <?php foreach ($vc_docs as $d): ?>
                                    <a href="<?php echo base_url($d[0]); ?>" target="_blank" rel="noopener">&#128196; <?php echo html_escape($d[1]); ?></a>
                                    <?php endforeach; ?>
                                    <?php if (!$vc_docs): ?><span class="none"><?php echo lang('ui_vc_no_docs'); ?></span><?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-3 ml-auto" style="margin-left:auto;">
                            <div class="vc-card sp">
                                <?php if ($vc_sp): ?>
                                <div class="vc-photo"><img src="<?php echo !empty($vc_sp->sp_passport) ? base_url($vc_sp->sp_passport) : base_url('assets/img/male.jpeg'); ?>" alt=""></div>
                                <h3 class="vc-name"><?php echo html_escape(trim($vc_sp->sp_name . ' ' . $vc_sp->sp_mname . ' ' . $vc_sp->sp_lname)); ?></h3>
                                <div class="vc-phone"><?php echo html_escape($vc_sp->sp_phone_no); ?></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_relation'); ?></span><b><?php echo html_escape($vc_sp->sp_relation); ?></b></div>
                                <div class="vc-row"><span><?php echo lang('ui_vc_business'); ?></span><b><?php echo html_escape($vc_sp->sp_bussines_area); ?></b></div>
                                <div class="vc-docs">
                                    <h6>&#128206; <?php echo lang('ui_vc_sp_docs'); ?>:</h6>
                                    <?php if (!empty($vc_sp->sp_id_letter)): ?><a href="<?php echo base_url($vc_sp->sp_id_letter); ?>" target="_blank" rel="noopener">&#128196; <?php echo lang('ui_id_letter'); ?></a><?php endif; ?>
                                    <?php if (!empty($vc_sp->sp_id_card)): ?><a href="<?php echo base_url($vc_sp->sp_id_card); ?>" target="_blank" rel="noopener">&#128196; <?php echo lang('ui_id_card'); ?></a><?php endif; ?>
                                    <?php if (empty($vc_sp->sp_id_letter) && empty($vc_sp->sp_id_card)): ?><span class="none"><?php echo lang('ui_vc_no_docs'); ?></span><?php endif; ?>
                                </div>
                                <?php if (count($vc_sps) > 1): ?>
                                <div class="vc-more">
                                    <h6><?php echo lang('ui_vc_other_sps'); ?>:</h6>
                                    <?php foreach (array_slice($vc_sps, 1) as $o): ?>
                                    <div><b><?php echo html_escape(trim($o->sp_name . ' ' . $o->sp_mname . ' ' . $o->sp_lname)); ?></b><span><?php echo html_escape($o->sp_phone_no); ?></span></div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <div class="vc-photo"><img src="<?php echo base_url('assets/img/male.jpeg'); ?>" alt=""></div>
                                <div class="vc-phone"><?php echo lang('ui_cp_no_guarantors'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

           
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="header">
                              <h2>Collateral</h2>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            
                                    <th>S/No.</th>
                                    <th>Collateral Name</th>
                                    <th>Collateral Condition</th>
                                    <th>Collateral Current Value</th>

                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach ($collateral as $collaterals): ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td><?php echo $collaterals->description; ?> </td>
                                            <td><?php echo $collaterals->co_condition; ?></td>
                                            <td><?php echo number_format($collaterals->value); ?></td>
                                           
                                          </tr>
                                    <?php endforeach; ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
               
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="header">
                              <h2>HISTORIA YA MIKOPO </h2>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            
                                    <th>S/No.</th>
                                    <th>Loan Product</th>
                                    <th>Principal</th>
                                    <th>Principal + Interest</th>
                                    <th>Duration type</th>
                                    <!-- <th>Penalt Paid</th> -->
                                    <th>Disbured Date</th>
                                    <th>End Date</th>
                                    <th>Last Payment</th>
                                    <th>Credit Score</th>
                                   
                                        </tr>
                                   
                                   
                                    <tbody>
                                    <?php $no = 1; ?>
<?php if (empty($loan_history)): ?>
    <tr>
        <td colspan="5">hana mkopo kwenye system</td>
    </tr>
<?php else: ?>
    <?php foreach ($loan_history as $history): ?>
        <tr>
            <td><?php echo $no++; ?>.</td>
            <td><?php echo strtoupper($history->loan_name); ?></td>
            <td><?php echo number_format($history->loan_aprove); ?></td>
            <td><?php echo number_format($history->loan_int); ?></td>

            <td>
    <?php 
    if ($history->day == 1) {
        echo "Siku ({$history->session})";
    } elseif ($history->day == 7) {
        echo "Wiki ({$history->session})";
    } elseif ($history->day == 30 || $history->day == 31 || $history->day == 29 || $history->day == 28) {
        echo "Miezi ({$history->session})"; 
    }
    ?>
</td>

    <!-- </?php 
    if (empty($history->receve_amount)) {
        echo "<span class='badge badge-danger'>Ilisamehewa</span>"; // Badge with red color for "Not Paid"
    } else {
        echo number_format($history->receve_amount); // Format the amount with commas for readability
    }
    ?> -->




            <td><?php echo $history->loan_stat_date; ?> </td>
           <td><?php echo substr($history->loan_end_date, 0,10); ?></td> 
           <td><?= $history->depost_day ?></td>

           <td>
    <?php 
    $loan_end_date = strtotime(substr($history->loan_end_date, 0, 10)); // Convert to timestamp
    $depost_day = strtotime($history->depost_day); // Convert to timestamp
    $status = "Dabo";
    $badge_class = "light"; // Default gray
    $button_class = "btn-success"; // Default button
    $text_color = "text-black"; // Set font color to black
 
   $url = base_url("admin/view_customer_statemnt/{$history->loan_id}"); 

 // Set URL

    if ($depost_day == $loan_end_date) {
        $status = "Imetimia vizuri"; // Achieved
        $badge_class = "light"; 
        $button_class = "btn-success"; // Green button
    } elseif ($depost_day > $loan_end_date && ($depost_day - $loan_end_date) <= (15 * 86400)) {
        $status = "Inaridhisha kiasi"; // Satisfactory
        $badge_class = "light"; 
        $button_class = "btn-warning"; // Yellow button
    } elseif ($depost_day > $loan_end_date && ($depost_day - $loan_end_date) > (15 * 86400)) {
        $status = "umecheleweshwa"; // Requires Improvement
        $badge_class = "light"; 
        $button_class = "btn-danger"; // Red button
    }

    echo "<a href='$url' class='btn $button_class $text_color'>
            <i class='icon-eye'></i> Loan Score <span class='badge badge-$badge_class $text_color'>$status</span>
          </a>";
    ?>
</td>





       
        </tr>
    <?php endforeach; ?>
<?php endif; ?>



                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

<?php
$af = $loan_form;
$af_step = (int) $af->day;
$af_monthly = $af_step >= 28 && $af_step <= 31;
$af_rate_key = array('SIMPLE' => 'ui_af_rate_simple', 'FLAT RATE' => 'ui_af_rate_flat', 'REDUCING' => 'ui_af_rate_reducing');
$af_rate = isset($af_rate_key[$af->rate]) ? lang($af_rate_key[$af->rate]) : $af->rate;
$af_business = '';
foreach (array('bussiness_type', 'business_place') as $k) { if ($af_business === '' && !empty($customer->$k)) { $af_business = $customer->$k; } }
$af_officer = !empty($af->empl_id) ? $this->db->select('empl_name')->get_where('tbl_employee', array('empl_id' => (int) $af->empl_id, 'comp_id' => (int) $af->comp_id))->row() : null;
$af_officer = $af_officer ? $af_officer->empl_name : lang('ui_af_admin');
$af_open = $af->loan_status === 'open';
$af_ro = $af_open ? '' : ' disabled';
$af_cats = $this->db->order_by('loan_name')->get_where('tbl_loan_category', array('comp_id' => (int) $af->comp_id))->result();
$af_catmap = array();
foreach ($af_cats as $c) {
    $af_catmap[$c->category_id] = array('pct' => (float) $c->interest_formular, 'min' => (float) $c->loan_price, 'max' => (float) $c->loan_perday);
}
$af_pct = function ($v) { return rtrim(rtrim(number_format((float) $v, 2), '0'), '.'); };
$af_days = array(lang('ui_af_d_sun'), lang('ui_af_d_mon'), lang('ui_af_d_tue'), lang('ui_af_d_wed'), lang('ui_af_d_thu'), lang('ui_af_d_fri'), lang('ui_af_d_sat'));
?>
<style>
.af-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
.af-head { background: var(--primary-grad, #0891b2); color: #fff; padding: 14px 24px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; font-size: 1.05rem; }
.af-body { padding: 22px 18px 10px; }
.af-body label { font-weight: 600; color: var(--text, #111827); margin-bottom: 8px; display: block; }
.af-body .af-in { height: 46px; border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 0 16px; display: flex; align-items: center; background: var(--surface, #fff); color: var(--text, #111827); width: 100%; font-size: 15px; }
.af-body .af-in.ok { border-color: #10b981; }
.af-body input.af-in, .af-body select.af-in { display: block; outline: none; }
.af-body .af-in:focus { box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
.af-hint { color: var(--muted, #6b7280); font-size: .8rem; margin-top: 5px; }
.af-hint.bad { color: #dc2626; }
.af-officer { display: flex; align-items: center; gap: 14px; background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 10px 16px; color: var(--text, #111827); font-weight: 500; }
.af-officer .av { width: 62px; height: 62px; border-radius: 50%; border: 2px solid #0891b2; flex: 0 0 62px; display: flex; align-items: center; justify-content: center; background: var(--surface, #fff); font-weight: 800; color: #0891b2; font-size: 1.3rem; }
.af-cal { display: inline-flex; align-items: center; gap: 14px; background: rgba(8,145,178,.07); border: 1px solid rgba(8,145,178,.35); border-radius: 12px; padding: 12px 18px; cursor: pointer; text-align: left; color: var(--text, #111827); margin: 6px 0 16px; }
.af-cal .ic { width: 40px; height: 40px; border-radius: 8px; background: #0891b2; color: #fff; display: flex; align-items: center; justify-content: center; }
.af-cal b { color: #0e7490; display: block; }
.af-cal small { color: var(--text-2, #4b5563); }
.af-actions { border-top: 1px solid var(--border, #e5e7eb); padding: 18px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.af-actions .btn { min-width: 140px; font-weight: 600; }
/* calendar modal */
#afCalModal .modal-dialog { max-width: 900px; }
#afCalModal .modal-content { background: var(--surface, #fff); color: var(--text, #111827); border: 0; border-radius: 16px; overflow: hidden; }
#afCalModal .kc-top { padding: 20px 24px 14px; position: relative; }
#afCalModal .kc-title { color: #0e7490; font-weight: 800; letter-spacing: 3px; font-size: .85rem; text-transform: uppercase; }
#afCalModal .kc-sub { color: var(--text-2, #4b5563); margin-top: 2px; }
#afCalModal .kc-x { position: absolute; top: 16px; right: 18px; width: 34px; height: 34px; border-radius: 50%; border: 0; background: var(--surface-2, #f3f4f6); color: var(--text, #111827); font-size: 18px; line-height: 1; }
#afCalModal .kc-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 16px; }
#afCalModal .kc-tile { border: 1px solid var(--border, #e5e7eb); border-radius: 10px; padding: 12px 14px; }
#afCalModal .kc-tile span { display: block; font-size: .72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--text-2, #4b5563); }
#afCalModal .kc-tile b { display: block; font-size: 1.2rem; margin-top: 4px; color: var(--text, #111827); }
#afCalModal .kc-tile.t { background: rgba(8,145,178,.08); border-color: rgba(8,145,178,.3); }
#afCalModal .kc-tile.t span, #afCalModal .kc-tile.t b { color: #0e7490; }
#afCalModal .kc-tile.g { background: rgba(16,185,129,.08); border-color: rgba(16,185,129,.3); }
#afCalModal .kc-tile.g span, #afCalModal .kc-tile.g b { color: #047857; }
#afCalModal .kc-dates { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 14px; }
#afCalModal .kc-dates span { display: block; font-size: .72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--text-2, #4b5563); }
#afCalModal .kc-dates b { color: var(--text, #111827); }
#afCalModal .kc-scroll { max-height: 55vh; overflow: auto; }
#afCalModal table { width: 100%; margin: 0; border-collapse: collapse; }
#afCalModal thead th { position: sticky; top: 0; background: #0891b2; color: #fff; font-size: .75rem; letter-spacing: 1px; text-transform: uppercase; padding: 12px 16px; font-weight: 700; }
#afCalModal td { padding: 11px 16px; border-bottom: 1px solid var(--border, #e5e7eb); color: var(--text, #111827); }
#afCalModal .r { text-align: right; }
#afCalModal td.paid { color: #059669; }
#afCalModal td.bal { font-weight: 700; }
#afCalModal tr.sun td { background: rgba(239,68,68,.08); }
#afCalModal tfoot td { background: var(--surface-2, #f9fafb); font-weight: 800; }
#afCalModal .kc-note { padding: 12px 24px; color: var(--text-2, #4b5563); font-size: .8rem; border-top: 1px solid var(--border, #e5e7eb); }
#afCalModal .kc-foot { padding: 14px 24px; border-top: 1px solid var(--border, #e5e7eb); display: flex; justify-content: flex-end; gap: 10px; }
@media (max-width: 767px) { #afCalModal .kc-tiles, #afCalModal .kc-dates { grid-template-columns: repeat(2, 1fr); } }
</style>
                <div class="col-md-12">
                    <div class="af-card">
                        <div class="af-head"><?php echo lang('ui_af_title'); ?></div>
            <?php echo form_open("admin/aprove_loan/{$af->loan_id}", array('id' => 'afForm')); ?>
                        <input type="hidden" name="penat_status" value="YES">
                        <div class="af-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label for="afCat">* <?php echo lang('ui_af_category'); ?>:</label>
                                    <select id="afCat" name="category_id" class="af-in ok"<?php echo $af_ro; ?>>
                                        <?php foreach ($af_cats as $c): ?>
                                        <option value="<?php echo (int) $c->category_id; ?>"<?php echo (int) $c->category_id === (int) $af->category_id ? ' selected' : ''; ?>><?php echo html_escape($c->loan_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="af-hint" id="afCatHint"></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_applied'); ?>:</label>
                                    <div class="af-in"><?php echo number_format((float) $af->how_loan); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label for="afAmount">* <?php echo lang('ui_af_approved'); ?>:</label>
                                    <input type="number" min="1" step="any" id="afAmount" name="how_loan" class="af-in ok" value="<?php echo html_escape($af->how_loan); ?>" required<?php echo $af_ro; ?>>
                                    <div class="af-hint bad" id="afAmountHint"></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label for="afDay">* <?php echo lang('ui_af_cycle'); ?>:</label>
                                    <select id="afDay" name="day" class="af-in ok"<?php echo $af_ro; ?>>
                                        <option value="1"<?php echo $af_step === 1 ? ' selected' : ''; ?>><?php echo lang('ui_af_daily'); ?></option>
                                        <option value="7"<?php echo $af_step === 7 ? ' selected' : ''; ?>><?php echo lang('ui_af_weekly'); ?></option>
                                        <option value="30"<?php echo $af_monthly ? ' selected' : ''; ?>><?php echo lang('ui_af_monthly'); ?></option>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label for="afSessions">* <?php echo lang('ui_af_sessions'); ?>:</label>
                                    <input type="number" min="1" max="1000" step="1" id="afSessions" name="session" class="af-in ok" value="<?php echo (int) $af->session; ?>" required<?php echo $af_ro; ?>>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label><?php echo lang('ui_af_business'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af_business !== '' ? $af_business : '-'); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label><?php echo lang('ui_af_date'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af->loan_day); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label><?php echo lang('ui_af_officer'); ?>:</label>
                                    <div class="af-officer"><span class="av"><?php echo html_escape(strtoupper(substr(trim($af_officer), 0, 1))); ?></span><?php echo html_escape($af_officer); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label><?php echo lang('ui_af_purpose'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af->reason !== '' ? $af->reason : '-'); ?></div>
                                </div>
                            </div>
                            <button type="button" class="af-cal" data-toggle="modal" data-target="#afCalModal">
                                <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                                <span><b><?php echo lang('ui_af_cal_btn'); ?></b><small><?php echo lang('ui_af_cal_sub'); ?></small></span>
                                <span>&rsaquo;</span>
                            </button>
                        </div>
                        <?php if ($af_open && !empty($other_active)): ?>
                        <div style="margin:0 18px 16px;padding:12px 16px;border-radius:10px;border:1px solid rgba(220,38,38,.45);background:rgba(220,38,38,.08);color:var(--text,#111827);">
                            <strong><?php echo lang('ui_af_busy_title'); ?></strong>
                            <?php echo html_escape(sprintf(lang('ui_af_busy_text'), $other_active->loan_code, $other_active->loan_status, number_format((float) $other_active->how_loan))); ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!$af_open):
                            // Why there is no Approve / Reject: the loan is past the approval step.
                            $af_state = array('aproved' => 'ui_af_st_aproved', 'disbarsed' => 'ui_af_st_disbarsed', 'withdrawal' => 'ui_af_st_running',
                                'out' => 'ui_af_st_running', 'done' => 'ui_af_st_done', 'reject' => 'ui_af_st_reject');
                            $af_key = isset($af_state[$af->loan_status]) ? $af_state[$af->loan_status] : 'ui_af_st_other'; ?>
                        <div style="margin:0 18px 16px;padding:12px 16px;border-radius:10px;border:1px solid rgba(245,158,11,.45);background:rgba(245,158,11,.1);color:var(--text,#111827);">
                            <strong><?php echo lang('ui_af_st_title'); ?></strong>
                            <?php echo html_escape(sprintf(lang($af_key), $af->loan_status, $af->loan_code)); ?>
                        </div>
                        <?php endif; ?>
                        <div class="af-actions">
                            <?php if ($af_open): ?>
                            <?php if (empty($other_active)): ?>
                            <button type="submit" class="btn btn-success"><?php echo lang('ui_af_approve'); ?></button>
                            <?php endif; ?>
                            <a href="<?php echo base_url("admin/reject_loan/{$af->loan_id}"); ?>" class="btn btn-danger"><?php echo lang('ui_af_reject'); ?></a>
                            <?php endif; ?>
                            <a href="<?php echo base_url("admin/loan_pending"); ?>" class="btn btn-secondary"><?php echo lang('ui_af_back'); ?></a>
                        </div>
            <?php echo form_close();  ?>
                    </div>
                </div>

<div class="modal fade" id="afCalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="kc-top">
                <div class="kc-title"><?php echo lang('ui_af_cal_title'); ?></div>
                <div class="kc-sub"><?php echo lang('ui_af_cal_sub'); ?></div>
                <button type="button" class="kc-x" data-dismiss="modal" aria-label="Close">&times;</button>
                <div class="kc-tiles">
                    <div class="kc-tile"><span><?php echo lang('ui_af_sum_loan'); ?></span><b id="kcLoan"></b></div>
                    <div class="kc-tile"><span><?php echo lang('ui_af_interest'); ?></span><b id="kcInt"></b></div>
                    <div class="kc-tile t"><span><?php echo lang('ui_af_total'); ?></span><b id="kcTotal"></b></div>
                    <div class="kc-tile g"><span><?php echo lang('ui_af_each'); ?></span><b id="kcEach"></b></div>
                </div>
                <div class="kc-dates">
                    <div><span><?php echo lang('ui_af_approve_date'); ?></span><b id="kcStart"></b></div>
                    <div><span><?php echo lang('ui_af_first_due'); ?></span><b id="kcFirst"></b></div>
                    <div><span><?php echo lang('ui_af_last_due'); ?></span><b id="kcLast"></b></div>
                </div>
            </div>
            <div class="kc-scroll">
                <table>
                    <thead><tr><th><?php echo lang('ui_af_no'); ?></th><th><?php echo lang('ui_af_due_date'); ?></th><th><?php echo lang('ui_af_dayname'); ?></th><th class="r"><?php echo lang('ui_af_due'); ?></th><th class="r"><?php echo lang('ui_af_paid_sum'); ?></th><th class="r"><?php echo lang('ui_af_balance'); ?></th></tr></thead>
                    <tbody id="kcRows"></tbody>
                    <tfoot><tr><td colspan="3" class="r"><?php echo lang('ui_af_sum'); ?></td><td class="r" id="kcFootTotal"></td><td colspan="2"></td></tr></tfoot>
                </table>
            </div>
            <div class="kc-note"><?php echo lang('ui_af_cal_note'); ?></div>
            <div class="kc-foot">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_af_cancel'); ?></button>
                <a href="#" id="kcPdf" class="btn btn-success" target="_blank" rel="noopener"><i class="fa fa-download"></i> <?php echo lang('ui_af_pdf'); ?></a>
            </div>
        </div>
    </div>
</div>
<script>
// Same formulas as Admin::disburse and Queries::loan_preview_schedule (given today).
(function () {
    var cfg = <?php echo json_encode(array('rate' => (string) $af->rate, 'rateLabel' => $af_rate, 'cats' => $af_catmap, 'days' => $af_days,
        'pdf' => base_url('admin/loan_calendar_pdf/' . (int) $af->loan_id),
        'hint' => lang('ui_af_cat_hint'), 'range' => lang('ui_af_err_range'))); ?>;
    var $id = function (x) { return document.getElementById(x); };
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function pct(v) { return (Math.round(v * 100) / 100).toString(); }
    function cat() { return cfg.cats[$id('afCat').value] || { pct: 0, min: 0, max: 0 }; }
    function checks() {
        var c = cat(), a = parseFloat($id('afAmount').value) || 0;
        $id('afCatHint').textContent = cfg.hint.replace('%s%%', pct(c.pct) + '%').replace('%s', cfg.rateLabel).replace('%s', fmt(c.min)).replace('%s', fmt(c.max));
        var bad = (c.min > 0 && a < c.min) || (c.max > 0 && a > c.max);
        $id('afAmountHint').textContent = bad ? cfg.range.replace('%s', fmt(c.min)).replace('%s', fmt(c.max)) : '';
    }
    function build() {
        var a = parseFloat($id('afAmount').value) || 0, p = cat().pct;
        var step = parseInt($id('afDay').value, 10) || 1, count = Math.max(1, parseInt($id('afSessions').value, 10) || 1);
        var total, each, interest, end = step * count, now = new Date();
        if (cfg.rate === 'FLAT RATE') {
            interest = p / 100 * a * Math.floor(end / 30); total = a + interest; each = total / count;
        } else if (cfg.rate === 'REDUCING') {
            var dim = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate(), m = end / dim, r = p / 1200;
            each = r > 0 ? r * a * Math.pow(1 + r, m) / (Math.pow(1 + r, m) - 1) : a / m;
            total = each * m; interest = total - a;
        } else {
            interest = p / 100 * a; total = a + interest; each = total / count;
        }
        $id('kcLoan').textContent = fmt(a); $id('kcInt').textContent = fmt(interest);
        $id('kcTotal').textContent = fmt(total); $id('kcEach').textContent = fmt(each);
        $id('kcFootTotal').textContent = fmt(total);
        $id('kcStart').textContent = ymd(now) + ' (' + cfg.days[now.getDay()] + ')';
        var html = '', paid = 0, first = null, last = null, monthly = step >= 28 && step <= 31;
        for (var i = 1; i <= count; i++) {
            var d;
            if (monthly) {
                d = new Date(now.getFullYear(), now.getMonth() + i, 1);
                d.setDate(Math.min(now.getDate(), new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate()));
            } else {
                d = new Date(now.getFullYear(), now.getMonth(), now.getDate() + i * step);
            }
            if (!first) { first = d; } last = d;
            var due = i < count ? each : Math.max(0, total - each * (count - 1));
            paid += due;
            html += '<tr' + (d.getDay() === 0 ? ' class="sun"' : '') + '><td>' + i + '.</td><td>' + ymd(d) + '</td><td>' + cfg.days[d.getDay()] +
                '</td><td class="r">' + fmt(due) + '</td><td class="r paid">' + fmt(paid) + '</td><td class="r bal">' + fmt(Math.max(0, total - paid)) + '</td></tr>';
        }
        $id('kcRows').innerHTML = html;
        $id('kcFirst').textContent = ymd(first) + ' (' + cfg.days[first.getDay()] + ')';
        $id('kcLast').textContent = ymd(last) + ' (' + cfg.days[last.getDay()] + ')';
        $id('kcPdf').href = cfg.pdf + '?category_id=' + encodeURIComponent($id('afCat').value) + '&day=' + step + '&session=' + count + '&how_loan=' + encodeURIComponent(a);
    }
    document.addEventListener('DOMContentLoaded', function () {
        $('#afCalModal').appendTo('body').on('show.bs.modal', build);
        ['afCat', 'afAmount'].forEach(function (x) { $id(x).addEventListener('input', checks); $id(x).addEventListener('change', checks); });
        checks();
    });
})();
</script>

                </div>
            </div>
        </div>
   



<?php include('incs/footer.php'); ?>



<script>
    function getDate(data){
  let now = new Date();
  let bod = (new Date(data));

  let age = now.getFullYear() - bod.getFullYear();
   let _age = document.querySelector("#age");
   _age.value = age;
 //alert(age)
}
</script>


<script>
$(document).ready(function(){
$('#blanch').change(function(){
var blanch_id = $('#blanch').val();
//alert(blanch_id)
if(blanch_id != ''){

$.ajax({
url:"<?php echo base_url(); ?>admin/fetch_employee_blanch",
method:"POST",
data:{blanch_id:blanch_id},
success:function(data)
{
$('#empl').html(data);
//$('#district').html('<option value="">All</option>');
}
});
}
else
{
$('#empl').html('<option value="">Select Employee</option>');
//$('#district').html('<option value="">All</option>');
}
});



// $('#customer').change(function(){
// var customer_id = $('#customer').val();
//  //alert(customer_id)
// if(customer_id != '')
// {
// $.ajax({
// url:"<?php echo base_url(); ?>admin/fetch_data_vipimioData",
// method:"POST",
// data:{customer_id:customer_id},
// success:function(data)
// {
// $('#loan').html(data);
// //$('#malipo_name').html('<option value="">select center</option>');
// }
// });
// }
// else
// {
// $('#loan').html('<option value="">Select Active loan</option>');
// //$('#malipo_name').html('<option value="">chagua vipimio</option>');
// }
// });

// $('#social').change(function(){
//  var district_id = $('#social').val();
//  if(district_id != '')
//  {
//   $.ajax({
//    url:"<?php echo base_url(); ?>user/fetch_data_malipo",
//    method:"POST",
//    data:{district_id:district_id},
//    success:function(data)
//    {
//     $('#malipo_name').html(data);
//     //$('#malipo').html('<option value="">chagua malipo</option>');
//    }
//   });
//  }
//  else
//  {
//   //$('#vipimio').html('<option value="">chagua vipimio</option>');
//   $('#malipo_name').html('<option value="">chagua vipimio</option>');
//  }
// });


});
</script>