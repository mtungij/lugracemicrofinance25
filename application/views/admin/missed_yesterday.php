<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$my_panel = 'admin';
$my_show_branch = ($my_panel === 'admin');
$yesterday = date('d/m/Y', strtotime('-1 day'));
$total_customers = count(array_unique(array_column($customers, 'customer_id')));
$total_shortfall = array_sum(array_column($customers, 'shortfall'));
$caught_up = count(array_filter($customers, function ($r) { return $r->paid_today > 0; }));
?>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><?php echo lang('ui_card_missed'); ?></h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("{$my_panel}/index"); ?>"><i class="icon-home"></i></a></li>
                            <li class="breadcrumb-item active"><?php echo lang('dashboard_menu'); ?></li>
                            <li class="breadcrumb-item active"><?php echo lang('ui_card_missed'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-orange">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('users'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_card_missed'); ?></div>
                                <h5 class="number"><?php echo number_format($total_customers); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card top_counter grad-rose">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('wallet'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_amount_unpaid'); ?></div>
                                <h5 class="number"><small class="cur">TZS</small> <?php echo number_format($total_shortfall); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="card top_counter grad-green">
                        <div class="body">
                            <div class="icon"><?php echo ui_icon('check-circle'); ?></div>
                            <div class="content">
                                <div class="text"><?php echo lang('ui_paid_today_count'); ?></div>
                                <h5 class="number"><?php echo number_format($caught_up); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo lang('ui_title_missed'); ?> <small>(<?php echo $yesterday; ?>)</small></h2>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo lang('ui_sno'); ?></th>
                                            <th><?php echo lang('ui_customer_name'); ?></th>
                                            <th><?php echo lang('ui_phone'); ?></th>
                                            <?php if ($my_show_branch): ?><th><?php echo lang('ui_branch'); ?></th><?php endif; ?>
                                            <th><?php echo lang('ui_instalment'); ?></th>
                                            <th><?php echo lang('ui_unpaid_yesterday'); ?></th>
                                            <th><?php echo lang('ui_total_arrears'); ?></th>
                                            <th><?php echo lang('ui_paid_today'); ?></th>
                                            <th><?php echo lang('ui_officer'); ?></th>
                                            <th><?php echo lang('ui_status'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $no = 1; foreach ($customers as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td class="c">
                                                <a href="<?php echo base_url("{$my_panel}/customer_profile/{$row->customer_id}"); ?>">
                                                    <?php echo htmlspecialchars(trim("{$row->f_name} {$row->m_name} {$row->l_name}")); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row->phone_no); ?></td>
                                            <?php if ($my_show_branch): ?><td class="c"><?php echo htmlspecialchars((string) $row->blanch_name); ?></td><?php endif; ?>
                                            <td><?php echo number_format($row->restration); ?></td>
                                            <td><strong><?php echo number_format($row->shortfall); ?></strong></td>
                                            <td><?php echo number_format($row->arrears); ?></td>
                                            <td><?php echo $row->paid_today > 0 ? number_format($row->paid_today) : '-'; ?></td>
                                            <td class="c"><?php echo htmlspecialchars((string) $row->empl_name); ?></td>
                                            <td>
                                                <?php if ($row->paid_today > 0): ?>
                                                    <span class="badge badge-success"><?php echo lang('ui_paid_today_one'); ?></span>
                                                <?php elseif ($row->shortfall < $row->restration): ?>
                                                    <span class="badge badge-warning"><?php echo lang('ui_paid_short'); ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger"><?php echo lang('ui_not_paid'); ?></span>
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
