<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("oficer/index"); ?>"><i class="icon-home"></i></a></li>                            
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("loan") ?></li>
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("loan_rejected_menu"); ?></li>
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
                  <?php if ($das = $this->session->flashdata('error')): ?>
                    <div class="row"><div class="col-md-12"><div class="alert alert-danger"><?php echo html_escape($das); ?></div></div></div>
                  <?php endif; ?>
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                         <div class="header">
                            <h2><?php echo $this->lang->line("loan_rejected_menu"); ?> </h2>    
                             </div>
                          <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                    <th>S/No.</th>
                                    <th><?php echo $this->lang->line("loanID_menu"); ?></th>
                                    <th><?php echo $this->lang->line("customer_name_menu"); ?></th>
                                    <th><?php echo $this->lang->line("phone_number_menu"); ?></th>
                                    <!-- <th>Busines/Job Name</th> -->
                                    <th><?php echo $this->lang->line("branch_menu"); ?></th>
                                    <th><?php echo $this->lang->line("loan_amount_appy_menu"); ?></th>
                                    <th><?php echo $this->lang->line("loan_duration_menu"); ?></th>
                                    <th><?php echo $this->lang->line("number_repayment_menu"); ?></th>
                                    <th><?php echo $this->lang->line("status_loan_menu"); ?></th>
                                    <th><?php echo $this->lang->line("status_customer_menu"); ?></th>
                                    <th><?php echo lang('ui_rl_action'); ?></th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                               <?php $no = 1; ?>
                                    <?php foreach($loan_reject as $loan_pendings): ?>
                                   <?php
                                   @$customer_condition = $this->queries->get_borrowe_alert($loan_pendings->customer_id);
                                              // echo "<pre>";
                      //                 print_r($customer_condition);
                      //                     exit();
                                    ?>
                                              <tr>
                                    <td><?php echo $no++; ?>.</td>
                                    <td><?php echo $loan_pendings->loan_code; ?></td>
                                    <td><?php echo $loan_pendings->f_name; ?> <?php echo substr($loan_pendings->m_name, 0,1); ?> <?php echo $loan_pendings->l_name; ?></td>
                                    <td><?php echo $loan_pendings->phone_no; ?></td>
                                    <!-- <td><?php //echo $loan_pendings->bussiness_type; ?></td> -->
                                    <td><?php echo $loan_pendings->blanch_name; ?></td>
                                        <td><?php echo number_format($loan_pendings->how_loan); ?></td>
                                        <td>
                                            <?php if ($loan_pendings->day == 1) {
                                                 echo $this->lang->line("daily_menu");
                                             ?>
                                            <?php }elseif($loan_pendings->day == 7){
                                                  echo $this->lang->line("weekly_menu");
                                             ?>
                                            
                                        <?php }elseif($loan_pendings->day == 30 || $loan_pendings->day == 31 || $loan_pendings->day == 29 || $loan_pendings->day == 28){
                                                echo $this->lang->line("monthly_menu"); 
                                            ?>
                                            <?php } ?>
                                                
                                            </td>
                                        <td><?php echo $loan_pendings->session; ?></td>
                                        <td>
                                       
                                         <a href="#" class="badge badge-danger"><?php echo $this->lang->line("rejected_menu"); ?></a>
                                        
                                         
                                        </td>
                                        <td>
                                            <?php if (@$customer_condition->total_loan == 1) {
                                             ?>
                                            <span class="badge badge-success"><?php echo $this->lang->line("new_customer_menu"); ?></span>
                                            <?php }else{ ?>
                                            <?php //echo $customer_condition->total_loan; ?>
                                            <span class="badge badge-warning"><?php echo $this->lang->line("old_customer_menu"); ?></span>
                                            <?php } ?>
                                                
                                            </td>   
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary js-reapply" data-url="<?php echo base_url('oficer/reapply_loan/' . (int) $loan_pendings->loan_id); ?>"
                                                data-name="<?php echo html_escape(trim($loan_pendings->f_name . ' ' . $loan_pendings->l_name) . ' - TZS ' . number_format((float) $loan_pendings->how_loan)); ?>"><i class="fa fa-refresh"></i> <?php echo lang('ui_rl_btn'); ?></button>
                                        </td>
                  <!--                           <td>
                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">

                <div class="btn-group" role="group">
                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   Action
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                    <a class="dropdown-item" href="<?php //echo base_url("oficer/view_Dataloan/{$loan_pendings->customer_id}/{$loan_pendings->comp_id}") ?>"><i class="icon-eye">view</i></a>
                    
                  <a class="dropdown-item" href="<?php //echo base_url("oficer/reject_loan/{$loan_pendings->loan_id}") ?>" onclick="return confirm('Are You Sure?')"><i class="icon-trash">Reject</i></a>

                     <a class="dropdown-item" href="<?php //echo base_url("oficer/delete_loan/{$loan_pendings->loan_id}") ?>" onclick="return confirm('Are you sure?')"><i class="icon-trash">Delete</i></a>
                    </div>
                </div>
                </div>
                                            </td> -->
                                            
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
</div>

<?php include('incs/footer.php'); ?>



<div class="modal fade" id="reapplyModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border:0;border-radius:14px;background:var(--surface,#fff);color:var(--text,#111827);">
      <form method="post" id="reapplyForm" action="">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="modal-body" style="padding:24px;">
          <h5 style="font-weight:800;margin:0 0 8px;"><?php echo lang('ui_rl_title'); ?></h5>
          <p style="margin:0 0 6px;font-weight:600;" id="reapplyName"></p>
          <p style="margin:0;color:var(--text-2,#4b5563);"><?php echo lang('ui_rl_text'); ?></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_af_cancel'); ?></button>
          <button type="submit" class="btn btn-primary"><?php echo lang('ui_rl_btn'); ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
$(function () {
  $('#reapplyModal').appendTo('body');
  $(document).on('click', '.js-reapply', function () {
    $('#reapplyForm').attr('action', $(this).data('url'));
    $('#reapplyName').text($(this).data('name'));
    $('#reapplyModal').modal('show');
  });
});
</script>
