<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$fnb_panel = 'admin';
$fnb_show_branch = ($fnb_panel === 'admin');
$total_customers = count($customers);
$with_request = count(array_filter($customers, function ($r) { return $r->pending > 0; }));
$no_request = $total_customers - $with_request;
?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><?php echo lang('ui_card_finished'); ?></h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("{$fnb_panel}/index"); ?>"><i class="icon-home"></i></a></li>
                            <li class="breadcrumb-item active"><?php echo lang('dashboard_menu'); ?></li>
                            <li class="breadcrumb-item active"><?php echo lang('ui_card_finished'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-indigo">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('users'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_customers_finished'); ?></div>
                                <h5 class="number"><?php echo number_format($total_customers); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-rose">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('alert-circle'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_not_applied'); ?></div>
                                <h5 class="number"><?php echo number_format($no_request); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="card top_counter grad-teal">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('file-plus'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_with_pending'); ?></div>
                                <h5 class="number"><?php echo number_format($with_request); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header d-flex flex-wrap align-items-center justify-content-between" style="gap:10px">
                            <h2 class="mb-0"><?php echo lang('ui_title_finished'); ?>
                                <small>(<?php echo date('d/m/Y', strtotime('-14 days')); ?> &ndash; <?php echo date('d/m/Y'); ?>)</small></h2>
                            <?php $pdf_url = base_url('admin/report_pdf/finished_not_borrowed'); include APPPATH . 'views/admin/reports/_pdf_button.php'; ?>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo lang('ui_sno'); ?></th>
                                            <th><?php echo lang('ui_customer_name'); ?></th>
                                            <th><?php echo lang('ui_phone'); ?></th>
                                            <?php if ($fnb_show_branch): ?><th><?php echo lang('ui_branch'); ?></th><?php endif; ?>
                                            <th><?php echo lang('ui_last_loan'); ?></th>
                                            <th><?php echo lang('ui_loan_interest'); ?></th>
                                            <th><?php echo lang('ui_officer'); ?></th>
                                            <th><?php echo lang('ui_finished_on'); ?></th>
                                            <th><?php echo lang('ui_days_ago'); ?></th>
                                            <th><?php echo lang('ui_status'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $no = 1; foreach ($customers as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td class="c">
                                                <a href="<?php echo base_url("{$fnb_panel}/customer_profile/{$row->customer_id}"); ?>">
                                                    <?php echo htmlspecialchars(trim("{$row->f_name} {$row->m_name} {$row->l_name}")); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row->phone_no); ?></td>
                                            <?php if ($fnb_show_branch): ?><td class="c"><?php echo htmlspecialchars((string) $row->blanch_name); ?></td><?php endif; ?>
                                            <td><?php echo number_format($row->loan_aprove); ?></td>
                                            <td><?php echo number_format($row->loan_int); ?></td>
                                            <td class="c"><?php echo htmlspecialchars((string) $row->empl_name); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row->finished_on)); ?></td>
                                            <td><?php echo (int) $row->days_ago === 0 ? lang('ui_today') : sprintf(lang('ui_days'), (int) $row->days_ago); ?></td>
                                            <td>
                                                <?php if ($row->pending > 0): ?>
                                                    <span class="badge badge-info"><?php echo lang('ui_has_new_request'); ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning"><?php echo lang('ui_not_applied_one'); ?></span>
                                                <?php endif; ?>
                                            </td>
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
