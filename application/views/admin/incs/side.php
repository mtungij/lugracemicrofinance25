  <div id="left-sidebar" class="sidebar">
        <div class="sidebar-scroll">
            <?php
            $ui_comp_id = $this->session->userdata('comp_id');
            $ui_comp = $this->db->select('comp_name, comp_logo')->get_where('tbl_company', ['comp_id' => $ui_comp_id])->row();
            $ui_blanch_id = null; // admin: company-wide, not a branch
            $ui_blanch = $ui_blanch_id ? $this->db->select('blanch_name')->get_where('tbl_blanch', ['blanch_id' => $ui_blanch_id])->row() : null;
            $ui_comp_name = $ui_comp ? $ui_comp->comp_name : (string) @$_SESSION['comp_name'];
            $ui_sub = $ui_blanch ? $ui_blanch->blanch_name : lang('ui_admin_panel');
            ?>
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <?php if ($ui_comp && $ui_comp->comp_logo && is_file(FCPATH . 'assets/img/' . $ui_comp->comp_logo)): ?>
                        <img src="<?php echo base_url('assets/img/' . $ui_comp->comp_logo); ?>" alt="">
                    <?php else: ?>
                        <?php echo ui_icon('users'); ?>
                    <?php endif; ?>
                </div>
                <div class="brand-text">
                    <div class="brand-name" title="<?php echo htmlspecialchars($ui_comp_name); ?>"><?php echo htmlspecialchars($ui_comp_name); ?></div>
                    <div class="brand-sub"><?php echo ui_icon('building'); ?> <?php echo htmlspecialchars($ui_sub); ?></div>
                </div>
            </div>
            <!-- Nav tabs -->
            <ul class="nav nav-tabs">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#menu"><?php echo ui_icon('home'); ?> <?php echo lang('menu_line_menu'); ?></a></li>                
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#sub_menu"><?php echo ui_icon('bar-chart'); ?> <?php echo lang('report_menu'); ?></a></li>
                <!-- <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Chat"><i class="icon-book-open"></i></a></li> -->                
            </ul>
                
            <!-- Tab panes -->
            <div class="tab-content p-l-0 p-r-0">
                <div class="tab-pane active" id="menu">
                    <nav class="sidebar-nav">
                        <ul class="main-menu metismenu">
                        <li class="active"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i><span><?php echo lang('dashboard_menu'); ?></span></a></li>
                        <li><a href="<?php echo base_url("admin/notifications"); ?>"><i class="icon-bell"></i><span><?php echo lang('ui_nt_menu'); ?></span></a></li>

