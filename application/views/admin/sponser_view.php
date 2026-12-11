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
                            <li class="breadcrumb-item active">Gualantors Information</li>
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

                    <div class="card">
                        <div class="row profile_state">
                            <div class="col-lg-6 col-6">
                                <div class="body">
                                    <!-- <i class="fa fa-thumbs-up"></i> -->
                                          <?php if ($customer->passport == TRUE) {
                                     ?>
                                <div class="profile-image"> <img src="<?php echo base_url().$customer->passport; ?>" class="rounded-circle" alt="customer image" style="width: 130px;height: 130px;">
                                      </div>
                                 <?php }else{ ?>
                                <div class="profile-image"> <img src="<?php echo base_url().'assets/img/male.jpeg'; ?>" class="rounded-circle" alt="customer image" style="width: 130px;height: 130px;">
                                      </div>
                                    <?php } ?>
                                    <small><?php echo $customer->f_name; ?> <?php echo $customer->m_name; ?> <?php echo $customer->l_name; ?></small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-6">
                                <div class="body">
                                    <!-- <i class="fa fa-star"></i> -->
                                   <div class="profile-image"> <img src="<?php echo base_url().'assets/img/sig.jpg'; ?>" class="rounded-circle" alt="Gualantors image" style="width: 130px;height: 130px;">
                                      </div>
                                    <small>Customer Signature</small>
                                </div>
                            </div>
                           
                            
                        </div>
                    </div>
                </div>

                  
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Phone Number</th>
                                            <th>Employee</th>
                                            <th>Branch</th>
                                            <th>District</th>
                                            <th>Ward</th>
                                            <th>Street</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php //foreach ($loan_category as $loan_categorys): ?>
                                        <tr>
                                            <td><?php echo $customer->f_name; ?> <?php echo $customer->m_name; ?> <?php echo $customer->l_name; ?></td>
                                            <td><?php echo $customer->phone_no; ?></td>
                                            <td><?php echo $customer->empl_name; ?></td>
                                            <td><?php echo $customer->blanch_name; ?></td>
                                            <td><?php echo $customer->district; ?></td>
                                            <td><?php echo $customer->ward; ?></td>
                                            <td><?php echo $customer->street; ?></td>
                                        </tr>
                               <?php //endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                <?php if(@$sponser->customer_id == TRUE){ ?>
               
                <div class="col-lg-12">
                    <div class="card">
                          <div class="body">
                            <div class="header">
                              <h2>Guarantors List</h2>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover j-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Phone Number</th>
                                            <th>Relationship</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach($sponsers_data as $sponsers_datas): ?>
                                        <tr>
                                            <td><?php echo $sponsers_datas->sp_name; ?> <?php echo $sponsers_datas->sp_mname; ?> <?php echo $sponsers_datas->sp_lname; ?></td>
                                            <td><?php echo $sponsers_datas->sp_phone_no; ?></td>
                                            <td><?php echo $sponsers_datas->sp_relation; ?></td>
                                            <td><a href="" class="btn btn-sm btn-icon btn-pure btn-primary on-default m-r-5 button-edit"
                                            data-toggle="modal" data-target="#addcontact1<?php echo $sponsers_datas->sp_id; ?>" data-original-title="Edit"><i class="icon-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo lang('ui_sp_remove_one'); ?>"
                                            data-confirm-delete="<?php echo base_url('admin/delete_sponser/' . (int) $sponsers_datas->sp_id); ?>"
                                            data-title="<?php echo html_escape(lang('ui_sp_remove_one') . ': ' . $sponsers_datas->sp_name . ' ' . $sponsers_datas->sp_lname); ?>"
                                            data-text="<?php echo html_escape(lang('ui_sp_del_confirm')); ?>"><i class="fa fa-trash"></i></button>
                                       
                                    </td>
                                </tr>

                <div class="modal fade" id="addcontact1<?php echo $sponsers_datas->sp_id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title" id="defaultModalLabel">Edit Guarantors</h6>
            </div>
     <?php echo form_open("admin/modify_sponser/{$sponsers_datas->sp_id}/{$sponsers_datas->customer_id}"); ?>
            <div class="modal-body">
                <div class="row clearfix">
                             <div class="col-lg-4 col-6">
                          <span>First Name:</span>
                            <input type="text" class="form-control" id="sp_name" value="<?php echo $sponsers_datas->sp_name ?>" placeholder="First name" name="sp_name" autocomplete="off">
                        </div>
                               <div class="col-lg-4 col-6">
                              <span>Middle name:</span>
                                <input type="text" class="form-control" id="sp_mname" value="<?php echo $sponsers_datas->sp_mname ?>" placeholder="Enter Middle name" name="sp_mname" autocomplete="off">
                            </div>
                                 <div class="col-lg-4 col-6">
                      <span>Last name:</span>
                        <input type="text" class="form-control" value="<?php echo $sponsers_datas->sp_lname ?>" id="sp_lname" placeholder="Enter Last name" name="sp_lname" autocomplete="off">
                    </div>
                    <div class="col-lg-6 col-6">
                      <span>Phone number:</span>  
                        <input type="number" class="form-control" value="<?php echo $sponsers_datas->sp_phone_no ?>" id="sp_phone_no" placeholder="Enter Phone number" name="sp_phone_no" autocomplete="off">
                    </div>
                   
                     <div class="col-lg-6 col-12">
                      <span>Reationship with Customer:</span>  
                        <input type="text" class="form-control" id="sp_relation" value="<?php echo $sponsers_datas->sp_relation ?>" placeholder="Enter Reationship With Customer" name="sp_relation" autocomplete="off">
                    </div>
                               
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">CLOSE</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

                               <?php endforeach; ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
                <?php }else{
                 ?>

                 <?php } ?>


                <?php $sf_count = is_array($sponsers_data) ? count($sponsers_data) : 0;
                      $sf_open = $sf_count === 0 || $this->input->get('add_sponsor'); ?>
                <?php if ($sf_count > 0): ?>
                <div class="col-md-12">
                    <div class="card"><div class="body" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                        <p style="margin:0;"><?php echo lang('ui_sp_review_hint'); ?></p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <button type="button" class="btn btn-info" id="sfAddAnother" onclick="var w=document.getElementById('sf-add-wrap');w.style.display='';w.scrollIntoView({behavior:'smooth'});document.getElementById('sp_name').focus();">+ <?php echo lang('ui_sp_add_another'); ?></button>
                            <a href="<?php echo base_url('admin/loan_applicationForm/' . $customer->customer_id); ?>" class="btn btn-success"><?php echo lang('ui_sp_continue'); ?> &rarr;</a>
                        </div>
                    </div></div>
                </div>
                <?php endif; ?>
                                <div class="col-md-12" id="sf-add-wrap"<?php echo $sf_open ? '' : ' style="display:none"'; ?>>
                    <div class="card">
                        <div class="header">
                            <?php if ($sf_count > 0): ?><h2><?php echo lang('ui_sp_register_another'); ?></h2><?php else: ?><h2>Guarantors Information</h2><?php endif; ?>
                        </div>
                        <div class="body">
            <?php echo form_open("admin/create_sponser/{$customer->customer_id}"); ?>
                            <div class="row">

    <div class="col-lg-4 col-6">
      <span>First Name:</span>
        <input type="text" class="form-control" id="sp_name" placeholder="First name" name="sp_name" autocomplete="off">
    </div>

    <div class="col-lg-4 col-6">
      <span>Middle name:</span>
        <input type="text" class="form-control" id="sp_mname" placeholder="Enter Middle name" name="sp_mname" autocomplete="off">
    </div>

    <input type="hidden" name="customer_id"  id="customer_id" value="<?php echo $customer->customer_id; ?>">
    <input type="hidden" name="comp_id" id="comp_id" value="<?php echo $customer->comp_id; ?>">

    <div class="col-lg-4 col-6">
      <span>Last name:</span>
        <input type="text" class="form-control" id="sp_lname" placeholder="Enter Last name" name="sp_lname" autocomplete="off">
    </div>
    <div class="col-lg-6 col-6">
      <span>Phone number:</span>  
        <input <?php echo tz_phone_attrs(); ?> class="form-control" id="sp_phone_no" placeholder="<?php echo lang('ui_phone_ph'); ?>" name="sp_phone_no" autocomplete="off">
    </div>
   
     <div class="col-lg-6 col-12">
      <span>Reationship with Customer:</span>  
        <input type="text" class="form-control" id="sp_relation" placeholder="Enter Reationship With Customer" name="sp_relation" autocomplete="off">
    </div>
      </div>
    </div>
    <br>

    <div class="text-center">
    <button type="submit" class="btn btn-primary"><i class="icon-drawer">Save</i></button>
    <button type="submit" name="add_another" value="1" class="btn btn-outline-primary"><?php echo lang('ui_sp_save_add_another'); ?></button>
 
     <?php if (@$data_loan_desc->loan_status == 'open' || @$data_loan_desc->loan_status == 'reject' || @$data_loan_desc->loan_status == 'out' || @$data_loan_desc->loan_status == 'withdrawal') {
     ?>
<a href="<?php echo base_url("admin/loan_applicationForm/{$customer->customer_id}"); ?>" class="btn btn-primary">Next</a>
 <?php }else{ ?>
    <a href="<?php echo base_url("admin/loan_applicationForm/{$customer->customer_id}"); ?>" class="btn btn-primary">Next</a>
    <?php } ?>
    </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>
                </div> 

        
                  
                    
                </div>
            </div>
        </div>
   



<?php include('incs/footer.php'); ?>
<?php include(APPPATH . 'views/admin/incs/confirm_delete_modal.php'); ?>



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