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
                            
                            <li class="breadcrumb-item active">Loan</li>
                            <li class="breadcrumb-item active">View Loan Customer Information</li>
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

            <div class="row clearfix">
                <div class="col-lg-12 col-md-12">

<?php
// Customer + guarantor cards. A customer can have several guarantors: the
// first is shown in full, the others are listed by name under it.
$vc_photo = !empty($customer->passport) ? base_url($customer->passport) : base_url('assets/img/male.jpeg');
$vc_name = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
$vc_loans = is_array($loan_history) ? count($loan_history) : 0;
$vc_new = $vc_loans <= 1;
$vc_sps = is_array($sponser_detail) ? array_values($sponser_detail) : array();
$vc_sp = $vc_sps ? $vc_sps[0] : null;
$vc_docs = array();
if (!empty($customer->id_letter_file)) { $vc_docs[] = array($customer->id_letter_file, lang('ui_id_letter')); }
if (!empty($customer->id_card_file)) { $vc_docs[] = array($customer->id_card_file, lang('ui_id_card')); }
?>
<style>
.vc-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-top: 4px solid #10b981; border-radius: 14px; padding: 24px 20px 18px; height: 100%; box-shadow: 0 4px 14px rgba(0,0,0,.05); }
.vc-card.sp { border-top-color: #f97316; background: linear-gradient(180deg, rgba(249,115,22,.07), var(--surface, #fff) 45%); }
.vc-card.cu { background: linear-gradient(180deg, rgba(16,185,129,.07), var(--surface, #fff) 45%); }
.vc-photo { width: 130px; height: 130px; margin: 0 auto 14px; border-radius: 50%; border: 4px solid #10b981; padding: 3px; background: var(--surface, #fff); }
.vc-card.sp .vc-photo { border-color: #f97316; }
.vc-photo img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; max-width: none; }
.vc-name { text-align: center; font-weight: 800; font-size: 1.45rem; text-transform: uppercase; color: #059669; margin: 0 0 6px; line-height: 1.25; }
.vc-card.sp .vc-name { color: #ea580c; }
.vc-phone { text-align: center; color: var(--text-2, #4b5563); margin-bottom: 18px; }
.vc-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid var(--border, #e5e7eb); color: var(--text-2, #4b5563); }
.vc-row b { color: var(--text, #111827); text-align: right; }
.vc-pill { background: #10b981; color: #fff; border-radius: 999px; padding: 3px 12px; font-size: .8rem; font-weight: 600; }
.vc-pill.old { background: #0891b2; }
.vc-docs { margin-top: 14px; }
.vc-docs h6 { font-weight: 800; color: var(--text, #111827); margin-bottom: 8px; }
.vc-docs a { display: block; padding: 3px 0; color: var(--primary, #0891b2); }
.vc-docs .none { color: var(--muted, #9ca3af); font-size: .9rem; }
.vc-more { margin-top: 14px; border-top: 1px dashed var(--border, #e5e7eb); padding-top: 12px; }
.vc-more h6 { font-weight: 800; color: var(--text, #111827); margin-bottom: 8px; }
.vc-more div { display: flex; justify-content: space-between; gap: 10px; padding: 4px 0; color: var(--text-2, #4b5563); }
.vc-more div b { color: var(--text, #111827); text-transform: uppercase; }
</style>
                    <div class="row clearfix" style="margin-bottom:20px;justify-content:space-between;">
                        <div class="col-xl-5 col-lg-6 col-md-6 col-12 mb-3">
                            <div class="vc-card cu">
                                <div class="vc-photo"><img src="<?php echo $vc_photo; ?>" alt=""></div>
                                <h3 class="vc-name"><?php echo html_escape($vc_name); ?></h3>
                                <div class="vc-phone"><?php echo html_escape($customer->phone_no); ?></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_status'); ?></span><span class="vc-pill<?php echo $vc_new ? '' : ' old'; ?>"><?php echo lang($vc_new ? 'ui_vc_new' : 'ui_vc_returning'); ?></span></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_member_since'); ?></span><b><?php echo html_escape($customer->reg_date); ?></b></div>
                                <?php if (!empty($customer->ward) || !empty($customer->street)): ?>
                                <div class="vc-row"><span><?php echo lang('ui_vc_address'); ?></span><b><?php echo html_escape(trim($customer->ward . ', ' . $customer->street, ', ')); ?></b></div>
                                <?php endif; ?>
                                <div class="vc-docs">
                                    <h6>&#128206; <?php echo lang('ui_vc_cu_docs'); ?>:</h6>
                                    <?php foreach ($vc_docs as $d): ?>
                                    <a href="<?php echo base_url($d[0]); ?>" target="_blank" rel="noopener">&#128196; <?php echo html_escape($d[1]); ?></a>
                                    <?php endforeach; ?>
                                    <?php if (!$vc_docs): ?><span class="none"><?php echo lang('ui_vc_no_docs'); ?></span><?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-6 col-md-6 col-12 mb-3">
                            <div class="vc-card sp">
                                <?php if ($vc_sp): ?>
                                <div class="vc-photo"><img src="<?php echo !empty($vc_sp->sp_passport) ? base_url($vc_sp->sp_passport) : base_url('assets/img/male.jpeg'); ?>" alt=""></div>
                                <h3 class="vc-name"><?php echo html_escape(trim($vc_sp->sp_name . ' ' . $vc_sp->sp_mname . ' ' . $vc_sp->sp_lname)); ?></h3>
                                <div class="vc-phone"><?php echo html_escape($vc_sp->sp_phone_no); ?></div>
                                <div class="vc-row"><span><?php echo lang('ui_cp_relation'); ?></span><b><?php echo html_escape($vc_sp->sp_relation); ?></b></div>
                                <div class="vc-row"><span><?php echo lang('ui_vc_business'); ?></span><b><?php echo html_escape($vc_sp->sp_bussines_area); ?></b></div>
                                <div class="vc-docs">
                                    <h6>&#128206; <?php echo lang('ui_vc_sp_docs'); ?>:</h6>
                                    <?php if (!empty($vc_sp->sp_id_letter)): ?><a href="<?php echo base_url($vc_sp->sp_id_letter); ?>" target="_blank" rel="noopener">&#128196; <?php echo lang('ui_id_letter'); ?></a><?php endif; ?>
                                    <?php if (!empty($vc_sp->sp_id_card)): ?><a href="<?php echo base_url($vc_sp->sp_id_card); ?>" target="_blank" rel="noopener">&#128196; <?php echo lang('ui_id_card'); ?></a><?php endif; ?>
                                    <?php if (empty($vc_sp->sp_id_letter) && empty($vc_sp->sp_id_card)): ?><span class="none"><?php echo lang('ui_vc_no_docs'); ?></span><?php endif; ?>
                                </div>
                                <?php if (count($vc_sps) > 1): ?>
                                <div class="vc-more">
                                    <h6><?php echo lang('ui_vc_other_sps'); ?>:</h6>
                                    <?php foreach (array_slice($vc_sps, 1) as $o): ?>
                                    <div><b><?php echo html_escape(trim($o->sp_name . ' ' . $o->sp_mname . ' ' . $o->sp_lname)); ?></b><span><?php echo html_escape($o->sp_phone_no); ?></span></div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <div class="vc-photo"><img src="<?php echo base_url('assets/img/male.jpeg'); ?>" alt=""></div>
                                <div class="vc-phone"><?php echo lang('ui_cp_no_guarantors'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

           
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="header">
                              <h2>Collateral</h2>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            
                                    <th>S/No.</th>
                                    <th>Collateral Name</th>
                                    <th>Collateral Condition</th>
                                    <th>Collateral Current Value</th>

                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach ($collateral as $collaterals): ?>
                                        <tr>
                                            <td><?php echo $no++; ?>.</td>
                                            <td><?php echo $collaterals->description; ?> </td>
                                            <td><?php echo $collaterals->co_condition; ?></td>
                                            <td><?php echo number_format($collaterals->value); ?></td>
                                           
                                          </tr>
                                    <?php endforeach; ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
               
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="header">
                              <h2>HISTORIA YA MIKOPO </h2>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            
                                    <th>S/No.</th>
                                    <th>Loan Product</th>
                                    <th>Principal</th>
                                    <th>Principal + Interest</th>
                                    <th>Duration type</th>
                                    <!-- <th>Penalt Paid</th> -->
                                    <th>Disbured Date</th>
                                    <th>End Date</th>
                                    <th>Last Payment</th>
                                    <th>Credit Score</th>
                                   
                                        </tr>
                                   
                                   
                                    <tbody>
                                    <?php $no = 1; ?>
<?php if (empty($loan_history)): ?>
    <tr>
        <td colspan="5">hana mkopo kwenye system</td>
    </tr>
<?php else: ?>
    <?php foreach ($loan_history as $history): ?>
        <tr>
            <td><?php echo $no++; ?>.</td>
            <td><?php echo strtoupper($history->loan_name); ?></td>
            <td><?php echo number_format($history->loan_aprove); ?></td>
            <td><?php echo number_format($history->loan_int); ?></td>

            <td>
    <?php 
    if ($history->day == 1) {
        echo "Siku ({$history->session})";
    } elseif ($history->day == 7) {
        echo "Wiki ({$history->session})";
    } elseif ($history->day == 30 || $history->day == 31 || $history->day == 29 || $history->day == 28) {
        echo "Miezi ({$history->session})"; 
    }
    ?>
</td>

    <!-- </?php 
    if (empty($history->receve_amount)) {
        echo "<span class='badge badge-danger'>Ilisamehewa</span>"; // Badge with red color for "Not Paid"
    } else {
        echo number_format($history->receve_amount); // Format the amount with commas for readability
    }
    ?> -->




            <td><?php echo $history->loan_stat_date; ?> </td>
           <td><?php echo substr($history->loan_end_date, 0,10); ?></td> 
           <td><?= $history->depost_day ?></td>

           <td>
    <?php 
    $loan_end_date = strtotime(substr($history->loan_end_date, 0, 10)); // Convert to timestamp
    $depost_day = strtotime($history->depost_day); // Convert to timestamp
    $status = "Dabo";
    $badge_class = "light"; // Default gray
    $button_class = "btn-success"; // Default button
    $text_color = "text-black"; // Set font color to black
 
   $url = base_url("admin/view_customer_statemnt/{$history->loan_id}"); 

 // Set URL

    if ($depost_day == $loan_end_date) {
        $status = "Imetimia vizuri"; // Achieved
        $badge_class = "light"; 
        $button_class = "btn-success"; // Green button
    } elseif ($depost_day > $loan_end_date && ($depost_day - $loan_end_date) <= (15 * 86400)) {
        $status = "Inaridhisha kiasi"; // Satisfactory
        $badge_class = "light"; 
        $button_class = "btn-warning"; // Yellow button
    } elseif ($depost_day > $loan_end_date && ($depost_day - $loan_end_date) > (15 * 86400)) {
        $status = "umecheleweshwa"; // Requires Improvement
        $badge_class = "light"; 
        $button_class = "btn-danger"; // Red button
    }

    echo "<a href='$url' class='btn $button_class $text_color'>
            <i class='icon-eye'></i> Loan Score <span class='badge badge-$badge_class $text_color'>$status</span>
          </a>";
    ?>
</td>





       
        </tr>
    <?php endforeach; ?>
<?php endif; ?>



                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                                <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2>Applied Loan Application Form</h2>
                        </div>
                        <div class="body">
            <?php echo form_open("admin/aprove_loan/{$loan_form->loan_id}"); ?>
                            <div class="row">

    <div class="col-lg-4 form-group-sub">
        <label class="form-control-label"><b>Loan category</b></label>
    <input type="text" name="" placeholder="Loan Amount Applied" autocomplete="off" value="<?php echo $loan_form->loan_name; ?> <?php echo $loan_form->loan_price; ?> - <?php echo $loan_form->loan_perday; ?>" readonly class="form-control input-sm">
    </div>

    <div class="col-lg-4 form-group-sub">
        <label class="form-control-label"><b>Branch</b></label>
         <input type="text" name="" placeholder="Loan Amount Applied" autocomplete="off" value="<?php echo $loan_form->blanch_name; ?>" readonly class="form-control input-sm">
    </div>
    <div class="col-lg-4 form-group-sub">
        <label  class="form-control-label"><b>Loan Amount Applied</b></label>
         <input type="text" name="" placeholder="Loan Amount Applied" autocomplete="off" value="<?php echo number_format($loan_form->how_loan); ?>" readonly class="form-control input-sm">
    </div>

    <div class="col-lg-4 form-group-sub">
    <label  class="form-control-label"><b style="color:green;">Approved Loan</b></label>
     <input type="number" name="how_loan" placeholder="Approved Loan" autocomplete="off" value="<?php echo $loan_form->how_loan; ?>"  class="form-control input-sm" style="color: green;border-color: green;">
</div>

<div class="col-lg-4 form-group-sub">
    <label class="form-control-label"><b style="color:red;">Charge Loan Penalty?</b></label>
    <select type="text" name="penat_status" class="form-control input-sm" required style="color: red; border-color: red;">
        <option value="YES">YES</option>
        <option value="NO">NO</option>
    </select>
</div>




    <div class="col-lg-4 form-group-sub">
        <label  class="form-control-label"><b>Restoration Type</b></label>
       <textarea type="text" readonly class="form-control" style="height: 40px;"><?php if($loan_form->day == 1){
         echo "Daily";
     ?>
<?php }elseif($loan_form->day == 7){
        echo "Weekly";
?>
<?php } elseif($loan_form->day == 30 || $loan_form->day == 31 || $loan_form->day == 28 || $loan_form->day == 29){
   echo "Monthly";
?>
<?php } ?></textarea>
    </div>

    <div class="col-lg-6 form-group-sub">
            <label  class="form-control-label"><b>Restoration Time</b></label>
    <input type="number" name="" placeholder="Restoration sessions" autocomplete="off" value="<?php echo $loan_form->session ?>" readonly class="form-control input-sm" >
        </div>

        <div class="col-lg-6 form-group-sub">
        <label  class="form-control-label"><b>Purpose of Loan</b></label>
<input type="text" name="" readonly autocomplete="off"  class="form-control input-sm" value="<?php echo $loan_form->reason; ?>">
    </div> 

    
    
    
   
    
      </div>
    </div>
    <br>

    <div class="text-center">
    <button type="submit" class="btn btn-primary"><i class="icon-drawer">Approve</i></button>

 
    <a href="<?php echo base_url("admin/reject_loan/{$loan_form->loan_id}"); ?>" class="btn btn-danger">Reject</a>
     <a href="<?php echo base_url("admin/loan_pending"); ?>" class="btn btn-primary">Back</a>
    </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>
                </div> 

                </div>
            </div>
        </div>
   



<?php include('incs/footer.php'); ?>



<script>
    function getDate(data){
  let now = new Date();
  let bod = (new Date(data));

  let age = now.getFullYear() - bod.getFullYear();
   let _age = document.querySelector("#age");
   _age.value = age;
 //alert(age)
}
</script>


<script>
$(document).ready(function(){
$('#blanch').change(function(){
var blanch_id = $('#blanch').val();
//alert(blanch_id)
if(blanch_id != ''){

$.ajax({
url:"<?php echo base_url(); ?>admin/fetch_employee_blanch",
method:"POST",
data:{blanch_id:blanch_id},
success:function(data)
{
$('#empl').html(data);
//$('#district').html('<option value="">All</option>');
}
});
}
else
{
$('#empl').html('<option value="">Select Employee</option>');
//$('#district').html('<option value="">All</option>');
}
});



// $('#customer').change(function(){
// var customer_id = $('#customer').val();
//  //alert(customer_id)
// if(customer_id != '')
// {
// $.ajax({
// url:"<?php echo base_url(); ?>admin/fetch_data_vipimioData",
// method:"POST",
// data:{customer_id:customer_id},
// success:function(data)
// {
// $('#loan').html(data);
// //$('#malipo_name').html('<option value="">select center</option>');
// }
// });
// }
// else
// {
// $('#loan').html('<option value="">Select Active loan</option>');
// //$('#malipo_name').html('<option value="">chagua vipimio</option>');
// }
// });

// $('#social').change(function(){
//  var district_id = $('#social').val();
//  if(district_id != '')
//  {
//   $.ajax({
//    url:"<?php echo base_url(); ?>user/fetch_data_malipo",
//    method:"POST",
//    data:{district_id:district_id},
//    success:function(data)
//    {
//     $('#malipo_name').html(data);
//     //$('#malipo').html('<option value="">chagua malipo</option>');
//    }
//   });
//  }
//  else
//  {
//   //$('#vipimio').html('<option value="">chagua vipimio</option>');
//   $('#malipo_name').html('<option value="">chagua vipimio</option>');
//  }
// });


});
</script>