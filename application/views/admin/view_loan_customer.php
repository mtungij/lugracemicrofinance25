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
$af_cycle = $af_step === 1 ? 'ui_af_daily' : ($af_step === 7 ? 'ui_af_weekly' : ($af_step >= 28 && $af_step <= 31 ? 'ui_af_monthly' : ''));
$af_rate_key = array('SIMPLE' => 'ui_af_rate_simple', 'FLAT RATE' => 'ui_af_rate_flat', 'REDUCING' => 'ui_af_rate_reducing');
$af_rate = isset($af_rate_key[$af->rate]) ? lang($af_rate_key[$af->rate]) : $af->rate;
$af_business = '';
foreach (array('bussiness_type', 'business_place') as $k) { if ($af_business === '' && !empty($customer->$k)) { $af_business = $customer->$k; } }
$af_officer = !empty($af->empl_id) ? $this->db->select('empl_name')->get_where('tbl_employee', array('empl_id' => (int) $af->empl_id, 'comp_id' => (int) $af->comp_id))->row() : null;
$af_officer = $af_officer ? $af_officer->empl_name : lang('ui_af_admin');
$af_open = in_array($af->loan_status, array('open'), true);
?>
<style>
.af-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
.af-head { background: var(--primary-grad, #0891b2); color: #fff; padding: 14px 24px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; font-size: 1.05rem; }
.af-body { padding: 22px 18px 10px; }
.af-body label { font-weight: 600; color: var(--text, #111827); margin-bottom: 8px; display: block; }
.af-body .af-in { height: 46px; border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 0 16px; display: flex; align-items: center; justify-content: space-between; background: var(--surface, #fff); color: var(--text, #111827); width: 100%; font-size: 15px; }
.af-body .af-in.ok { border-color: #10b981; }
.af-body input.af-in { display: block; outline: none; }
.af-body input.af-in:focus { box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
.af-hint { color: var(--muted, #6b7280); font-size: .8rem; margin-top: 5px; }
.af-officer { display: flex; align-items: center; gap: 14px; background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 10px 16px; color: var(--text, #111827); font-weight: 500; }
.af-officer .av { width: 62px; height: 62px; border-radius: 50%; border: 2px solid #0891b2; padding: 2px; flex: 0 0 62px; display: flex; align-items: center; justify-content: center; background: var(--surface, #fff); font-weight: 800; color: #0891b2; font-size: 1.3rem; }
.af-cal { display: inline-flex; align-items: center; gap: 14px; background: rgba(8,145,178,.07); border: 1px solid rgba(8,145,178,.35); border-radius: 12px; padding: 12px 18px; cursor: pointer; text-align: left; color: var(--text, #111827); margin: 6px 0 16px; }
.af-cal .ic { width: 40px; height: 40px; border-radius: 8px; background: #0891b2; color: #fff; display: flex; align-items: center; justify-content: center; }
.af-cal b { color: #0e7490; display: block; }
.af-cal small { color: var(--text-2, #4b5563); }
.af-actions { border-top: 1px solid var(--border, #e5e7eb); padding: 18px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.af-actions .btn { min-width: 140px; font-weight: 600; }
.af-sum { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
.af-sum div { flex: 1 1 140px; background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; padding: 10px 12px; color: var(--text-2, #4b5563); font-size: .85rem; }
.af-sum b { display: block; color: var(--text, #111827); font-size: 1.05rem; }
#afCalModal .modal-content { background: var(--surface, #fff); color: var(--text, #111827); }
#afCalModal table td, #afCalModal table th { color: var(--text, #111827); border-color: var(--border, #e5e7eb); }
</style>
                <div class="col-md-12">
                    <div class="af-card">
                        <div class="af-head"><?php echo lang('ui_af_title'); ?></div>
            <?php echo form_open("admin/aprove_loan/{$af->loan_id}"); ?>
                        <input type="hidden" name="penat_status" value="YES">
                        <div class="af-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_category'); ?>:</label>
                                    <div class="af-in ok"><span><?php echo html_escape($af->loan_name); ?></span></div>
                                    <div class="af-hint"><?php echo html_escape(sprintf(lang('ui_af_cat_hint'), rtrim(rtrim(number_format((float) $af->interest_formular, 2), '0'), '.'), $af_rate, number_format((float) $af->loan_price), number_format((float) $af->loan_perday))); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_applied'); ?>:</label>
                                    <div class="af-in"><?php echo number_format((float) $af->how_loan); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label for="afAmount">* <?php echo lang('ui_af_approved'); ?>:</label>
                                    <input type="number" min="1" step="any" id="afAmount" name="how_loan" class="af-in ok" value="<?php echo html_escape($af->how_loan); ?>" required<?php echo $af_open ? '' : ' readonly'; ?>>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_cycle'); ?>:</label>
                                    <div class="af-in ok"><?php echo $af_cycle ? lang($af_cycle) : sprintf(lang('ui_af_every_days'), $af_step); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_sessions'); ?>:</label>
                                    <div class="af-in ok"><?php echo (int) $af->session; ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_business'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af_business !== '' ? $af_business : '-'); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_date'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af->loan_day); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label>* <?php echo lang('ui_af_officer'); ?>:</label>
                                    <div class="af-officer"><span class="av"><?php echo html_escape(strtoupper(substr(trim($af_officer), 0, 1))); ?></span><?php echo html_escape($af_officer); ?></div>
                                </div>
                                <div class="col-lg-4 col-md-6 form-group">
                                    <label><?php echo lang('ui_af_purpose'); ?>:</label>
                                    <div class="af-in"><?php echo html_escape($af->reason !== '' ? $af->reason : '-'); ?></div>
                                </div>
                            </div>
                            <button type="button" class="af-cal" data-toggle="modal" data-target="#afCalModal">
                                <span class="ic"><i class="fa fa-calendar"></i></span>
                                <span><b><?php echo lang('ui_af_cal_btn'); ?></b><small><?php echo lang('ui_af_cal_sub'); ?></small></span>
                                <span>&rsaquo;</span>
                            </button>
                        </div>
                        <div class="af-actions">
                            <?php if ($af_open): ?>
                            <button type="submit" class="btn btn-success"><?php echo lang('ui_af_approve'); ?></button>
                            <a href="<?php echo base_url("admin/reject_loan/{$af->loan_id}"); ?>" class="btn btn-danger"><?php echo lang('ui_af_reject'); ?></a>
                            <?php endif; ?>
                            <a href="<?php echo base_url("admin/loan_pending"); ?>" class="btn btn-secondary"><?php echo lang('ui_af_back'); ?></a>
                        </div>
            <?php echo form_close();  ?>
                    </div>
                </div>

<div class="modal fade" id="afCalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_af_cal_btn'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="af-sum">
                    <div><?php echo lang('ui_af_approved'); ?><b id="afSumAmount"></b></div>
                    <div><?php echo lang('ui_af_interest'); ?><b id="afSumInt"></b></div>
                    <div><?php echo lang('ui_af_total'); ?><b id="afSumTotal"></b></div>
                    <div><?php echo lang('ui_af_each'); ?><b id="afSumEach"></b></div>
                </div>
                <div class="af-hint" style="margin-bottom:10px;"><?php echo lang('ui_af_cal_note'); ?></div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>#</th><th><?php echo lang('ui_af_due_date'); ?></th><th style="text-align:right;"><?php echo lang('ui_af_due'); ?></th><th style="text-align:right;"><?php echo lang('ui_af_balance'); ?></th></tr></thead>
                        <tbody id="afCalRows"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Same formulas as Admin::disburse (SIMPLE / FLAT RATE / REDUCING), starting today.
(function () {
    var cfg = <?php echo json_encode(array('rate' => (string) $af->rate, 'pct' => (float) $af->interest_formular, 'step' => max(1, $af_step), 'count' => max(1, (int) $af->session))); ?>;
    var days = ['<?php echo implode("','", array_map('addslashes', array(lang('ui_af_sun'), lang('ui_af_mon'), lang('ui_af_tue'), lang('ui_af_wed'), lang('ui_af_thu'), lang('ui_af_fri'), lang('ui_af_sat')))); ?>'];
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function build() {
        var a = parseFloat(document.getElementById('afAmount').value) || 0;
        var total, each, interest, end = cfg.step * cfg.count;
        if (cfg.rate === 'FLAT RATE') {
            interest = cfg.pct / 100 * a * Math.floor(end / 30); total = a + interest; each = total / cfg.count;
        } else if (cfg.rate === 'REDUCING') {
            var now = new Date(), dim = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            var m = end / dim, r = cfg.pct / 1200;
            each = r > 0 ? r * a * Math.pow(1 + r, m) / (Math.pow(1 + r, m) - 1) : a / m;
            total = each * m; interest = total - a;
        } else {
            interest = cfg.pct / 100 * a; total = a + interest; each = total / cfg.count;
        }
        document.getElementById('afSumAmount').textContent = fmt(a);
        document.getElementById('afSumInt').textContent = fmt(interest);
        document.getElementById('afSumTotal').textContent = fmt(total);
        document.getElementById('afSumEach').textContent = fmt(each);
        var start = new Date(), html = '', bal = total, monthly = cfg.step >= 28 && cfg.step <= 31;
        for (var i = 1; i <= cfg.count; i++) {
            var d;
            if (monthly) {
                d = new Date(start.getFullYear(), start.getMonth() + i, 1);
                var last = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
                d.setDate(Math.min(start.getDate(), last));
            } else {
                d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i * cfg.step);
            }
            var due = i < cfg.count ? each : Math.max(0, total - each * (cfg.count - 1));
            bal = Math.max(0, bal - due);
            html += '<tr><td>' + i + '</td><td>' + days[d.getDay()] + ', ' + d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + '</td><td style="text-align:right;">' + fmt(due) + '</td><td style="text-align:right;">' + fmt(bal) + '</td></tr>';
        }
        document.getElementById('afCalRows').innerHTML = html;
    }
    document.addEventListener('DOMContentLoaded', function () { $('#afCalModal').appendTo('body').on('show.bs.modal', build); });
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