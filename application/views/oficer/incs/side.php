  <?php $empl_id = $this->session->userdata('empl_id');

  $empl_priv_data = $this->queries->get_empl_privillage($empl_id);
  // Zone managers, and officers whose System Access was set, get the menu of
  // their System Access instead of the old officer privileges.
  if ((function_exists('zone_is_manager_position') && zone_is_manager_position($this->session->userdata('position_id')))
      || (function_exists('admin_session_perms') && admin_session_perms() !== null)) {
      $zm_menu = array('customer' => array('customer'), 'loan' => array('loan'), 'teller' => array('teller', 'float', 'saving'),
          'income' => array('income'), 'expenses' => array('expenses'), 'report' => array('report'));
      $empl_priv_data = array();
      foreach ($zm_menu as $zm_key => $zm_privs) {
          if (!admin_actions($zm_key)) { continue; }
          foreach ($zm_privs as $zm_p) { $empl_priv_data[] = (object) array('privillage' => $zm_p); }
      }
  }
     // print_r($empl_priv_data);
     //       exit();
   ?>
  <div id="left-sidebar" class="sidebar">
        <div class="sidebar-scroll">
            <?php
            $ui_comp_id = $this->session->userdata('comp_id');
            $ui_comp = $this->db->select('comp_name, comp_logo')->get_where('tbl_company', ['comp_id' => $ui_comp_id])->row();
            $ui_blanch_id = $this->session->userdata('blanch_id');
            $ui_blanch = $ui_blanch_id ? $this->db->select('blanch_name')->get_where('tbl_blanch', ['blanch_id' => $ui_blanch_id])->row() : null;
            $ui_comp_name = $ui_comp ? $ui_comp->comp_name : (string) @$_SESSION['comp_name'];
            $ui_sub = $ui_blanch ? $ui_blanch->blanch_name : lang('ui_branch');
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
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#menu"><?php echo ui_icon('home'); ?> <?php echo $this->lang->line("menu_line_menu"); ?></a></li>

                 <?php foreach ($empl_priv_data as $empl_priv_datas): ?>
                    <?php if ($empl_priv_datas->privillage == 'report') {
                     ?>               
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#sub_menu"><?php echo ui_icon('bar-chart'); ?> <?php echo $this->lang->line("report_menu"); ?></a></li>
                <!-- <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Chat"><i class="icon-book-open"></i></a></li> -->
                  <?php }else{ ?>                
                <?php } ?>
                <?php endforeach; ?>
                                    
            </ul>
                
            <!-- Tab panes -->
            <div class="tab-content p-l-0 p-r-0">
                <div class="tab-pane active" id="menu">
                    <nav class="sidebar-nav">
                        <ul class="main-menu metismenu">
                            <li class="active"><a href="<?php echo base_url("oficer/index"); ?>"><i class="icon-home"></i><span><?php echo $this->lang->line("dashboard_menu"); ?></span></a></li>

                          

                             <!-- <li><a href="javascript:;"><i class="icon-users"></i><?php echo lang('ui_group'); ?></a></li> -->
                        <?php foreach ($empl_priv_data as $empl_priv_datas): ?>
                            <?php if ($empl_priv_datas->privillage == 'income') {
                             ?>
                            <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-wallet"></i><span><?php echo $this->lang->line("income_menu"); ?></span> </a>
                                <ul>
                                    
                                    <li><a href="<?php echo base_url("oficer/income_dashboard"); ?>"><?php echo $this->lang->line("income_non_menu"); ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/deducted_income"); ?>"><?php echo $this->lang->line("income_deducted_menu"); ?></a></li>
                                    <!-- <li><a href="javascript:;"><?php echo lang('ui_transfor_income_to_branch_account'); ?></a></li> -->
                                    <!-- <li><a href="javascript:;"><?php echo lang('ui_transfor_income_branch_to_company'); ?></a></li> -->
                                    <li><a href="<?php echo base_url("oficer/income_balance"); ?>"><?php echo $this->lang->line("total_income_menu"); ?></a></li>
                                </ul>
                            </li>

                        <?php }elseif ($empl_priv_datas->privillage == 'expenses') {
                         ?>

                 <li><a href="javascript:void(0);" class="has-arrow"><i class="icon-credit-card"></i><span><?php echo $this->lang->line("expenses_menu"); ?></span> </a>
                                <ul>
                                    <li><a href="<?php echo base_url("oficer/expnses_requisition_form"); ?>"><?php echo $this->lang->line("request_expenses_menu"); ?></a></li>
                                   <!--  <li><a href="<?php //echo base_url("admin/get_recomended_request"); ?>"><?php echo lang('ui_all_expenses_request'); ?></a></li> -->
                                </ul>
                            </li>

                     <?php }elseif ($empl_priv_datas->privillage == 'customer') {
                      ?>
               <li>
                                <a href="#Authentication" class="has-arrow"><i class="icon-user"></i><span><?php echo $this->lang->line("customer_menu"); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("oficer/customer"); ?>"><?php echo $this->lang->line("registercustomer_menu"); ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/all_customer"); ?>"><?php echo $this->lang->line("all_customer_menu"); ?></a></li>
                                </ul>
                            </li>

                      <?php }elseif ($empl_priv_datas->privillage == 'loan') {
                       ?>
                 <li>
                                <a href="#Widgets" class="has-arrow"><i class="icon-list"></i><span><?php echo $this->lang->line("loan"); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("oficer/loan_application"); ?>"><?php echo $this->lang->line("applyloan_menu") ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/loan_pending"); ?>"><?php echo $this->lang->line("loanRequest_menu") ?></a></li>
                                    
                                    <li><a href="<?php echo base_url("oficer/disburse_loan"); ?>"><?php echo $this->lang->line("loan_disburse_menu") ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/get_loan_withdrawal_data"); ?>"><?php echo $this->lang->line("loan_with_menu") ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/loan_rejected"); ?>"><?php echo $this->lang->line("loan_rejected_menu") ?></a></li>
                                    <!-- <li><a href="javascript:;"><?php echo lang('ui_individual_loan'); ?></a></li>
                                    <li><a href="javascript:;"><?php echo lang('ui_group_loan'); ?></a></li> -->
                                </ul>
                            </li>

                   <?php }elseif ($empl_priv_datas->privillage == 'teller') {
                   ?>

                <li><a href="<?php echo base_url("oficer/teller_dashboard"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("teller_dashboard_menu"); ?></a></li>

               <?php  }elseif ($empl_priv_datas->privillage == 'float') {
                ?>

                <li><a href="<?php echo base_url("oficer/float_transaction"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("froat_transaction_menu"); ?></a></li>

                <?php }elseif ($empl_priv_datas->privillage == 'saving') {
                 ?>

                 <li><a href="<?php echo base_url("oficer/saving_deposit"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("saving_menu"); ?></a></li>

                 <?php } ?>


                            <?php endforeach; ?>



                            

                           
                            
                            
                           
                            
                            
                            
                        </ul>
                    </nav>
                    <br><br><br><br>
                </div>

                <div class="tab-pane" id="sub_menu">
                    <nav class="sidebar-nav">
                        <ul class="main-menu metismenu">

                            <li>
                                <a href="#Widgets" class="has-arrow"><i class="icon-list"></i><span><?php echo lang('ui_payment_report'); ?></span></a>
                                <ul>
                                    <li><a href="<?php echo base_url("oficer/cash_transaction"); ?>"><?php echo lang('ui_general_transaction'); ?></a></li>
                                    <!-- <li><a href="</?php echo base_url("oficer/mobile_payment"); ?>"><?php echo lang('ui_mobile_payment'); ?></a></li> -->
                                    
                                    <li><a href="<?php echo base_url("oficer/penalt_today"); ?>"><?php echo lang('ui_penalt_payment'); ?></a></li>
                                    <li><a href="<?php echo base_url("oficer/transanction_oficer"); ?>"><?php echo lang('ui_teller_officer_payment'); ?></a></li>
  
                                   
                                </ul>
                            </li>
                        	<li><a href="<?php echo base_url("oficer/blanchwise_loan"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("branchwise_report_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/loan_pending_time"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("pending_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/loan_repayment"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("repayment_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/oustand_loan"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("outstand_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/loan_collection"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("collection_menu"); ?></a></li>
                        	<!-- <li><a href="javascript:;"><i class="icon-list"></i><?php echo lang('ui_customer_loan_report'); ?></a></li> -->
                        	<li><a href="<?php echo base_url("oficer/customer_account_statement"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("customer_statement_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/get_today_receivable"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("receivable_menu"); ?></a></li>
                        	<li><a href="<?php echo base_url("oficer/today_received"); ?>"><i class="icon-list"></i><?php echo $this->lang->line("received_menu"); ?></a></li>
                        	<!-- <li><a href="javascript:;"><i class="icon-list"></i><?php echo lang('ui_teller_officer_transaction'); ?></a></li> -->
                        	<!-- <li><a href="javascript:;"><i class="icon-list"></i><?php echo lang('ui_branch_officer_transaction'); ?></a></li> -->
                        	<li><a href="<?php echo base_url("oficer/daily_report"); ?>"><i class="icon-list"></i> <?php echo $this->lang->line("Daily_report_menu") ?></a></li>
                           <!--  <li>
                                <a href="#uiElements" class="has-arrow"><i class="icon-wallet"></i> <span><?php echo lang('ui_accounting_report'); ?></span></a>
                                <ul>
                                    <li><a href="javascript:;"><?php echo lang('ui_profit_loss'); ?></a></li>
                                    <li><a href="ui-tabs.html"><?php echo lang('ui_cash_flow'); ?></a></li>
                                    <li><a href="ui-buttons.html"><?php echo lang('ui_saving_deposit'); ?></a></li>
                                </ul>
                            </li> -->
                            <!-- <li><a href="javascript:;"><i class="icon-wallet"></i><?php echo lang('ui_cashbook'); ?></a></li> -->                            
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
// Zone managers with limited System Access: hide what they may not use. The
// server refuses those pages anyway (Oficer::__construct); this tidies the screen.
if (function_exists('admin_session_perms') && admin_session_perms() !== null):
    $side_get = array(); $side_post = array();
    $side_own = admin_can('customer', 'add') ? array('customer_details', 'customer_profile', 'update_customerid', 'customer_extra', 'save_customer_extra', 'save_customer_photo') : array();
    foreach (get_class_methods('Oficer') as $side_method) {
        if ($side_method[0] === '_') { continue; }
        $lm = strtolower($side_method);
        if (in_array($lm, $side_own, true)) { continue; }
        if (!oficer_can_method($side_method, 'get')) { $side_get[] = $lm; }
        if (!oficer_can_method($side_method, 'post')) { $side_post[] = $lm; }
    }
    $side_cur = get_instance()->router->fetch_method();
    $side_view_only = admin_actions(oficer_perm_for_method($side_cur)) === array('view');
