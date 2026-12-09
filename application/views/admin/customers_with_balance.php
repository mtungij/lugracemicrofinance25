<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$cwb_panel = 'admin';
$cwb_show_branch = ($cwb_panel === 'admin');
$total_customers = count(array_unique(array_column($customers, 'customer_id')));
$total_advance = array_sum(array_column($customers, 'advance'));
$total_paid = array_sum(array_column($customers, 'paid'));
$freq = function ($day) {
    $day = (int) $day;
    if ($day === 1) return lang('ui_freq_daily');
    if ($day === 7) return lang('ui_freq_weekly');
    if ($day >= 28 && $day <= 31) return lang('ui_freq_monthly');
    return sprintf(lang('ui_freq_every_n'), $day);
};
?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><?php echo lang('ui_card_balance'); ?></h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("{$cwb_panel}/index"); ?>"><i class="icon-home"></i></a></li>
                            <li class="breadcrumb-item active"><?php echo lang('dashboard_menu'); ?></li>
                            <li class="breadcrumb-item active"><?php echo lang('ui_card_balance'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-blue">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('users'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_customers_paid_ahead'); ?></div>
                                <h5 class="number"><?php echo number_format($total_customers); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-teal">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('wallet'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_total_ahead'); ?></div>
                                <h5 class="number"><small class="cur">TZS</small> <?php echo number_format($total_advance); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="card top_counter grad-indigo">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('banknote'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_total_paid'); ?></div>
                                <h5 class="number"><small class="cur">TZS</small> <?php echo number_format($total_paid); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header d-flex flex-wrap align-items-center justify-content-between" style="gap:10px">
                            <h2 class="mb-0"><?php echo lang('ui_title_balance'); ?>
                                <small>(<?php echo date('d/m/Y'); ?>)</small></h2>
                            <?php $pdf_url = base_url('admin/report_pdf/customers_with_balance'); include APPPATH . 'views/admin/reports/_pdf_button.php'; ?>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo lang('ui_sno'); ?></th>
                                            <th><?php echo lang('ui_customer_name'); ?></th>
                                            <th><?php echo lang('ui_phone'); ?></th>
                                            <?php if ($cwb_show_branch): ?><th><?php echo lang('ui_branch'); ?></th><?php endif; ?>
                                            <th><?php echo lang('ui_repayment'); ?></th>
                                            <th><?php echo lang('ui_instalment'); ?></th>
                                            <th><?php echo lang('ui_expected_to_date'); ?></th>
                                            <th><?php echo lang('ui_paid'); ?></th>
                                            <th><?php echo lang('ui_balance_ahead'); ?></th>
                                            <th><?php echo lang('ui_instalments_ahead'); ?></th>
                                            <th><?php echo lang('ui_next_due'); ?></th>
                                            <th><?php echo lang('ui_officer'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $no = 1; foreach ($customers as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td class="c">
                                                <a href="<?php echo base_url("{$cwb_panel}/customer_profile/{$row->customer_id}"); ?>">
                                                    <?php echo htmlspecialchars(trim("{$row->f_name} {$row->m_name} {$row->l_name}")); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row->phone_no); ?></td>
                                            <?php if ($cwb_show_branch): ?><td class="c"><?php echo htmlspecialchars((string) $row->blanch_name); ?></td><?php endif; ?>
                                            <td><?php echo $freq($row->day); ?></td>
                                            <td><?php echo number_format($row->restration); ?></td>
                                            <td><?php echo number_format($row->expected); ?></td>
                                            <td><?php echo number_format($row->paid); ?></td>
                                            <td><strong><?php echo number_format($row->advance); ?></strong></td>
                                            <td>
                                                <?php if ($row->instalments_ahead > 0): ?>
                                                    <span class="badge badge-success"><?php echo $row->instalments_ahead; ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-light">&lt; 1</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $row->date_show ? date('d/m/Y', strtotime($row->date_show)) : '-'; ?></td>
                                            <td class="c"><?php echo htmlspecialchars((string) $row->empl_name); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include('incs/footer.php'); ?>
