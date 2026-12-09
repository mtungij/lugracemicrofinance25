<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$titles = [
    'all'             => lang('ui_t_all'),
    'active'          => lang('ui_t_active'),
    'default'         => lang('ui_t_default'),
    'completed_today' => lang('ui_t_completed_today'),
];
// Status derived from the customer's loans (more reliable than customer_status).
$status_of = function ($c) {
    if ($c->completed_today && $c->loans_active == 0) return ['badge-success', lang('ui_st_completed_today')];
    if ($c->loans_default > 0)  return ['badge-danger', lang('ui_st_default')];
    if ($c->loans_active > 0)   return ['badge-info', lang('ui_st_active')];
    if ($c->loans_pipeline > 0) return ['badge-warning', lang('ui_st_pending')];
    if ($c->loans_done > 0)     return ['badge-success', lang('ui_st_completed')];
    return ['badge-light', lang('ui_st_no_loan')];
};
$tiles = [
    'all'             => ['grad-cyan',  'users',        lang('ui_f_all')],
    'active'          => ['grad-green', 'trending-up',  lang('ui_f_active')],
    'default'         => ['grad-rose',  'alert-circle', lang('ui_f_default')],
    'completed_today' => ['grad-teal',  'check-circle', lang('ui_f_completed_today')],
];
?>
<style>
    .top_counter.is-current { outline: 3px solid var(--primary); outline-offset: 2px; }
</style>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <h2><?php echo lang('ui_customers_overview'); ?></h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('oficer/index'); ?>"><i class="icon-home"></i></a></li>
                            <li class="breadcrumb-item active"><?php echo lang('dashboard_menu'); ?></li>
                            <li class="breadcrumb-item active"><?php echo lang('ui_customers_overview'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <?php foreach ($tiles as $key => $t): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card top_counter <?php echo $t[0]; ?><?php echo $filter === $key ? ' is-current' : ''; ?>">
                        <a href="<?php echo base_url('oficer/customers_overview' . ($key === 'all' ? '' : '?filter=' . $key)); ?>">
                            <div class="body">
                                <div class="icon"><?php echo ui_icon($t[1]); ?></div>
                                <div class="content">
                                    <div class="text"><?php echo $t[2]; ?></div>
                                    <h5 class="number"><?php echo number_format($counts[$key]); ?></h5>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $titles[$filter]; ?> <small>(<?php echo number_format(count($customers)); ?>)</small></h2>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th><?php echo lang('ui_sno'); ?></th>
                                            <th><?php echo lang('ui_customer_name'); ?></th>
                                            <th><?php echo lang('ui_phone'); ?></th>
                                            <th><?php echo lang('ui_registered'); ?></th>
                                            <th><?php echo lang('ui_status'); ?></th>
                                            <th><?php echo lang('ui_all_loans'); ?></th>
                                            <th><?php echo lang('ui_active'); ?></th>
                                            <th><?php echo lang('ui_completed'); ?></th>
                                            <th><?php echo lang('ui_default'); ?></th>
                                            <th><?php echo lang('ui_active_loan_interest'); ?></th>
                                            <th><?php echo lang('ui_paid'); ?></th>
                                            <th><?php echo lang('ui_balance'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $no = 1; foreach ($customers as $row): ?>
                                        <?php list($badge, $label) = $status_of($row); ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td class="c">
                                                <a href="<?php echo base_url("oficer/customer_profile/{$row->customer_id}"); ?>">
                                                    <?php echo htmlspecialchars(trim("{$row->f_name} {$row->m_name} {$row->l_name}")); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars((string) $row->phone_no); ?></td>
                                            <td><?php echo $row->reg_date ? date('d/m/Y', strtotime($row->reg_date)) : '-'; ?></td>
                                            <td><span class="badge <?php echo $badge; ?>"><?php echo $label; ?></span></td>
                                            <td><?php echo (int) $row->loans_total; ?></td>
                                            <td><?php echo (int) $row->loans_active; ?></td>
                                            <td><?php echo (int) $row->loans_done; ?></td>
                                            <td><?php echo (int) $row->loans_default; ?></td>
                                            <td><?php echo $row->loans_active > 0 ? number_format($row->active_amount) : '-'; ?></td>
                                            <td><?php echo $row->loans_active > 0 ? number_format($row->active_paid) : '-'; ?></td>
                                            <td><?php echo $row->loans_active > 0 ? '<strong>' . number_format($row->active_amount - $row->active_paid) . '</strong>' : '-'; ?></td>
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