?>
<script>
(function () {
  var denyGet = <?php echo json_encode(array_values($side_get)); ?>;
  var denyPost = <?php echo json_encode(array_values(array_diff($side_post, $side_get))); ?>.concat(denyGet);
  var viewOnly = <?php echo $side_view_only ? 'true' : 'false'; ?>;
  var viewMsg = <?php echo json_encode(lang('ui_perm_view_banner')); ?>;
  function target(url) { var m = (url || '').match(/oficer\/([A-Za-z_0-9]+)/); return m ? m[1].toLowerCase() : null; }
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
    document.querySelectorAll('form').forEach(function (f) {
      var t = target(f.getAttribute('action')); if (!t || denyPost.indexOf(t) === -1) return;
      f.querySelectorAll('button[type=submit], input[type=submit], button:not([type])').forEach(function (b) { b.style.display = 'none'; });
      f.querySelectorAll('input:not([type=hidden]), select, textarea').forEach(function (i) { i.disabled = true; });
    });
    if (viewOnly) {
      var main = document.querySelector('#main-content .container-fluid') || document.getElementById('main-content');
      if (main && !document.getElementById('viewOnlyNote')) {
        var d = document.createElement('div'); d.id = 'viewOnlyNote'; d.className = 'alert alert-warning';
        d.style.marginTop = '16px'; d.textContent = viewMsg; main.insertBefore(d, main.firstChild);
      }
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
</script>
<?php endif; ?>