<li><a href="javascript:void(0);" class="has-arrow"><i class="icon-settings"></i><span><?php echo lang('ui_setup'); ?></span> </a>
      <ul>
          <li><a href="<?php echo base_url("admin/loan_category"); ?>"><?php echo lang('ui_loan_category'); ?></a></li>
          <li><a href="<?php echo base_url("admin/loan_fee") ?>"><?php echo lang('ui_loan_fee'); ?></a></li>
          <li><a href="<?php echo base_url("admin/penart_setting"); ?>"><?php echo lang('ui_penart_setting'); ?></a></li>
          <li><a href="<?php echo base_url("admin/formular_setting"); ?>"><?php echo lang('ui_interest_formular_setting'); ?></a></li>
          <li><a href="<?php echo base_url("admin/transaction_account"); ?>"><?php echo lang('ui_transaction_accounts'); ?></a></li>
      </ul>
  </li>

  <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-wallet"></i><span><?php echo lang('ui_capital'); ?></span> </a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/shareHolder"); ?>"><?php echo lang('ui_share_holders'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/capital"); ?>"><?php echo lang('ui_add_capitals'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/transfar_amount"); ?>"><?php echo lang('ui_float'); ?></a></li>
                                    <li><a href="javascript:;">Float From Blanch Account to Company Account </a></li>
                                </ul>
                            </li>
                             <li><a href="<?php echo base_url("admin/blanch"); ?>"><i class="icon-size-actual"></i><?php echo lang('ui_register_branch'); ?></a></li>
                             <!-- <li><a href="javascript:;"><i class="icon-users"></i><?php echo lang('ui_group'); ?></a></li> -->
                             <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-wallet"></i><span><?php echo lang('ui_income'); ?></span> </a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/income_detail"); ?>"><?php echo lang('ui_register_income'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/income_dashboard"); ?>"><?php echo lang('ui_fain'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/deducted_income"); ?>"><?php echo lang('ui_fomu'); ?></a></li>
                                    <!-- <li><a href="javascript:;"><?php echo lang('ui_transfor_income_branch_to_branch'); ?></a></li>
                                    <li><a href="javascript:;"><?php echo lang('ui_transfor_income_branch_to_company'); ?></a></li> -->
                                    <li><a href="<?php echo base_url("admin/income_balance"); ?>"><?php echo lang('ui_income_balance'); ?></a></li>
                                </ul>
                            </li>
                            <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-credit-card"></i><span><?php echo lang('ui_expenses'); ?></span> </a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/expenses"); ?>"><?php echo lang('ui_register_expenses'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/expnses_requisition_form"); ?>"><?php echo lang('ui_request_expenses'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/get_recomended_request"); ?>"><?php echo lang('ui_all_expenses_request'); ?></a></li>
                                </ul>
                            </li>

                            <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-layers"></i><span><?php echo lang('ui_employee'); ?></span> </a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/employee"); ?>"><?php echo lang('ui_register_employee'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/all_employee"); ?>"><?php echo lang('ui_all_employee'); ?></a></li>
                                  <!--   <li><a href="javascript:void(0);"><?php echo lang('ui_all_branchs_employee'); ?></a></li>
                                    <li><a href="javascript:void(0);"><?php echo lang('ui_employee_leave'); ?></a></li>
                                    <li><a href="javascript:void(0);"><?php echo lang('ui_sallary_sheet'); ?></a></li>
                                    <li><a href="javascript:void(0);"><?php echo lang('ui_employee_allowance'); ?></a></li>
                                    <li><a href="javascript:void(0);"><?php echo lang('ui_employee_deduction'); ?></a></li> -->
                                </ul>
                            </li>
                            
                            <li>
                                <a href="#Authentication" class="has-arrow"><i class="icon-user"></i><span><?php echo lang('ui_customer'); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/customer"); ?>"><?php echo lang('ui_register_customer'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/all_customer"); ?>"><?php echo lang('ui_all_customer'); ?></a></li>
                                    
                                </ul>
                            </li>
                            <li>
                                <a href="#Widgets" class="has-arrow"><i class="icon-list"></i><span><?php echo lang('ui_loan'); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/loan_application"); ?>"><?php echo lang('ui_loan_application'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/loan_pending"); ?>"><?php echo lang('ui_loan_pending_approve'); ?></a></li>
                                    
                                    <li><a href="<?php echo base_url("admin/disburse_loan"); ?>"><?php echo lang('ui_loan_disbursed'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/loan_withdrawal"); ?>"><?php echo lang('ui_loan_withdrawal'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/all_loan_lejected"); ?>"><?php echo lang('ui_loan_rejected'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/penalty_leave"); ?>"><?php echo lang('ui_pl_menu'); ?><?php $pl_pending = !$this->db->table_exists("tbl_penalty_leave") ? 0 : (int) $this->db->where('comp_id', $this->session->userdata('comp_id'))->where('status', 'pending')->count_all_results('tbl_penalty_leave'); if ($pl_pending): ?> <span class="badge badge-warning"><?php echo $pl_pending; ?></span><?php endif; ?></a></li>
                                    <!-- <li><a href="javascript:;"><?php echo lang('ui_individual_loan'); ?></a></li>
                                    <li><a href="javascript:;"><?php echo lang('ui_group_loan'); ?></a></li> -->
                                </ul>
                            </li>
                            <li><a href="<?php echo base_url("admin/teller_dashboard"); ?>"><i class="icon-list"></i><?php echo lang('ui_teller_dashboard'); ?></a></li>

                            <li>
                                <a href="#Authentication" class="has-arrow"><i class="icon-docs"></i><span><?php echo lang('ui_activity_log'); ?></span></a>
                                <ul>
                               
                                    <li><a href="<?php echo base_url("admin/deleted_customers"); ?>"><?php echo lang('ui_deleted_customer'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/deleted_loans"); ?>"><?php echo lang('ui_deleted_loans'); ?></a></li>
                                </ul>
                            </li>

                            <li>
                            <a href="#Pages" class="has-arrow"><i class="icon-docs"></i><span><?php echo lang('ui_commnication'); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/reminder_sms"); ?>"><?php echo lang('ui_via_sms'); ?></a> </li>
                                   
                                </ul>
                            </li>

                        </ul>
                    </nav>
                    <br><br><br><br>
                </div>

                <div class="tab-pane" id="sub_menu">
                    <nav class="sidebar-nav">
                        <ul class="main-menu metismenu">
                        	

                            <li>
                                <a href="#uiElements" class="has-arrow"><i class="icon-wallet"></i> <span><?php echo lang('ui_transaction_report'); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/cash_transaction") ?>"><?php echo lang('ui_general_transactions'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/penalt_payments") ?>"><?php echo lang('ui_penalt_payments'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/backdated") ?>"><?php echo lang('ui_backdated_payments'); ?></a></li>
                                    <!-- <li><a href="</?php echo base_url("admin/interest_payments") ?>"><?php echo lang('ui_principal_interest_collection'); ?></a></li> -->
                                    <li><a href="<?php echo base_url("admin/teller_transaction") ?>"><?php echo lang('ui_teller_officer_cash_transaction'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/branch_trans") ?>"><?php echo lang('ui_branchwise_transactions'); ?></a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="#uiElements" class="has-arrow"><i class="icon-wallet"></i> <span><?php echo lang('ui_monthly_report'); ?> </span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("admin/monthly_withdrawal") ?>"><?php echo lang('ui_branchwise_withdrawal'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/monthly_income") ?>"><?php echo lang('ui_monthly_penalt'); ?></a></li>
                                    <li><a href="<?php echo base_url("admin/mikopo_chefuchefu") ?>"><?php echo lang('ui_bad_debts'); ?></a></li>
                                </ul>
                            </li>
                        


                            <li><a href="<?php echo base_url("admin/blanchiwise_report"); ?>"><i class="icon-list"></i><?php echo lang('ui_branch_wise_report'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/loan_pending_time"); ?>"><i class="icon-list"></i><?php echo lang('ui_loan_pending'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/repaymant_data"); ?>"><i class="icon-list"></i><?php echo lang('ui_loan_repayment'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/Default_loan"); ?>"><i class="icon-list"></i><?php echo lang('ui_default_loan'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/loan_collection"); ?>"><i class="icon-list"></i><?php echo lang('ui_loan_collection'); ?></a></li>
                        	<!-- <li><a href="javascript:;"><i class="icon-list"></i><?php echo lang('ui_customer_loan_report'); ?></a></li> -->
                        	<li><a href="<?php echo base_url("admin/customer_account_statement"); ?>"><i class="icon-list"></i><?php echo lang('ui_customer_account'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/today_recevable_loan"); ?>"><i class="icon-list"></i><?php echo lang('ui_today_receivable'); ?></a></li>
                        	<li><a href="<?php echo base_url("admin/today_receved_loan"); ?>"><i class="icon-list"></i><?php echo lang('ui_today_received'); ?></a></li>
                        	

                            <li><a href="<?php echo base_url("admin/daily_report"); ?>"><i class="icon-wallet"></i><?php echo lang('ui_daily_report'); ?></a></li>  
                          
                        
                        </ul>
                    </nav>
                    <br><br><br>
                </div>
               
                <div class="tab-pane p-l-15 p-r-15" id="setting">
                    <h6>Choose Skin</h6>
                    <ul class="choose-skin list-unstyled">
                        <li data-theme="purple">
                            <div class="purple"></div>
                            <span>Purple</span>
                        </li>                   
                        <li data-theme="blue">
                            <div class="blue"></div>
                            <span>Blue</span>
                        </li>
                        <li data-theme="cyan" class="active">
                            <div class="cyan"></div>
                            <span>Cyan</span>
                        </li>
                        <li data-theme="green">
                            <div class="green"></div>
                            <span>Green</span>
                        </li>
                        <li data-theme="orange">
                            <div class="orange"></div>
                            <span>Orange</span>
                        </li>
                        <li data-theme="blush">
                            <div class="blush"></div>
                            <span>Blush</span>
                        </li>
                    </ul>

               
                </div>             
            </div>          
        </div>
    </div>














<?php
// Limited admin employees: hide what they may not use. The server refuses
// those pages anyway (Admin::__construct); this only tidies the screen.
if (function_exists('admin_session_perms') && admin_session_perms() !== null):
    $side_get = array(); $side_post = array();
    foreach (get_class_methods('Admin') as $side_method) {
        if ($side_method[0] === '_') { continue; }
        $lm = strtolower($side_method);
        // Customer pages an "add only" user opens for the customers they registered: the server checks the id.
        if (admin_can('customer', 'add') && in_array($lm, array('customer_details', 'customer_profile', 'update_customerid'), true)) { continue; }
        if (!admin_can_method($side_method, 'get')) { $side_get[] = $lm; }
        if (!admin_can_method($side_method, 'post')) { $side_post[] = $lm; }
    }
    $side_cur = get_instance()->router->fetch_method();
    $side_view_only = admin_actions(admin_perm_for_method($side_cur)) === array('view');
?>
<script>
(function () {
  var denyGet = <?php echo json_encode(array_values($side_get)); ?>;
  var denyPost = <?php echo json_encode(array_values(array_diff($side_post, $side_get))); ?>.concat(denyGet);
  var viewOnly = <?php echo $side_view_only ? 'true' : 'false'; ?>;
  var viewMsg = <?php echo json_encode(lang('ui_perm_view_banner')); ?>;
  function target(url) { var m = (url || '').match(/admin\/([A-Za-z_0-9]+)/); return m ? m[1].toLowerCase() : null; }
  function run() {
    var side = document.getElementById('left-sidebar');
    document.querySelectorAll('a[href]').forEach(function (a) {
      var t = target(a.getAttribute('href')); if (!t || denyGet.indexOf(t) === -1) return;
      if (side && side.contains(a)) { var li = a.closest('li'); (li || a).remove(); } else { a.style.display = 'none'; }
    });
    if (side) {
      for (var pass = 0; pass < 3; pass++) {
        side.querySelectorAll('li').forEach(function (li) {
          var sub = li.querySelector('ul');
          if (sub && !sub.querySelector('a[href]:not([href="#"]):not([href^="javascript"])')) li.remove();
        });
      }
    }
    var locked = 0;
    document.querySelectorAll('form').forEach(function (f) {
      var t = target(f.getAttribute('action')); if (!t || denyPost.indexOf(t) === -1) return;
      f.querySelectorAll('button[type=submit], input[type=submit], button:not([type])').forEach(function (b) { b.style.display = 'none'; });
      f.querySelectorAll('input:not([type=hidden]), select, textarea').forEach(function (i) { i.disabled = true; });
      locked++;
    });
    if (viewOnly) {
      var main = document.querySelector('#main-content .container-fluid') || document.getElementById('main-content');
      if (main && !document.getElementById('viewOnlyNote')) {
        var d = document.createElement('div'); d.id = 'viewOnlyNote'; d.className = 'alert alert-warning';
        d.style.marginTop = '16px'; d.textContent = viewMsg; main.insertBefore(d, main.firstChild);
      }
    }
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', run); } else { run(); }
})();
</script>
<?php endif; ?>
