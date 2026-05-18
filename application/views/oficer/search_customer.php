<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

<style type="text/css">
    .sponsor-preview {
        overflow: hidden;
        width: 160px;
        height: 160px;
        margin: 10px;
        border: 1px solid #ddd;
    }
</style>

    <div id="main-content" class="profilepage_2 blog-page">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i class="icon-home"></i></a></li>
                            
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("applyloan_menu") ?></li>
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("guarantorsinfo_menu"); ?></li>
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
                                     <div class="profile-image"> <img src="<?php echo base_url().'assets/img/male.jpeg'; ?>" class="rounded-circle" alt="customer image" style="width: 135px;height: 135px;">
                                      </div>
                                    <small><?php echo $customer->f_name; ?> <?php echo $customer->m_name; ?> <?php echo $customer->l_name; ?></small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-6">
                                <div class="body">
                                    <!-- <i class="fa fa-star"></i> -->
                                   <div class="profile-image"> <img src="<?php echo base_url().'assets/img/sig.jpg'; ?>" class="rounded-circle" alt="Gualantors image" style="width: 135px;height: 135px;">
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
                                            <th><?php echo $this->lang->line("full_name_menu"); ?></th>
                                            <th><?php echo $this->lang->line("phone_number_menu") ?></th>
                                            <th><?php echo $this->lang->line("employee_menu") ?></th>
                                            <th><?php echo $this->lang->line("employee_menu") ?></th>
                                            <th><?php echo $this->lang->line("district_menu") ?></th>
                                            <th><?php echo $this->lang->line("ward_menu") ?></th>
                                            <th><?php echo $this->lang->line("street_menu") ?></th>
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
                                <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $this->lang->line("guarantorsinfo_menu"); ?></h2>
                        </div>
                        <div class="body">

                        <?php
                            $sp_name = !empty($sponser->sp_name) ? $sponser->sp_name : '';
                            $sp_mname = !empty($sponser->sp_mname) ? $sponser->sp_mname : '';
                            $sp_lname = !empty($sponser->sp_lname) ? $sponser->sp_lname : '';
                            $sp_phone_no = !empty($sponser->sp_phone_no) ? $sponser->sp_phone_no : '';
                            $sp_relation = !empty($sponser->sp_relation) ? $sponser->sp_relation : '';
                            $sp_passport = !empty($sponser->sp_passport) ? $sponser->sp_passport : '';
                        ?>
            <?php echo form_open_multipart("oficer/create_sponser/{$customer->customer_id}", array('id' => 'sponsor-create-form')); ?>
                            <div class="row">

    <div class="col-lg-4 col-6">
      <span><?php echo $this->lang->line("first_name_menu"); ?>:</span>
                <input type="text" class="form-control" id="sp_name" placeholder="<?php echo $this->lang->line("first_name_menu"); ?>" name="sp_name" value="<?php echo $sp_name; ?>" autocomplete="off">
    </div>

    <div class="col-lg-4 col-6">
      <span><?php echo $this->lang->line("midle_name_menu"); ?>:</span>
                <input type="text" class="form-control" id="sp_mname" placeholder="<?php echo $this->lang->line("midle_name_menu"); ?>" name="sp_mname" value="<?php echo $sp_mname; ?>" autocomplete="off">
    </div>

    <input type="hidden" name="customer_id"  id="customer_id" value="<?php echo $customer->customer_id; ?>">
    <input type="hidden" name="comp_id" id="comp_id" value="<?php echo $customer->comp_id; ?>">

    <div class="col-lg-4 col-6">
      <span><?php echo $this->lang->line("last_name_menu"); ?>:</span>
                <input type="text" class="form-control" id="sp_lname" placeholder="<?php echo $this->lang->line("last_name_menu"); ?>" name="sp_lname" value="<?php echo $sp_lname; ?>" autocomplete="off">
    </div>
    <div class="col-lg-6 col-6">
      <span><?php echo $this->lang->line("phone_number_menu") ?>:</span>  
                <input type="number" class="form-control" id="sp_phone_no" placeholder="<?php echo $this->lang->line("phone_number_menu") ?>" name="sp_phone_no" value="<?php echo $sp_phone_no; ?>" autocomplete="off">
    </div>
   
     <div class="col-lg-6 col-12">
      <span><?php echo $this->lang->line("relationship") ?></span>  
                <input type="text" class="form-control" id="sp_relation" placeholder="<?php echo $this->lang->line("relationship") ?>" name="sp_relation" value="<?php echo $sp_relation; ?>" autocomplete="off">
    </div>

                <div class="col-lg-12 col-12">
                        <span>Sponsor Passport Photo</span>
                                                <input type="file" class="form-control sponsor-image" name="sp_passport" accept="image/*" <?php echo empty($sp_passport) ? 'required' : ''; ?>>
                        <input type="hidden" name="sp_passport_cropped" id="sp_passport_cropped">
                                                <?php if (!empty($sp_passport)) { ?>
                                                    <img src="<?php echo base_url().$sp_passport; ?>" class="img-thumbnail" style="margin-top:8px;width:90px;height:90px;" alt="Sponsor passport">
                                                <?php } ?>
                                                <small class="text-muted">After selecting image, cropper will open and submit after crop.</small>
                </div>
      </div>
    </div>
    <br>

    <div class="text-center">
    <button type="submit" class="btn btn-primary"><i class="icon-drawer"><?php echo !empty($sponser->customer_id) ? $this->lang->line("update_menu") : $this->lang->line("save_menu"); ?></i></button>
    </div>
                            
                            <?php echo form_close();  ?>
                                                        <div class="modal fade" id="sponsorCropModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Crop Sponsor Passport</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-6">
                                                                                <img id="sponsor-crop-image" style="max-width: 100%;">
                                                                            </div>
                                                                            <div class="col-md-6 col-6">
                                                                                <div class="sponsor-preview"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-primary" id="crop-sponsor-passport">Crop and Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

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
    (function(){
        var cropModal = $('#sponsorCropModal');
        var image = document.getElementById('sponsor-crop-image');
        var form = document.getElementById('sponsor-create-form');
        var cropper = null;
        var activeForm = null;
        var activeHiddenField = null;

        if (!image) {
            return;
        }

        $('body').on('change', '.sponsor-image', function(e){
            var files = e.target.files;
            if (!files || !files.length) {
                return;
            }

            var file = files[0];
            if (file.type.indexOf('image/') !== 0) {
                alert('Please select an image file');
                e.target.value = '';
                return;
            }

            activeForm = $(this).closest('form')[0];
            if (!activeForm) {
                return;
            }

            activeHiddenField = activeForm.querySelector('input[name="sp_passport_cropped"]');
            if (!activeHiddenField) {
                activeHiddenField = document.createElement('input');
                activeHiddenField.type = 'hidden';
                activeHiddenField.name = 'sp_passport_cropped';
                activeForm.appendChild(activeHiddenField);
            }

            image.src = URL.createObjectURL(file);
            cropModal.modal('show');
        });

        cropModal.on('shown.bs.modal', function(){
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 3,
                preview: '.sponsor-preview'
            });
        }).on('hidden.bs.modal', function(){
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        $('#crop-sponsor-passport').on('click', function(){
            if (!cropper || !activeForm || !activeHiddenField) {
                return;
            }

            var canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300
            });

            activeHiddenField.value = canvas.toDataURL('image/png');
            cropModal.modal('hide');
            activeForm.submit();
        });
    })();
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