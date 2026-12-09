<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$total_balance = array_sum(array_column($deadlines, 'balance'));
$total_customers = count(array_unique(array_column($deadlines, 'customer_id')));
?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><?php echo lang('ui_card_deadlines'); ?></h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>
                            <li class="breadcrumb-item active"><?php echo lang('dashboard_menu'); ?></li>
                            <li class="breadcrumb-item active"><?php echo lang('ui_card_deadlines'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-purple">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('users'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_customers'); ?></div>
                                <h5 class="number"><?php echo number_format($total_customers); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-indigo">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('file-text'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_loans'); ?></div>
                                <h5 class="number"><?php echo number_format(count($deadlines)); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="card top_counter grad-rose">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('wallet'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_outstanding_balance'); ?></div>
                                <h5 class="number"><small class="cur">TZS</small> <?php echo number_format($total_balance); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header d-flex flex-wrap align-items-center justify-content-between" style="gap:10px">
                            <h2 class="mb-0"><?php echo lang('ui_title_deadlines'); ?>
                                <small>(<?php echo date('d/m/Y'); ?> &ndash; <?php echo date('d/m/Y', strtotime('+7 days')); ?>)</small></h2>
                            <?php $pdf_url = base_url('admin/report_pdf/upcoming_deadlines'); include APPPATH . 'views/admin/reports/_pdf_button.php'; ?>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo lang('ui_sno'); ?></th>
                                            <th><?php echo lang('ui_customer_name'); ?></th>
                                            <th><?php echo lang('ui_phone'); ?></th>
                                            <th><?php echo lang('ui_branch'); ?></th>
                                            <th><?php echo lang('ui_loan_amount'); ?></th>
                                            <th><?php echo lang('ui_loan_interest'); ?></th>
                                            <th><?php echo lang('ui_paid'); ?></th>
                                            <th><?php echo lang('ui_balance'); ?></th>
                                            <th><?php echo lang('ui_officer'); ?></th>
                                            <th><?php echo lang('ui_end_date'); ?></th>
                                            <th><?php echo lang('ui_days_left'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $no = 1; foreach ($deadlines as $row): ?>
                                        <?php
                                        $d = (int) $row->days_left;
                                        if ($d <= 0)      { $badge = 'badge-danger';  $label = lang('ui_today'); }
                                        elseif ($d <= 2)  { $badge = 'badge-warning'; $label = sprintf(lang('ui_days'), $d); }
                                        else              { $badge = 'badge-info';    $label = sprintf(lang('ui_days'), $d); }
                                        ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td class="c">
                                                <a href="<?php echo base_url("admin/customer_profile/{$row->customer_id}"); ?>">
                                                    <?php echo htmlspecialchars(trim("{$row->f_name} {$row->m_name} {$row->l_name}")); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row->phone_no); ?></td>
                                            <td class="c"><?php echo htmlspecialchars((string) $row->blanch_name); ?></td>
                                            <td><?php echo number_format($row->loan_aprove); ?></td>
                                            <td><?php echo number_format($row->loan_int); ?></td>
                                            <td><?php echo number_format($row->paid); ?></td>
                                            <td><strong><?php echo number_format($row->balance); ?></strong></td>
                                            <td class="c"><?php echo htmlspecialchars((string) $row->empl_name); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row->end_date)); ?></td>
                                            <td><span class="badge <?php echo $badge; ?>"><?php echo $label; ?></span></td>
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
