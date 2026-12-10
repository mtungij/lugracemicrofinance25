<?php
// Dashboard stat cards + "Switch branch" select. Used by admin/index (whole company)
// and admin/blanch_panel (one branch). Data: Admin::dash_card_data(); $blanch = the
// company's branches, $dash_branch = the branch shown (null = all branches).
$dash_branch = isset($dash_branch) ? $dash_branch : null;
?>
                <div class="col-12">
                    <style>
                        .dash-branch { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; }
                        .dash-branch label { margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--muted, #64748b); }
                        .dash-branch select { max-width: 320px; border-radius: 10px; }
                    </style>
                    <div class="dash-branch">
                        <label for="dashBranch"><?php echo lang('ui_dash_branch'); ?></label>
                        <select id="dashBranch" class="form-control" onchange="location.href = this.value;">
                            <option value="<?php echo base_url('admin/index'); ?>"><?php echo lang('ui_dash_all_branches'); ?></option>
                            <?php foreach ($blanch as $blanchs): ?>
                            <option value="<?php echo base_url('admin/view_blanchPanel/' . (int) $blanchs->blanch_id); ?>"<?php echo (int) $blanchs->blanch_id === (int) $dash_branch ? ' selected' : ''; ?>><?php echo html_escape($blanchs->blanch_name); ?></option>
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
