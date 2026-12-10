<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>                            
                            <li class="breadcrumb-item active">Report</li>
                            <li class="breadcrumb-item active">Mauzo ya Leo</li>
                        </ul>
                    </div>            
                 
                </div>
            </div>
                  <?php if ($das = $this->session->flashdata('massage')): ?> 
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <div class="alert alert-dismisible alert-success"> <a href="" class="close">&times;</a> 
                                    <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                         <div class="header">
                            <h2>Mauzo ya Leo </h2> 
                            <div class="pull-right">
                               <a href="" data-toggle="modal" data-target="#addcontact2" class="btn btn-primary"><i class="icon-calendar">Filter</i></a>  
                            </div>   
                             </div>
                          <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                         <th>S/No.</th>
                                         <th>Tawi</th>
                                         <th>Afisa</th>
                                        <th>Jina la Mteja</th>
                                        <th>Nambari Ya Simu</th>
                                        <th>Lipisha</th>
                                        <th>Akaunti Iliyo Lipisha</th>
                                        <th>Gawa</th>
                                        <th>Akaunti Iliyo Gawa</th>
                                        <!-- <th>Fomu</th>
                                        <th>Faini</th> -->
                                        <th>Tarehe</th>
                                        <th>Tarehe & Muda</th>
                                        <th>Maamuzi</th>
                                    </thead>

                                    <?php 
$no = 1; 
$total_deposit = 0;
$total_withdraw = 0;

