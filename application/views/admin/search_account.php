<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

    <div id="main-content" class="profilepage_2 blog-page">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>
                            
                            <li class="breadcrumb-item active">Report</li>
                            <li class="breadcrumb-item active">Customer Account Statement</li>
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
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <div class="alert alert-dismisible alert-danger"> <a href="" class="close">&times;</a> 
                                    <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>

            <?php
            $sa_dur = function ($d) { $d = (int) $d; return $d === 1 ? 'Daily' : ($d === 7 ? 'Weekly' : ($d >= 28 && $d <= 31 ? 'Monthly' : '')); };
            $sa_date = function ($d) { return $d ? date('M j, Y', strtotime($d)) : '&mdash;'; };
            $sa_status = function ($st) {
                $map = array('withdrawal' => array('ui_pd_st_in', 'green'), 'out' => array('ui_pd_st_out', 'red'), 'done' => array('ui_pd_st_done', 'muted'),
                    'disbarsed' => array('ui_pd_st_disbursed', 'amber'), 'aproved' => array('ui_pd_st_approved', 'amber'), 'reject' => array('ui_pd_st_rejected', 'red'));
                return isset($map[$st]) ? $map[$st] : array('ui_pd_st_pending', 'amber');
            };
            $sa_photo = !empty($customer->passport) ? base_url($customer->passport) : base_url('assets/img/male.jpeg');
            $sa_loan = null;
            foreach ((array) @$loans as $l) { if ((int) $l->loan_id === (int) $loan_id) { $sa_loan = $l; } }
            ?>
            <style>
            .sa-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 16px; padding: 22px; margin-bottom: 18px; }
            .sa-photo { width: 150px; height: 150px; border-radius: 50%; border: 4px solid #22c55e; overflow: hidden; flex: 0 0 auto; }
            .sa-photo img { width: 100%; height: 100%; object-fit: cover; }
            .sa-name { font-weight: 800; font-size: 1.6rem; text-transform: uppercase; margin: 6px 0 14px; color: var(--text, #111827); }
            .sa-sub { font-weight: 700; color: var(--text, #111827); margin-bottom: 10px; }
            .sa-loan { display: block; background: var(--surface-2, #f8fafc); border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 12px 16px; margin-bottom: 8px; color: inherit; text-decoration: none !important; }
            .sa-loan:hover { border-color: #0891b2; }
            .sa-loan.active { border-color: #0891b2; box-shadow: 0 0 0 2px rgba(8,145,178,.25); }
            .sa-loan .t { font-weight: 600; color: var(--text, #111827); }
            .sa-loan .t:before { content: ''; display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #2563eb; margin-right: 10px; vertical-align: middle; }
            .sa-loan .m { font-size: .82rem; color: var(--muted, #6b7280); margin-top: 4px; padding-left: 18px; }
            .sa-loan .m b { color: var(--text-2, #374151); }
            .sa-pill { float: right; font-size: .75rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; color: #fff; }
            .sa-pill.green { background: #059669; } .sa-pill.red { background: #dc2626; } .sa-pill.amber { background: #d97706; } .sa-pill.muted { background: #475569; }
            .sa-h { font-weight: 800; font-size: 1.25rem; margin-bottom: 14px; color: var(--text, #111827); }
            .sa-row { display: flex; gap: 10px; align-items: center; }
            .sa-row .select2-container, .sa-row select { flex: 1 1 auto; min-width: 0; }
            .sa-sum { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; }
            .sa-sum div { flex: 1 1 160px; border: 1px solid var(--border, #e5e7eb); border-radius: 12px; padding: 10px 14px; }
            .sa-sum span { display: block; font-size: .78rem; color: var(--muted, #6b7280); }
            .sa-sum b { font-size: 1.1rem; color: var(--text, #111827); }
            @media (max-width: 767px) { .sa-top { flex-direction: column; align-items: center; text-align: center; } .sa-photo { width: 120px; height: 120px; } }
            </style>

            <div class="row clearfix">
                <div class="col-lg-12">
                    <?php if ($customer): ?>
                    <div class="sa-card">
                        <div class="sa-top" style="display:flex; gap:28px; align-items:flex-start">
                            <div class="sa-photo"><img src="<?php echo $sa_photo; ?>" alt=""></div>
                            <div style="flex:1 1 auto; min-width:0; width:100%">
                                <div class="sa-name"><?php echo html_escape(trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name)); ?></div>
                                <div class="sa-sub"><i class="fa fa-credit-card"></i> Customer Loans</div>
                                <?php if (!$loans): ?>
                                    <div class="text-muted"><?php echo lang('ui_pd_no_loan'); ?></div>
                                <?php endif; ?>
                                <?php foreach ($loans as $l): list($st_key, $st_tone) = $sa_status($l->loan_status); ?>
                                <a class="sa-loan<?php echo (int) $l->loan_id === (int) $loan_id ? ' active' : ''; ?>" href="<?php echo base_url('admin/search_acount_statement?loan_id=' . (int) $l->loan_id); ?>">
                                    <span class="sa-pill <?php echo $st_tone; ?>"><?php echo lang($st_key); ?></span>
                                    <div class="t"><?php echo html_escape($l->loan_code); ?> - <?php echo html_escape($l->loan_name); ?></div>
                                    <div class="m">
                                        <b>Amount:</b> <?php echo number_format((float) ($l->loan_aprove ?: $l->how_loan)); ?>
                                        <b>Principal + Interest:</b> <?php echo number_format((float) $l->loan_int); ?> /
                                        <b>Duration:</b> <?php echo $sa_dur($l->day); ?> (<?php echo (int) $l->session; ?>) /
                                        <b>Interest:</b> <?php echo $l->rate !== null && $l->rate !== '' ? html_escape($l->rate) . '%' : '&mdash;'; ?><br>
                                        <b>Start Date:</b> <?php echo $sa_date($l->loan_stat_date); ?>
                                        <b>End Date:</b> <?php echo $sa_date($l->loan_end_date); ?>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="sa-card">
                        <div class="sa-h"><i class="fa fa-file-text-o"></i> Customer Account Statement</div>
                        <?php echo form_open('admin/search_acount_statement'); ?>
                        <div class="sa-row">
                            <select class="form-control select2" required name="customer_id">
                                <option value="">Search Customer</option>
                                <?php foreach ($customery as $customer_datas): ?>
                                <option value="<?php echo $customer_datas->customer_id; ?>"<?php echo (int) $customer_datas->customer_id === (int) @$customer->customer_id ? ' selected' : ''; ?>><?php echo html_escape($customer_datas->f_name . ' ' . $customer_datas->m_name . ' ' . $customer_datas->l_name); ?> / <?php echo html_escape($customer_datas->blanch_name); ?> / <?php echo html_escape($customer_datas->customer_code); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                        </div>
                        <?php echo form_close(); ?>

                        <?php if ($loans): ?>
                        <div style="margin-top:16px"><b>Filter by Loan:</b></div>
                        <form method="get" action="<?php echo base_url('admin/search_acount_statement'); ?>" class="sa-row" style="margin-top:6px">
                            <select class="form-control select2" name="loan_id">
                                <?php foreach ($loans as $l): ?>
                                <option value="<?php echo (int) $l->loan_id; ?>"<?php echo (int) $l->loan_id === (int) $loan_id ? ' selected' : ''; ?>><?php echo html_escape($l->loan_code . ' - ' . $l->loan_name); ?> (<?php echo number_format((float) ($l->loan_aprove ?: $l->how_loan)); ?>)<?php if ($l->loan_stat_date): ?> / <?php echo date('d/m/Y', strtotime($l->loan_stat_date)); ?> - <?php echo $l->loan_end_date ? date('d/m/Y', strtotime($l->loan_end_date)) : ''; ?><?php endif; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                        </form>
                        <?php if ($sa_loan && in_array($sa_loan->loan_status, array('withdrawal', 'out', 'done'), true)): ?>
                        <div style="margin-top:12px"><a class="btn btn-success" href="<?php echo base_url('admin/customer_loan_schedule/' . (int) $sa_loan->loan_id); ?>"><i class="fa fa-calendar"></i> <?php echo lang('ui_pd_schedule'); ?></a></div>
                        <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($sa_loan):
                            $sa_paid = (float) @$this->queries->get_total_amount_paid_loan($sa_loan->loan_id)->total_Deposit; ?>
                        <div class="sa-sum">
                            <div><span>Loan Amount</span><b><?php echo number_format((float) $sa_loan->loan_int); ?></b></div>
                            <div><span>Paid Amount</span><b><?php echo number_format($sa_paid); ?></b></div>
                            <div><span>Remain Amount</span><b><?php echo number_format(max(0, (float) $sa_loan->loan_int - $sa_paid)); ?></b></div>
                            <div><span>Phone Number</span><b><?php echo html_escape($customer->phone_no); ?></b></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="card">
                          <div class="body">
                             <div class="pull-right">
                             <a href="<?php echo base_url("admin/print_account_statement/{$customer_id}/{$loan_id}"); ?>" target="_blank" class="btn btn-primary" target="_blank"><i class="icon-printer"></i></a> 
                             </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Deposit</th>
                                        <th>Withdrawal</th>
                                        <th>Balance</th> 
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                
                                      <?php @$loan_desc = $this->queries->get_total_pay_description_acount_statement($loan_id);
                                      //@$remain_balance = $this->queries->get_total_remain_with($customer_loan->loan_id);
                                      //@$total_recovery = $this->queries->get_total_loan_pend($customer_loan->loan_id);
                                      //@$total_penart =   $this->queries->get_total_penart_loan($customer_loan->loan_id);
                                      //@$total_deposit_penart =  $this->queries->get_total_paypenart($customer_loan->loan_id);
                                      //@$end_deposit = $this->queries->get_end_deposit_time($customer_loan->loan_id);
                                       ?>

                                    <?php //print_r($loan_desc); ?>

                                           <?php foreach ($loan_desc as $payisnulls): ?>
                                            <tr>
                                              <td class="c"><?php echo $payisnulls->date_data; ?></td>
                                              <td class="c">  <?php echo $payisnulls->emply; ?>
                                              <?php if ($payisnulls->emply == TRUE) {   
                                               ?>
                                               /
                                           <?php }else{ ?>
                                            <?php } ?>
                                               <?php echo $payisnulls->description; ?>
                                               <?php if($payisnulls->p_method == TRUE){ ?>
                                                /<?php echo $payisnulls->account_name; ?>
                                                <?php }else{ ?> 
                                                     
                                                    <?php } ?>
                                               <?php if ($payisnulls->fee_id == TRUE || $payisnulls->fee_id == '0' ) {
                                              ?>
                                              / <?php echo $payisnulls->fee_desc; ?> <?php echo $payisnulls->fee_percentage; ?> <?php echo $payisnulls->symbol; ?>
                                          <?php }else{ ?>
                                            <?php } ?>
                                            <?php if($payisnulls->p_method == FALSE){ ?>
                                            <?php }else{ ?>
                                               / 
                                               <?php } ?>
                                               <?php //echo @$payisnulls->description; ?>  <?php echo @$payisnulls->loan_name ; ?>
                                         <?php if(@$payisnulls->day == 1){
                                           echo "Daily";
                                    }elseif(@$payisnulls->day == 7){
                                         echo "Weekly";
                                    }elseif (@$payisnulls->day == 30 || @$payisnulls->day == 31 || @$payisnulls->day == 28 || @$payisnulls->day == 29) {
                                        echo "Monthly";
                                     ?> 
                                    <?php } ?><?php //echo $payisnulls->session; ?>  / AC/No. <?php echo @$payisnulls->loan_code; ?>
                                        
                                    </td>

                                              <td>
                                                <?php if($payisnulls->depost == TRUE){ ?>
                                                <?php echo round(@$payisnulls->depost,2); ?>
                                            <?php }elseif($payisnulls->depost == FALSE){ ?>
                                            0.00
                                                <?php } ?>
                                            </td>
                                              <td>
                                                <?php if (@$payisnulls->withdrow == TRUE) {
                                                 ?>
                                                <?php echo round(@$payisnulls->withdrow,2); ?>
                                                <?php }elseif (@$payisnulls->withdrow == FALSE) {
                                                 ?>
                                                 0.00
                                            <?php } ?>
                                            </td>
                                              <td>
                                                <?php if (@$payisnulls->balance == TRUE) {
                                                 ?>
                                                <?php echo round(@$payisnulls->balance,2); ?>
                                                <?php }elseif (@$payisnulls->balance == FALSE) {
                                                 ?>
                                                 0.00
                                                 <?php } ?>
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

 <script>
$(document).ready(function(){

$('#customer').change(function(){
var customer_id = $('#customer').val();
 //alert(customer_id)
if(customer_id != '')
{
$.ajax({
url:"<?php echo base_url(); ?>admin/fetch_data_loanActive",
method:"POST",
data:{customer_id:customer_id},
success:function(data)
{
$('#loan').html(data);
//$('#malipo_name').html('<option value="">select center</option>');
}
});
}
else
{
$('#loan').html('<option value="">Select Active loan</option>');
//$('#malipo_name').html('<option value="">chagua vipimio</option>');
}
});



$('#blanch').change(function(){
 var blanch_id = $('#blanch').val();
 //alert (blanch_id)
 if(blanch_id != '')
 {
  $.ajax({
   url:"<?php echo base_url(); ?>admin/fetch_blanch_account",
   method:"POST",
   data:{blanch_id:blanch_id},
   success:function(data)
   {
    $('#account').html(data);
    //$('#malipo').html('<option value="">chagua malipo</option>');
   }
  });
 }
 else
 {
  //$('#vipimio').html('<option value="">chagua vipimio</option>');
  $('#account').html('<option value="">Select Account</option>');
 }
});


});
</script>



 


 







