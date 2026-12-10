<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php $comp_id = $this->session->userdata('comp_id'); ?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">

                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><a href="javascript:void(0);" class="btn btn-xs btn-link btn-toggle-fullwidth"><i class="fa fa-arrow-left"></i></a><?php echo @$_SESSION['comp_name']; ?></h2>

                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>                            
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("dashboard_menu"); ?></li>  

                        </ul>
                    </div>

                    <div class="col-lg-6 col-md-4 col-sm-12 text-right">
                        <?php foreach ($account_capital as $account_capitals): ?>
                        <div class="bh_chart hidden-xs">
                            <div class="float-left m-r-15">
                                <small><?php echo $account_capitals->account_name; ?></small>
                                <h6 class="mb-0 mt-1"><i class="icon-wallet"></i><?php echo number_format($account_capitals->comp_balance); ?></h6>
                            </div>
                            
                        </div>
                       <?php endforeach; ?>
                       
                    </div>
                </div>
            </div>
           <?php if ($das = $this->session->flashdata('massage')): ?> 
                    <div class="row"> 
                        <div class="col-md-12"> 
                                <div class="alert alert-dismisible alert-success"> <a href="" class="close">&times;</a> <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>
           <?php if ($das_err = $this->session->flashdata('error')): ?>
                    <div class="row"><div class="col-md-12"><div class="alert alert-danger"><?php echo html_escape($das_err); ?></div></div></div>
           <?php endif; ?>
            <div class="row clearfix">
                <?php 
          $blanchs = $this->queries->get_blanch($comp_id);
                 ?>
                
                <div class="col-12">
                    <style>
                        .dash-branch { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; }
                        .dash-branch label { margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--muted, #64748b); }
                        .dash-branch select { max-width: 320px; border-radius: 10px; }
                    </style>
                    <div class="dash-branch">
                        <label for="dashBranch"><?php echo lang('ui_dash_branch'); ?></label>
                        <select id="dashBranch" class="form-control" onchange="if (this.value) { location.href = this.value; }">
                            <option value=""><?php echo lang('ui_dash_all_branches'); ?></option>
                            <?php foreach ($blanch as $blanchs): ?>
                            <option value="<?php echo base_url('admin/view_blanchPanel/' . (int) $blanchs->blanch_id); ?>"><?php echo html_escape($blanchs->blanch_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                        <div class="row clearfix">
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('admin/today_recevable_loan'); ?>" title="Wateja wanaotakiwa kulipa leo kwa mujibu wa kalenda ya mikopo yao">
                        <div class="body">
                            <div class="icon tone-cyan"><?php echo ui_icon('calendar-check'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_expected'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format($today_expected->amount) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_due_today'), number_format($today_expected->customers)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-purple">
                    <a href="<?php echo base_url('admin/upcoming_deadlines'); ?>" title="Wateja ambao mikopo yao inaisha ndani ya siku 7">
                        <div class="body">
                            <div class="icon tone-purple"><?php echo ui_icon('alarm-clock'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_deadlines'); ?></strong></div>
                                <h5 class="number"><?= number_format($upcoming_summary->customers) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                <div class="sub"><?php echo lang('ui_sub_ending_7'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-indigo">
                    <a href="<?php echo base_url('admin/finished_not_borrowed'); ?>" title="Wateja waliomaliza mikopo ndani ya wiki 2 lakini hawajapewa mkopo mwingine">
                        <div class="body">
                            <div class="icon tone-indigo"><?php echo ui_icon('refresh'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_finished'); ?></strong></div>
                                <h5 class="number"><?= number_format($finished_not_borrowed) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                <div class="sub"><?php echo lang('ui_sub_last_2_weeks'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12">
                    <div class="card top_counter currency_state grad-blue">
                    <a href="<?php echo base_url('admin/customers_with_balance'); ?>" title="Wateja waliolipa zaidi ya marejesho yanayotakiwa mpaka leo">
                        <div class="body">
                            <div class="icon tone-blue"><?php echo ui_icon('wallet'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_balance'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format($paid_ahead->amount) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_paid_ahead'), number_format($paid_ahead->customers)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-amber">
                    <a href="<?php echo base_url('admin/loan_pending'); ?>" title="Maombi ya mikopo yanayosubiri kupitishwa">
                        <div class="body">
                            <div class="icon tone-amber"><?php echo ui_icon('file-text'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_requests'); ?></strong></div>
                                <h5 class="number"><?= number_format($loan_requests->loans) ?> <small class="cur"><?php echo lang('ui_unit_requests'); ?></small></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_requested'), number_format($loan_requests->amount)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-green">
                    <a href="<?php echo base_url('admin/get_loan_aproved'); ?>" title="Mikopo iliyopitishwa inayosubiri kutolewa">
                        <div class="body">
                            <div class="icon tone-green"><?php echo ui_icon('check-circle'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_approved'); ?></strong></div>
                                <h5 class="number"><?= number_format($approved_loans->loans) ?> <small class="cur"><?php echo lang('ui_unit_loans'); ?></small></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_to_disburse'), number_format($approved_loans->amount)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-red">
                    <a href="<?php echo base_url('admin/penalt_payments'); ?>" title="Penalt zilizolipwa leo">
                        <div class="body">
                            <div class="icon tone-red"><?php echo ui_icon('alert-triangle'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_penalty'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format($penalty_today->amount) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_customers_paid'), number_format($penalty_today->customers)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
               
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter currency_state grad-orange">
                    <a href="<?php echo base_url('admin/missed_yesterday'); ?>" title="Wateja waliotakiwa kulipa jana lakini hawakulipa">
                        <div class="body">
                            <div class="icon tone-orange"><?php echo ui_icon('calendar-x'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_card_missed'); ?></strong></div>
                                <h5 class="number"><?= number_format($missed_yesterday->customers) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_unpaid'), number_format($missed_yesterday->amount)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>

            </div>



            <div class="row clearfix">
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('admin/today_receved_loan'); ?>">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('wallet'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_today_payment'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format((float) $today_deposit) ?></h5>
                                <div class="sub"><?php echo lang('ui_sub_today_received'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('admin/daily_report'); ?>">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('banknote'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_principal_paid_today'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format((float) $today_principal) ?></h5>
                                <div class="sub"><?php echo lang('ui_sub_daily_report'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('admin/daily_report'); ?>">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('trending-up'); ?></div>
                            <div class="content">
                                <div class="text"><strong><?php echo lang('ui_interest_paid_today'); ?></strong></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format((float) $today_interest) ?></h5>
                                <div class="sub"><?php echo lang('ui_sub_daily_report'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
            </div>
                </div>

                                <?php 
             $all_customer = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id'");
             $all_male = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id' AND gender = 'male'");
             $all_female = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id' AND gender = 'female'");
             $employee = $this->db->query("SELECT * FROM tbl_employee WHERE comp_id = '$comp_id'");
             $new_customer = $this->queries->get_today_registered_customers_count($comp_id);
             ?>
            </div>


            <?php 
             $all_customer = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id'");
             $all_male = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id' AND gender = 'male'");
             $all_female = $this->db->query("SELECT * FROM tbl_customer WHERE comp_id = '$comp_id' AND gender = 'female'");
             $employee = $this->db->query("SELECT * FROM tbl_employee WHERE comp_id = '$comp_id'");
             ?>
            </div>


            <div class="row clearfix">
                 <div class="col-md-3 col-12">
                   <div class="card">
                        <div class="header">
                            <h2><?php echo lang('ui_clients_and_employees'); ?></h2>
                        </div>
                        <div class="body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td class="c">Total Clients</td>
                                        <td class="align-right"><span class="badge badge-success"><?php echo $all_customer->num_rows(); ?></span></td>
                                    </tr>

                                    <tr>
                                        <td class="c">Male</td>
                                        <td class="align-right"><span class="badge badge-info"><?php echo $all_male->num_rows(); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c">Female</td>
                                        <td class="align-right"><span class="badge badge-danger"><?php echo $all_female->num_rows(); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c">Staff</td>
                                        <td class="align-right"><span class="badge badge-default"><?php echo $employee->num_rows(); ?></span></td>
                                    </tr>                              
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
        <?php 
        $deposit_daily = $this->queries->fetch_today_deposit_daily_comp($comp_id);
        $depist_weekly = $this->queries->fetch_today_deposit_weekly_comp($comp_id);
        $deposit_monthly = $this->queries->fetch_today_deposit_monthly_comp($comp_id);
        $all_deposit = $this->queries->fetch_today_deposit_comp($comp_id);
        //print_r($all_deposit);
         ?>

                    <div class="col-md-3 col-12">
                   <div class="card">
                        <div class="header">
                            <h2><?php echo lang('ui_payments_for_today'); ?></h2>
                        </div>
                        <div class="body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td class="c">Daily loans</td>
                                        <td class="align-right"><span class="badge badge-warning"><?php echo number_format($deposit_daily->total_deposit); ?></span></td>
                                    </tr>

                                    <tr>
                                        <td class="c">Weekly loans</td>
                                        <td class="align-right"><span class="badge badge-info"><?php echo number_format($depist_weekly->total_deposit_weekly + $depist_weekly->total_double_wekly); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c">Monthly Loans</td>
                                        <td class="align-right"><span class="badge badge-secondary"><?php echo number_format($deposit_monthly->total_deposit_monthly + $deposit_monthly->total_double_month); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c"><b><?php echo lang('ui_total'); ?></b></td>
                                        <td class="align-right"><b><span class="badge badge-success"><?php echo number_format($all_deposit->total_deposit_all + $all_deposit->total_double_all); ?></span></b></td>
                                    </tr>                              
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>

                    <?php 
                 $loan_with_day = $this->queries->get_today_withdrawal_daily_comp($comp_id);
                 $loan_with_weekly = $this->queries->get_today_withdrawal_weekly_comp($comp_id);
                 $loan_with_monthy = $this->queries->get_today_withdrawal_monthly_comp($comp_id);
                 $ll_loanwith = $this->queries->get_today_withdrawal_all_comp($comp_id);
                 //print_r($ll_loanwith);
                     ?>

                     <div class="col-md-3 col-12">
                   <div class="card">
                        <div class="header">
                            <h2><?php echo lang('ui_loans_disbursed_today'); ?></h2>
                        </div>
                        <div class="body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td class="c">Daily Loans</td>
                                        <td class="align-right"><span class="badge badge-warning"><?php echo number_format($loan_with_day->total_loanWith_day); ?></span></td>
                                    </tr>

                                    <tr>
                                        <td class="c">Weekly Loans</td>
                                        <td class="align-right"><span class="badge badge-info"><?php echo number_format($loan_with_weekly->total_loanWith_weekly); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c">Monthly Loans</td>
                                        <td class="align-right"><span class="badge badge-secondary"><?php echo number_format($loan_with_monthy->total_loanWith_monthly); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c"><b><?php echo lang('ui_total'); ?></b></td>
                                        <td class="align-right"><b><span class="badge badge-success"><?php echo number_format($ll_loanwith->total_loanWith_all); ?></span></b></td>
                                    </tr>                              
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>

             <?php 
             $deducted_balance = $this->queries->get_today_deducted_income_dahboard_comp($comp_id);
             $non_balance = $this->queries->get_today_nonDeducted_receive_comp($comp_id);
             $expenses = $this->queries->get_today_expenses_blanch_data_comp($comp_id);
             // print_r($expenses);
             //         exit();
              ?>
                     <div class="col-md-3 col-12">
                   <div class="card">
                        <div class="header">
                            <h2><?php echo lang('ui_fees_expenses'); ?></h2>
                        </div>
                        <div class="body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td class="c">FEES</td>
                                        <td class="align-right"><span class="badge badge-warning"><?php echo number_format($deducted_balance->total_deducted); ?></span></td>
                                    </tr>

                                    <tr>
                                <td class="c"><a href="<?php echo base_url("admin/income_brachwise"); ?>" style="color: inherit; text-decoration: none;"><?php echo lang('ui_penalties'); ?></a></td>
                                <td class="align-right">
                                    <span class="badge badge-info">
                                        <?php echo number_format($non_balance->total_non); ?>
                                    </span>
                                </td>
                            </tr>

                                    <tr>
                                        <td class="c"><b><?php echo lang('ui_total'); ?></b></td>
                                        <td class="align-right"><span class="badge badge-success"><?php echo number_format($deducted_balance->total_deducted + $non_balance->total_non); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="c">Expenditures</td>
                                        <td class="align-right"><b><span class="badge badge-danger"><?php echo number_format($expenses->total_expenses); ?></span></b></td>
                                    </tr>                              
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
             
             
            </div>


          

            <div class="row clearfix w_social3">
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/customer"); ?>"><div class="card facebook-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/user.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color: black;"><?php echo lang('ui_customer'); ?> </div>
                            <!-- <div class="number">123</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/loan_application"); ?>"><div class="card instagram-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/request.jpg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_loan_aplication'); ?></div>
                            <!-- <div class="number">231</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/teller_dashboard") ?>"><div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/deposit.jpg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text"style="color:black;"><?php echo lang('ui_deposit'); ?></div>
                            <!-- <div class="number">31</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/teller_dashboard") ?>"><div class="card google-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/withdrawal.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_withdrawal'); ?></div>
                            <!-- <div class="number">254</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/daily_report"); ?>"><div class="card linkedin-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/daily.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black"><?php echo lang('ui_daily_report'); ?></div>
                            <!-- <div class="number">2510</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/expnses_requisition_form"); ?>"><div class="card behance-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/expenses.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black"><?php echo lang('ui_expenses'); ?></div>
                            <!-- <div class="number">121</div> -->
                        </div>
                    </div></a>
                </div>
            </div>

                
            <div class="row clearfix w_social3">
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/cash_transaction"); ?>">
                        <div class="card facebook-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/transaction.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_cash_transaction'); ?></div>
                            <!-- <div class="number">123</div> -->
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/loan_pending_time"); ?>"><div class="card instagram-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/default.jpeg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_loan_pending'); ?></div>
                            <!-- <div class="number">231</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/today_recevable_loan"); ?>">
                        <div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/receivable.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_receivable'); ?></div>
                            <!-- <div class="number">31</div> -->
                        </div>
                    </div></a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/today_receved_loan"); ?>">
                        <div class="card google-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/received.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_received'); ?> &nbsp;&nbsp;&nbsp;</div>
                            <!-- <div class="number" style="color:green;">1,000,000,000</div> -->
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/loan_withdrawal"); ?>">
                        <div class="card linkedin-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/withdrawal.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_loan_withdrawal'); ?></div>
                            <!-- <div class="number">2510</div> -->
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/Default_loan"); ?>">
                        <div class="card behance-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/default.jpeg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_default_loan'); ?></div>
                            <!-- <div class="number">121</div> -->
                        </div>
                    </div>
                    </a>
                </div>
            </div>

            <div class="row clearfix w_social3">
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/loan_pending"); ?>">
                        <div class="card facebook-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/aplication.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_loan_requested'); ?></div>
                            <div class="number"><span style="background:#e74c3c;color:#fff;border-radius:50%;display:inline-block;min-width:28px;height:28px;line-height:28px;text-align:center;font-size:13px;font-weight:bold;padding:0 6px;"><?= $total_loan_requested ?></span></div>
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/disburse_loan"); ?>">
                        <div class="card instagram-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/aproveds.jpg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black"><?php echo lang('ui_loan_aproved'); ?></div>
                            <!-- <div class="number">231</div> -->
                        </div>
                    </div>
                </a>
                </div>
               
               

                <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/transfar_amount"); ?>"><div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/stoo.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black"><?php echo lang('ui_float'); ?></div>
                            <!-- <div class="number">1</div> -->
                        </div>
                    </div></a>
                </div>

                  <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/income_dashboard"); ?>">
                        <div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/income.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_income'); ?></div>
                            <!-- <div class="number">31</div> -->
                        </div>
                    </div>
                    </a>
                </div>
                

                 <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/all_loan_lejected"); ?>">
                        <div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/rejected.jpg" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_rejected_loan'); ?></div>
                            <!-- <div class="number">31</div> -->
                        </div>
                    </div>
                    </a>
                </div>
                 <div class="col-lg-2 col-md-4 col-6">
                    <a href="<?php echo base_url("admin/saving_deposit"); ?>">
                        <div class="card twitter-widget">
                        <div class="icon"><img src="<?php echo base_url() ?>assets/img/saving.png" style="width: 44px; height: 44px;"></div>
                        <div class="content">
                            <div class="text" style="color:black;"><?php echo lang('ui_saving_dposit'); ?></div>
                            <!-- <div class="number">31</div> -->
                        </div>
                    </div>
                    </a>
                </div>

        </div>
    </div>
    
</div>



            
                
                
                
                
                
                


             
                
              
               
               


<?php include('incs/footer.php'); ?>