foreach ($cash as $cashs) {
    if ($cashs->depost) {
        $total_deposit += $cashs->depost;
    }
    if ($cashs->withdraw) {
        $total_withdraw += $cashs->loan_aprov;
    }
}
?>

                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                <?php foreach ($paytoday as $cashs): ?>
                                              <tr>
                                    <td><?php echo $no++; ?>.</td>
                                    <td><?php echo $cashs->blanch_name; ?></td>
                                    <td><?php echo $cashs->emply; ?></td>
                                    <td><?php echo $cashs->f_name; ?> <?php echo $cashs->m_name; ?> <?php echo $cashs->l_name; ?></td>
                                    <td><?php echo $cashs->phone_no; ?></td>
                                    <td>    <?php if ($cashs->depost == TRUE) {
                                         ?>
                                        <?php echo number_format($cashs->depost); ?>
                                    <?php }elseif ($cashs->depost == FALSE) {
                                     ?>
                                     -
                                     <?php } ?></td>
                                     <td>
                                        <?php if ($cashs->account_name == TRUE) {
                                         ?>
                                        <?php echo $cashs->account_name; ?>
                                    <?php }else{ ?>
                                        -
                                        <?php } ?>
                                            
                                        </td>
                                    <td>
                                        <?php  if (isset($cashs->description) && $cashs->description === 'CASH WITHDRAWALS') 
                                        
                                        {
                                         ?>
                                        <?php echo number_format($cashs->loan_aprove); ?>
                                    <?php }elseif (isset($row->description)) {
                                     ?>
                                     -
                                     <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($cashs->account_name == TRUE) {
                                         ?>
                                        <?php echo $cashs->account_name; ?>
                                    <?php }else{ ?>
                                        -
                                        <?php } ?>
                                            
                                        </td>
                                    <!--     <td><?php //echo number_format($cashs->total_deducted); ?></td>
                                        <td><?php //echo number_format($cashs->total_penartPaid); ?></td> -->
                                    <td><?php echo $cashs->date_data; ?></td>
                                    <td><?php echo $cashs->date_data; ?></td>
                                    <td>
                                        <?php if ($cashs->depost == TRUE) {
                                         ?>
                                        <a href="#" data-confirm-delete="<?php echo base_url('admin/delete_depost_data/' . (int) $cashs->pay_id); ?>" data-title="<?php echo html_escape(lang('ui_cd_dep_title')); ?>" data-text="<?php echo html_escape(sprintf(lang('ui_cd_dep_text'), number_format((float) $cashs->depost), trim($cashs->f_name . ' ' . $cashs->l_name))); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> <?php echo lang('ui_cd_delete'); ?></a>
                                    <?php }else{ ?>
                                        <?php } ?>
                                    </td>
                                  
                                    </tr>

                                    <?php endforeach; ?>
                                    </tbody>
                                     <tr>
                                        <td><b>JUMLA:</b></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><b><?php echo number_format($total_deposit); ?></b></td>
                                        <td></td>
                                       <td><b><?php echo number_format($total_withdraw); ?></b></td>
                                        <td></td> 
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        
                                    </tr>
                                    <tr>
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td>MUHTASALI WA KULIPISHA</td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                    </tr>
                                   <?php foreach ($account_deposit as $account_deposits): ?>
                                    <tr>
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td><b><?php echo $account_deposits->account_name; ?></b></td> 
                                       <td></td> 
                                       <td><b><?php echo number_format($account_deposits->total_deposit_acc); ?></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                       <td></td> 
                                    </tr>
                                     <?php endforeach; ?>
                                     <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>MADENI SUGU</b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                          <?php $no = 1; ?>
                                     <?php foreach ($default_list as $default_lists): ?>
                                       <tr>
                                         <td></td>
                                         <td> </td>
                                         <td></td>
                                         <td></td>
                                         <td><?php echo $default_lists->f_name; ?> <?php echo $default_lists->m_name; ?> <?php echo $default_lists->l_name; ?></td>
                                         <td><?php echo $default_lists->blanch_name; ?></td>
                                         <td><?php echo number_format($default_lists->depost); ?></td>
                                         <td><?php echo $default_lists->account_name; ?></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                      <?php endforeach ?>
                                      <tr>
                                         <td></td>
                                         <td> </td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA MADENI SUGU</b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($toyal_default->total_default); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                       <tr>
                                         <td></td>
                                         <td> </td>
                                         <td></td>
                                         <td></td>
                                         <td><b>MIAMALA HEWA</b></td>
                                         <td></td>
                                         <td><b><?php //echo number_format($toyal_default->total_default); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                    <?php foreach ($miamala as $miamalas): ?>
                                         <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><?php echo $miamalas->agent; ?></td>
                                         <td><?php echo $miamalas->account_name; ?></td>
                                         <td><?php echo number_format($miamalas->amount); ?></td>
                                         <td><?php echo $miamalas->blanch_name; ?></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                     <?php endforeach; ?>

                                        <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA YA MIAMALA HEWA</b><?php //echo $miamalas->agent; ?></td>
                                         <td><?php //echo $miamalas->account_name; ?></td>
                                         <td><b><?php echo number_format($total_miamala->total_miamala); ?></b></td>
                                         <td><?php //echo $miamalas->blanch_name; ?></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                     <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td>MUHTASALI WA GAWA</td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                    <?php foreach ($withdrawal_account as $withdrawal_accounts): ?>
                                     <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b><?php echo $withdrawal_accounts->account_name; ?></b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($withdrawal_accounts->total_with_acc); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                     <?php endforeach; ?>

                                     
                                  

                                     <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA YA FAINI</b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($penart_paid->total_penart); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>

                                       <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA YA WATEJA WALIO LIPA HAI</b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($hai_wateja->total_hai); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>
                                      <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA YA WATEJA WALIO LIPA SUGU</b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($sugu_wateja->total_sugu); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>


                                      <tr>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td><b>JUMLA YA MAUZO</b></td>
                                         <td></td>
                                         <td><b><?php echo number_format($sum_withdrawls->total_deposit + $total_miamala->total_miamala); ?></b></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                         <td></td>
                                     </tr>

                                </table>
                            </div>
                        </div>

                    </div>
                </div> 


             
            </div>
        </div>
    </div>
</div>

<?php include('incs/footer.php'); ?>
<?php include('incs/confirm_delete_modal.php'); ?>


 <div class="modal fade" id="addcontact2<?php //echo $employees->empl_id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title" id="defaultModalLabel">Filter Cash Transaction</h6>
            </div>
            <?php echo form_open("admin/cash_transaction_blanch"); ?>
            <div class="modal-body">
                <div class="row clearfix">

                                <div class="col-md-12 col-12">
                                    <span>*Select Branch:</span>
                                     <select type="number" class="form-control" name="blanch_id" required>
                                         <option value="">Select Branch</option>
                                         <?php foreach ($blanch as $blanchs): ?>
                                         <option value="<?php echo $blanchs->blanch_id; ?>"><?php echo $blanchs->blanch_name; ?></option>
                                         <?php endforeach; ?>
                                         <option value="all">All</option>
                                     </select>
                                </div>
                                <div class="col-md-6 col-6 ">
                                    <?php $date = date("Y-m-d"); ?>
                                    <span>*From:</span>
                                    <input type="date" name="from" autocomplete="off" value="<?php echo $date; ?>" class="form-control" required>
                                </div>
                                <div class="col-md-6 col-6 ">
                                    <span>*To:</span>
                                    <input type="date" name="to" autocomplete="off" value="<?php echo $date; ?>" class="form-control" required>
                                </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Filter</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">CLOSE</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>


