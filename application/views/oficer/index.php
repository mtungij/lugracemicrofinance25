<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

<div id="main-content">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row">

                <div class="col-lg-6 col-md-8 col-sm-12">
                    <h7><a href="javascript:void(0);" class="btn btn-xs btn-link btn-toggle-fullwidth"><i
                                class="fa fa-arrow-left"></i></a><?php echo $manager_data->comp_name; ?> -
                        <?php echo $manager_data->blanch_name; ?> </h7>

                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url("oficer/index"); ?>"><i
                                    class="icon-home"></i></a></li>
                        <li class="breadcrumb-item active"><?php echo $this->lang->line("home_menu"); ?></li>
                        <li class="breadcrumb-item active"><?php echo $this->lang->line("dashboard_menu"); ?></li>

                    </ul>
                </div>
                <?php $blanch_id = $this->session->userdata('blanch_id'); ?>
                <?php $blanch_account = $this->queries->get_Account_balance_blanch_data($blanch_id); ?>
                <?php //print_r($blanch_account); ?>
                <?php foreach ($empl_priv_data as $empl_priv_datas): ?>

                    <?php if ($empl_priv_datas->privillage == 'report') {
                        ?>
                        <div class="col-lg-6 col-md-4 col-sm-12 text-right">
                            <?php foreach ($blanch_account as $blanch_account): ?>
                                <div class="bh_chart hidden-xs">
                                    <div class="float-left m-r-15">
                                        <small><?php echo $blanch_account->account_name; ?></small>
                                        <h6 class="mb-0 mt-1"><i
                                                class="icon-wallet"></i><?php echo number_format($blanch_account->blanch_capital); ?>
                                        </h6>
                                    </div>

                                </div>
                            <?php endforeach; ?>

                        </div>

                    <?php } ?>

                <?php endforeach; ?>


            </div>
        </div>
        <?php if ($das = $this->session->flashdata('massage')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-dismisible alert-success"> <a href="" class="close">&times;</a>
                        <?php echo $das; ?> </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($das = $this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?php echo html_escape($das); ?></div>
        <?php endif; ?>


        <div class="row clearfix">

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('oficer/customers_overview'); ?>" title="Wateja wote wa tawi hili, hali zao na mikopo yao">
                        <div class="body">
                            <div class="icon tone-cyan"><?php echo ui_icon('users'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_total_customers'); ?></div>
                                <h5 class="number"><?= number_format($customer_cards->total) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_active_default'), number_format($customer_cards->active), number_format($customer_cards->default)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-green">
                    <a href="<?php echo base_url('oficer/customers_overview?filter=active'); ?>" title="Wateja wenye mikopo inayoendelea">
                        <div class="body">
                            <div class="icon tone-green"><?php echo ui_icon('trending-up'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_active_customers'); ?></div>
                                <h5 class="number"><?= number_format($customer_cards->active) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_running_loans'), number_format($customer_cards->active_loans)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-teal">
                    <a href="<?php echo base_url('oficer/customers_overview?filter=completed_today'); ?>" title="Wateja waliomaliza mikopo yao leo">
                        <div class="body">
                            <div class="icon tone-teal"><?php echo ui_icon('check-circle'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_completed_today'); ?></div>
                                <h5 class="number"><?= number_format($customer_cards->completed_today) ?></h5>
                                <div class="sub"><?php echo lang('ui_sub_completed_today'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-purple">
                    <a href="<?php echo base_url('oficer/upcoming_deadlines'); ?>" title="Wateja wa tawi hili ambao mikopo yao inaisha ndani ya siku 7">
                        <div class="body">
                            <div class="icon tone-purple"><?php echo ui_icon('alarm-clock'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_deadlines'); ?></div>
                                <h5 class="number"><?= number_format($upcoming_summary->customers) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                <div class="sub"><?php echo lang('ui_sub_ending_7'); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-indigo">
                    <a href="<?php echo base_url('oficer/finished_not_borrowed'); ?>" title="Wateja waliomaliza mikopo ndani ya wiki 2 lakini hawajapewa mkopo mwingine">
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

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-blue">
                    <a href="<?php echo base_url('oficer/customers_with_balance'); ?>" title="Wateja waliolipa zaidi ya marejesho yanayotakiwa mpaka leo">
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

            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-orange">
                    <a href="<?php echo base_url("oficer/loan_pending"); ?>"
                        style="text-decoration: none; color: inherit;">
                        <div class="body">
                            <div class="icon tone-orange"><?php echo ui_icon('file-text'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_requests'); ?></div>
                                <h5 class="number"><?= $loan_pending ?></h5>
                            </div>
                        </div>
                </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-green">
                    <a href="<?php echo base_url("oficer/disburse_loan"); ?>"
                        style="text-decoration: none; color: inherit;">
                        <div class="body">
                            <div class="icon tone-green"><?php echo ui_icon('check-circle'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_approved'); ?></div>
                                <h5 class="number"><?= $total_disbursed ?></h5>
                            </div>
                        </div>
                </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-indigo">
                    <a href="<?php echo base_url("oficer/get_loan_withdrawal_data"); ?>"
                        style="text-decoration: none; color: inherit;">
                        <div class="body">
                            <div class="icon tone-indigo"><?php echo ui_icon('handshake'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_disbursed_today'); ?></div>
                                <h5 class="number"><?= $total_withdrawal ?></h5>
                            </div>
                        </div>
                </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card top_counter currency_state grad-amber">
                    <a href="<?php echo base_url("oficer/loan_pending"); ?>"
                        style="text-decoration: none; color: inherit;">
                        <div class="body">
                            <div class="icon tone-amber"><?php echo ui_icon('file-plus'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_loans_requested_amount'); ?></div>
                                <h5 class="number"><?= number_format($pending_total) ?></h5>
                            </div>
                        </div>
                </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-blue">
                    <a href="<?php echo base_url("oficer/disburse_loan"); ?>"
                        style="text-decoration: none; color: inherit;">
                        <div class="body">
                            <div class="icon tone-blue"><?php echo ui_icon('credit-card'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_approved_amount'); ?></div>
                                <h5 class="number"><?= number_format($total_disbrse->total_loan) ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card top_counter currency_state grad-cyan">
                    <a href="<?php echo base_url('oficer/get_today_receivable'); ?>" title="Marejesho yanayotarajiwa leo kwa mujibu wa kalenda ya mikopo">
                        <div class="body">
                            <div class="icon tone-cyan"><?php echo ui_icon('calendar-check'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_expected'); ?></div>
                                <h5 class="number"><small class="cur">TZS</small> <?= number_format($today_expected->amount) ?></h5>
                                <div class="sub"><?php echo sprintf(lang('ui_sub_due_today'), number_format($today_expected->customers)); ?> &rarr;</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
















        <div class="row clearfix">


            <?php foreach ($empl_priv_data as $empl_priv_datas): ?>
                <?php if ($empl_priv_datas->privillage == 'report') {
                    ?>
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="header">
                                <h2><?php echo $this->lang->line("revenue_menu"); ?></h2>
                                <ul class="header-dropdown">
                                    <!-- <li><a class="tab_btn" href="javascript:void(0);" title="Weekly">W</a></li>
                                <li><a class="tab_btn" href="javascript:void(0);" title="Monthly">M</a></li>
                                <li><a class="tab_btn active" href="javascript:void(0);" title="Yearly">Y</a></li> -->
                                    <!--   <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"></a>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another Action</a></li>
                                        <li><a href="javascript:void(0);">Something else</a></li>
                                    </ul>
                                </li> -->
                                </ul>

                            </div>
                            <?php $blanch_id = $this->session->userdata('blanch_id'); ?>
                            <?php
                            $blanch_capital = $this->queries->get_blanch_capital_blanch($blanch_id);
                            $disburse_loan = $this->queries->get_total_loan_with($blanch_id);
                            $outstand = $this->queries->get_outstand_loanBranch($blanch_id);
                            ?>
                            <?php //print_r($blanch_capital); ?>
                            <div class="body">
                                <!-- Today's collections -->
                                <div class="row clearfix">
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card top_counter grad-cyan">
                                            <a href="<?php echo base_url('oficer/today_received'); ?>" title="Marejesho yote yaliyopokelewa leo">
                                                <div class="body">
                                                    <div class="icon"><?php echo ui_icon('banknote'); ?></div>
                                                    <div class="content">
                                                        <div class="text"><?php echo lang('ui_card_payments_today'); ?></div>
                                                        <h5 class="number"><small class="cur">TZS</small> <?= number_format($today_payments->total_amount) ?></h5>
                                                        <div class="sub"><?php echo sprintf(lang('ui_sub_payments_customers'), number_format($today_payments->total_payments), number_format($today_payments->total_customers)); ?> &rarr;</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card top_counter grad-green">
                                            <a href="<?php echo base_url('oficer/today_received'); ?>" title="Wateja wenye mikopo inayoendelea (si sugu) waliolipa leo">
                                                <div class="body">
                                                    <div class="icon"><?php echo ui_icon('users'); ?></div>
                                                    <div class="content">
                                                        <div class="text"><?php echo lang('ui_card_active_paid'); ?></div>
                                                        <h5 class="number"><?= number_format($today_payments->active_customers) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                                        <div class="sub">TZS <?= number_format($today_payments->active_amount) ?> &rarr;</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card top_counter grad-rose">
                                            <a href="<?php echo base_url('oficer/today_received'); ?>" title="Wateja wenye madeni sugu (default) waliolipa leo">
                                                <div class="body">
                                                    <div class="icon"><?php echo ui_icon('alert-circle'); ?></div>
                                                    <div class="content">
                                                        <div class="text"><?php echo lang('ui_card_default_paid'); ?></div>
                                                        <h5 class="number"><?= number_format($today_payments->default_customers) ?> <small class="cur"><?php echo lang('ui_unit_customers'); ?></small></h5>
                                                        <div class="sub">TZS <?= number_format($today_payments->default_amount) ?> &rarr;</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card top_counter grad-red">
                                            <a href="<?php echo base_url('oficer/income_dashboard'); ?>" title="Faini (penalt) zilizolipwa leo">
                                                <div class="body">
                                                    <div class="icon"><?php echo ui_icon('alert-triangle'); ?></div>
                                                    <div class="content">
                                                        <div class="text"><?php echo lang('ui_card_penalty'); ?></div>
                                                        <h5 class="number"><small class="cur">TZS</small> <?= number_format($penalty_today->amount) ?></h5>
                                                        <div class="sub"><?php echo sprintf(lang('ui_sub_customers_paid'), number_format($penalty_today->customers)); ?> &rarr;</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                 <div class="col-md-4">
                                        <div class="body bg-info text-light">
                                            <h4><i
                                                    class="icon-wallet"></i><?php echo number_format($disburse_loan->total_loanAprove); ?>
                                            </h4>
                                            <span><?php echo $this->lang->line("disburse_loan_menu"); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="body bg-primary text-light">
                                            <h4><i
                                                    class="icon-wallet"></i><?php echo number_format($disburse_loan->total_loanInt); ?>
                                            </h4>
                                            <span><?php echo $this->lang->line("expectation_menu"); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="body bg-danger text-light">
                                            <h4><i
                                                    class="icon-wallet"></i><?php echo number_format($outstand->total_outstand); ?>
                                            </h4>
                                            <span><?php echo $this->lang->line("outstand_menu"); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div id="total_revenue" class="ct-chart m-t-20"></div> -->
                            </div>
                        </div>
                    </div>
                <?php } ?>

            <?php endforeach ?>





        </div>







        <div class="row clearfix w_social3">

            <?php foreach ($empl_priv_data as $empl_priv_datas): ?>
                <?php if ($empl_priv_datas->privillage == 'customer') {
                    ?>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="<?php echo base_url("oficer/customer"); ?>">
                            <div class="card facebook-widget">
                                <div class="icon"><img src="<?php echo base_url() ?>assets/img/user.png"
                                        style="width: 44px; height: 44px;"></div>
                                <div class="content">
                                    <div class="text" style="color: black;">
                                        <?php echo $this->lang->line("registercustomer_menu") ?></div>
                                    <!-- <div class="number">123</div> -->
                                </div>
                            </div>
                        </a>
                    </div>

                <?php } elseif ($empl_priv_datas->privillage == 'loan') {
                    ?>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="<?php echo base_url("oficer/loan_application"); ?>">
                            <div class="card instagram-widget">
                                <div class="icon"><img src="<?php echo base_url() ?>assets/img/request.jpg"
                                        style="width: 44px; height: 44px;"></div>
                                <div class="content">
                                    <div class="text" style="color:black;"><?php echo $this->lang->line("applyloan_menu") ?>
                                    </div>
                                    <!-- <div class="number">231</div> -->
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="<?php echo base_url("oficer/loan_pending"); ?>">
                            <div class="card facebook-widget">
                                <div class="icon"><img src="<?php echo base_url() ?>assets/img/aplication.png"
                                        style="width: 44px; height: 44px;"></div>
                                <div class="content">
                                    <div class="text" style="color:black;"><?php echo $this->lang->line("loanRequest_menu"); ?>
                                    </div>
                                    <!-- <div class="number">123</div> -->
                                </div>
                            </div>
                        </a>
                    </div>


                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="<?php echo base_url("oficer/loan_rejected"); ?>">
                            <div class="card twitter-widget">
                                <div class="icon"><img src="<?php echo base_url() ?>assets/img/rejected.jpg"
                                        style="width: 44px; height: 44px;"></div>
                                <div class="content">
                                    <div class="text" style="color:black;"><?php echo $this->lang->line("rejectedloan_menu") ?>
                                    </div>
                                    <!-- <div class="number">31</div> -->
                                </div>
                            </div>
                        </a>
                    </div>

                <?php } elseif ($empl_priv_datas->privillage == 'teller') {
                    ?>
                <?php } elseif ($empl_priv_datas->privillage == 'expenses') {
                    ?>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="<?php echo base_url("oficer/expnses_requisition_form"); ?>">
                            <div class="card behance-widget">
                                <div class="icon"><img src="<?php echo base_url() ?>assets/img/expenses.png"
                                        style="width: 44px; height: 44px;"></div>
                                <div class="content">
                                    <div class="text" style="color:black"><?php echo $this->lang->line("expenses_menu"); ?>
                                    </div>
                                    <!-- <div class="number">121</div> -->
                                </div>
                            </div>
                        </a>
                    </div>
                <?php } elseif ($empl_priv_datas->privillage == 'report') {
                    ?>

                <?php } elseif ($empl_priv_datas->privillage == 'store') {
                    ?>
                <?php } elseif ($empl_priv_datas->privillage == 'income') {
                    ?>

                <?php } elseif ($empl_priv_datas->privillage == 'saving') {
                    ?>

                <?php } ?>

            <?php endforeach; ?>

        </div>


    </div>
</div>

</div>

<?php include('incs/footer.php'); ?>