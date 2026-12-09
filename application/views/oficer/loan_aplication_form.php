<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
// Value the old "Yes" option of "Je, Mkopo Unakatwa Kutoka kwa Ada ya Mkopo?" sent
// (GENERAL fees -> YES, per loan product -> NO, both labelled "Ndiyo").
$ui_fee_cat = isset($loan_fee_category->fee_category) ? $loan_fee_category->fee_category : '';
$ui_fee_yes = $ui_fee_cat === 'LOAN PRODUCT' ? 'NO' : 'YES';
?>




    <div id="main-content" class="profilepage_2 blog-page">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url("oficer/index"); ?>"><i class="icon-home"></i></a></li>
                            
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("applyloan_menu") ?></li>
                            <li class="breadcrumb-item active"><?php echo $this->lang->line("loan_form_menu"); ?></li>
                        </ul>
                    </div>            
                 <?php 
$customer_loan = $this->queries->get_loan_customer_old($customer_id);
@$total_penart = $this->queries->get_total_penart_data($customer_loan->loan_id);
$total_penart = @$total_penart->Total_Penart;
@$paid_penart = $this->queries->get_total_penart_paid_loan($customer_loan->loan_id);
$paid = @$paid_penart->total_PaidPenart;

@$msamaha = $this->queries->get_penart_check($customer_loan->loan_id);

// echo "<pre>";
// print_r($paid);
    
 ?>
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
                     <?php if ($das = $this->session->flashdata('mass')): ?> 
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <div class="alert alert-dismisible alert-danger"> <a href="" class="close">&times;</a> 
                                    <?php echo $das;?> </div> 
                            </div> 
                        </div> 
                    <?php endif; ?>

            <div class="row clearfix">

                   <?php if (@$loan_option->loan_status == 'done') {
               ?>

                   <?php if ($total_penart <= $paid || $msamaha == TRUE) {
                    ?>

                    <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $this->lang->line("loan_form_menu"); ?></h2>
                        </div>
                        <div class="body">
            <?php echo form_open("oficer/create_loanapplication/{$customer->customer_id}"); ?>
                  <div class="row">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_category_menu") ?>:</span>
                                      <select type="number" name="category_id" class="form-control select2" required>
                                        <option value=""><?php echo $this->lang->line("loan_category_menu") ?></option>
                                        <?php foreach ($loan_category as $loan_categorys): ?>
                                        <option value="<?php echo $loan_categorys->category_id; ?>"><?php echo $loan_categorys->loan_name; ?> / <?php echo $loan_categorys->loan_price; ?> - <?php echo $loan_categorys->loan_perday; ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>

                                    
                                  <!--   <div class="col-lg-3 form-group-sub">
                                        <label class="form-control-label">*Group:</label>
                                        <select type="number" name="group_id" class="form-control select2">
                                            <option value="">Select Group</option>
                                            <?php //foreach ($group as $groups): ?>
                                            <option value="<?php //echo $groups->group_id; ?>"><?php //echo $groups->group_name; ?></option>
                                            <?php //endforeach; ?>
                                        </select>
                                    </div> -->
                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("employee_menu"); ?>:</span>
                                        <!-- Always the logged-in officer (enforced again in the controller). -->
                                        <input type="text" class="form-control" value="<?php echo html_escape($empl_data->empl_name); ?>" readonly>
                                        <input type="hidden" name="empl_id" value="<?php echo (int) $empl_data->empl_id; ?>">
                                    </div>

                                    <input type="hidden" name="comp_id" value="<?php echo $empl_data->comp_id; ?>">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer->customer_id; ?>">
                                    <input type="hidden" name="blanch_id" value="<?php echo $customer->blanch_id; ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_amount_appy_menu"); ?>:</span>
                                        <input type="text" inputmode="numeric" data-money name="how_loan" placeholder="Loan Amount Applied" autocomplete="off" class="form-control input-sm" required>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_duration_menu") ?>:</span>
                                    <select type="number" name="day" class="form-control" required class="form-control input-sm">
                                    <option value=""><?php echo $this->lang->line("loan_duration_menu") ?></option>
                                    <option value="1"><?php echo $this->lang->line("daily_menu"); ?></option>
                                    <option value="7"><?php echo $this->lang->line("weekly_menu") ?></option>
                                    <?php 
                                    $month = date("m");
                                     $year = date("Y");
                                     $d = cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                     ?>
                                    <option value="<?php echo $d; ?>"><?php echo $this->lang->line("monthly_menu"); ?></option>
                                    
                                </select>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("number_repayment_menu"); ?>:</span>
                                <input type="number" name="session" placeholder="Enter Number of Repayments" autocomplete="off" class="form-control input-sm" required>
                                    </div>
                                 
                                 <div class="col-lg-3 form-group-sub">
                                        <span><b><?php echo $this->lang->line("interst_formular_menu"); ?>:</b></span>
                                        <select type="number" name="rate" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line("interst_formular_select_menu"); ?></option>
                                            <?php foreach ($formular as $formulars): ?> 
                                            <option value="<?php echo $formulars->formular_name; ?>"><?php if ($formulars->formular_name == 'SIMPLE') {
                                                 ?>
                                                 SIMPLE FORMULAR
                                                <?php }elseif($formulars->formular_name == 'FLAT RATE'){ ?>
                                                 FLAT RATE FORMULAR
                                                    <?php }elseif ($formulars->formular_name == 'REDUCING') {
                                                     ?>
                                                     REDUCING FORMULAR
                                                     <?php } ?>
                                                        
                                                     </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- "Is the loan fee deducted from the loan?" is always YES: hidden. -->
                                    <input type="hidden" name="fee_status" value="<?php echo html_escape($ui_fee_yes); ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("reason_loan_menu"); ?>:</span>
                                   <input type="text" name="reason" autocomplete="off"  class="form-control input-sm" placeholder="<?php echo $this->lang->line("reason_loan_menu"); ?>" required>
                                    </div> 
                              </div>
                           </div>
                               <br>

                        <div class="text-center">
                        <button type="submit" class="btn btn-primary"><i class="icon-drawer"><?php echo $this->lang->line("next_menu"); ?></i></button>
                        </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>

                <?php }else{ ?>
                    
                     <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <div class="text-center">
                            <h2>
                                <div class="alert alert-dismisible alert-danger">
                                  Ndugu, <b><?php echo $customer_loan->f_name; ?> <?php echo $customer_loan->m_name; ?> <?php echo $customer_loan->l_name; ?></b> Jumla ya Faini Unadaiwa <b>(<?php echo number_format($total_penart - $paid); ?>)</b> Tafadhari lipa Deni Ili uendelee Kufurahia Huduma Ahsante</div></a>
                                  <a href="<?php echo base_url("oficer/loan_application"); ?>" class="btn btn-primary"><?php echo $this->lang->line("back_menu"); ?></a>
                              </h2>
                            </div>
                        </div>
                        <div class="body">
                       <div class="row">
                       </div>
                           </div>
                        <br>     
                    </div>
                    </div>
                    <?php } ?>


                <?php }elseif (@$loan_option == FALSE) {
                 ?>

                      <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $this->lang->line("loan_form_menu"); ?></h2>
                        </div>
                        <div class="body">
            <?php echo form_open("oficer/create_loanapplication/{$customer->customer_id}"); ?>
            <div class="row">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_category_menu"); ?>:</span>
                                      <select type="number" name="category_id" class="form-control select2" required>
                                        <option value=""><?php echo $this->lang->line("select_menu"); ?></option>
                                        <?php foreach ($loan_category as $loan_categorys): ?>
                                        <option value="<?php echo $loan_categorys->category_id; ?>"><?php echo $loan_categorys->loan_name; ?> / <?php echo $loan_categorys->loan_price; ?> - <?php echo $loan_categorys->loan_perday; ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>

                                    
                                  <!--   <div class="col-lg-3 form-group-sub">
                                        <label class="form-control-label">*Group:</label>
                                        <select type="number" name="group_id" class="form-control select2">
                                            <option value="">Select Group</option>
                                            <?php //foreach ($group as $groups): ?>
                                            <option value="<?php //echo $groups->group_id; ?>"><?php //echo $groups->group_name; ?></option>
                                            <?php //endforeach; ?>
                                        </select>
                                    </div> -->
                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("employee_menu"); ?>:</span>
                                        <!-- Always the logged-in officer (enforced again in the controller). -->
                                        <input type="text" class="form-control" value="<?php echo html_escape($empl_data->empl_name); ?>" readonly>
                                        <input type="hidden" name="empl_id" value="<?php echo (int) $empl_data->empl_id; ?>">
                                    </div>

                                    <input type="hidden" name="comp_id" value="<?php echo $empl_data->comp_id; ?>">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer->customer_id; ?>">
                                    <input type="hidden" name="blanch_id" value="<?php echo $customer->blanch_id; ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_amount_appy_menu"); ?>:</span>
                                        <input type="text" inputmode="numeric" data-money name="how_loan" placeholder="<?php echo $this->lang->line("loan_amount_appy_menu"); ?>" autocomplete="off" class="form-control input-sm" required>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_duration_menu"); ?>:</span>
                                    <select type="number" name="day" class="form-control" required class="form-control input-sm">
                                    <option value=""><?php echo $this->lang->line("select_menu"); ?></option>
                                    <option value="1"><?php echo $this->lang->line("daily_menu"); ?></option>
                                    <option value="7"><?php echo $this->lang->line("weekly_menu"); ?></option>
                                    <?php 
                                    $month = date("m");
                                     $year = date("Y");
                                     $d = cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                     ?>
                                    <option value="<?php echo $d; ?>"><?php echo $this->lang->line("monthly_menu"); ?></option>
                                    
                                </select>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("number_repayment_menu"); ?>:</span>
                                <input type="number" name="session" placeholder="<?php echo $this->lang->line("number_repayment_menu"); ?>" autocomplete="off" class="form-control input-sm" required>
                                    </div>
                                 
                                 <div class="col-lg-3 form-group-sub">
                                        <span><b><?php echo $this->lang->line("interst_formular_menu"); ?>:</b></span>
                                        <select type="number" name="rate" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line("select_menu"); ?></option>
                                            <?php foreach ($formular as $formulars): ?> 
                                            <option value="<?php echo $formulars->formular_name; ?>"><?php if ($formulars->formular_name == 'SIMPLE') {
                                                 ?>
                                                 SIMPLE FORMULAR
                                                <?php }elseif($formulars->formular_name == 'FLAT RATE'){ ?>
                                                 FLAT RATE FORMULAR
                                                    <?php }elseif ($formulars->formular_name == 'REDUCING') {
                                                     ?>
                                                     REDUCING FORMULAR
                                                     <?php } ?>
                                                        
                                                     </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- "Is the loan fee deducted from the loan?" is always YES: hidden. -->
                                    <input type="hidden" name="fee_status" value="<?php echo html_escape($ui_fee_yes); ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("reason_loan_menu"); ?>:</span>
                                   <input type="text" name="reason" autocomplete="off"  class="form-control input-sm" placeholder="Jaza Biashara/Kazi ya mteja hapa" required>
                                    </div> 
                              </div>
                           </div>
                               <br>

                        <div class="text-center">
                        <button type="submit" class="btn btn-primary"><i class="icon-drawer"><?php echo $this->lang->line("next_menu"); ?></i></button>
                        </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>

             <?php }elseif ($loan_option->loan_status == 'open') {
              ?>
                    <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $this->lang->line("loan_form_menu"); ?></h2>
                        </div>
                        <div class="body">
            <?php echo form_open("oficer/modify_loanapplication/{$customer->customer_id}/{$skip_next->loan_id}"); ?>
            <div class="row">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_category_menu"); ?>:</span>
                                      <select type="number" name="category_id" class="form-control select2" required>
                                        <option value="<?php echo $skip_next->category_id; ?>">
                                            <?php echo $skip_next->loan_name; ?> / <?php echo $skip_next->loan_price; ?> -  <?php echo $skip_next->loan_perday; ?>
                                        </option>
                                        <?php foreach ($loan_category as $loan_categorys): ?>
                                        <option value="<?php echo $loan_categorys->category_id; ?>"><?php echo $loan_categorys->loan_name; ?> / <?php echo $loan_categorys->loan_price; ?> - <?php echo $loan_categorys->loan_perday; ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>

                                    
                                  <!--   <div class="col-lg-3 form-group-sub">
                                        <label class="form-control-label">*Group:</label>
                                        <select type="number" name="group_id" class="form-control select2">
                                            <option value="">Select Group</option>
                                            <?php //foreach ($group as $groups): ?>
                                            <option value="<?php //echo $groups->group_id; ?>"><?php //echo $groups->group_name; ?></option>
                                            <?php //endforeach; ?>
                                        </select>
                                    </div> -->
                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("employee_menu"); ?>:</span>
                                        <!-- Always the logged-in officer (enforced again in the controller). -->
                                        <input type="text" class="form-control" value="<?php echo html_escape($empl_data->empl_name); ?>" readonly>
                                        <input type="hidden" name="empl_id" value="<?php echo (int) $empl_data->empl_id; ?>">
                                    </div>

                                    <input type="hidden" name="comp_id" value="<?php echo $empl_data->comp_id; ?>">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer->customer_id; ?>">
                                    <input type="hidden" name="loan_status" value="open">
                                    <input type="hidden" name="blanch_id" value="<?php echo $customer->blanch_id; ?>">
                                  
                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_amount_appy_menu"); ?>:</span>
                                        <input type="text" inputmode="numeric" data-money name="how_loan" value="<?php echo number_format((float) $skip_next->how_loan); ?>" placeholder="Loan Amount Applied" autocomplete="off" class="form-control input-sm" required>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_duration_menu"); ?>:</span>
                                    <select type="number" name="day" class="form-control"  required class="form-control input-sm">
                                    <option value="<?php echo $skip_next->day; ?>">
                                        <?php if ($skip_next->day == '1') {
                                            echo $this->lang->line("daily_menu");
                                          ?>
                                        <?php }elseif($skip_next->day == '7'){
                                             echo  $this->lang->line("weekly_menu");
                                         ?>
                                         <?php }elseif($skip_next->day == '30' || $skip_next->day == '31' || $skip_next->day == '28' || $skip_next->day == '29' ){
                                            echo $this->lang->line("monthly_menu");
                                          ?>
                                            <?php } ?>
                                    </option>
                                    <option value="1"><?php echo $this->lang->line("daily_menu"); ?></option>
                                    <option value="7"><?php echo $this->lang->line("weekly_menu"); ?></option>
                                    <?php 
                                    $month = date("m");
                                     $year = date("Y");
                                     $d = cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                     ?>
                                    <option value="<?php echo $d; ?>"><?php echo $this->lang->line("monthly_menu"); ?></option>
                                    
                                </select>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("number_repayment_menu"); ?>:</span>
                                <input type="number" name="session" value="<?php echo $skip_next->session; ?>" placeholder="<?php echo $this->lang->line("number_repayment_menu"); ?>" autocomplete="off" class="form-control input-sm" required>
                                    </div>
                                 
                                 <div class="col-lg-3 form-group-sub">
                                        <span><b><?php echo $this->lang->line("interst_formular_menu"); ?>:</b></span>
                                        <select type="number" name="rate" class="form-control" required>
                                            <option value="<?php echo $skip_next->rate; ?>">
                                                <?php if ($skip_next->rate == 'SIMPLE') {
                                                 ?>
                                                <?php echo "SIMPLE FORMULAR"; ?>
                                                <?php }elseif ($skip_next->rate == 'FLAT RATE') {
                                                    echo "FLAT RATE FORMULAR";
                                                 ?>
                                                 <?php }elseif($skip_next->rate == 'REDUCING'){ ?>
                                                    <?php echo "REDUCING FORMULAR"; ?>
                                                    <?php } ?>
                                            </option>
                                            <?php foreach ($formular as $formulars): ?> 
                                            <option value="<?php echo $formulars->formular_name; ?>"><?php if ($formulars->formular_name == 'SIMPLE') {
                                                 ?>
                                                 SIMPLE FORMULAR
                                                <?php }elseif($formulars->formular_name == 'FLAT RATE'){ ?>
                                                 FLAT RATE FORMULAR
                                                    <?php }elseif ($formulars->formular_name == 'REDUCING') {
                                                     ?>
                                                     REDUCING FORMULAR
                                                     <?php } ?>
                                                        
                                                     </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- "Is the loan fee deducted from the loan?" is always YES: hidden. -->
                                    <input type="hidden" name="fee_status" value="<?php echo html_escape($ui_fee_yes); ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("reason_loan_menu"); ?>:</span>
                                   <input type="text" name="reason" autocomplete="off" value="<?php echo $skip_next->reason; ?>"  class="form-control input-sm" placeholder="<?php echo $this->lang->line("reason_loan_menu"); ?>" required>
                                    </div> 
                              </div>
                           </div>
                               <br>

                        <div class="text-center">
                        <button type="submit" class="btn btn-primary"><i class="icon-drawer"><?php echo $this->lang->line("update_menu"); ?></i></button>
                        <a href="<?php echo base_url("oficer/collelateral_session/{$skip_next->loan_id}") ?>" class="btn btn-primary btn-elevate btn-pill"><?php echo $this->lang->line("skip_menu"); ?></a>
                        </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>


              <?php }elseif (@$reject_skip->loan_status == 'reject') {
               ?>
                      <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><?php echo $this->lang->line("loan_form_menu"); ?></h2>
                        </div>
                        <div class="body">
            <?php echo form_open("oficer/modify_loanapplication/{$customer->customer_id}/{$reject_skip->loan_id}"); ?>
            <div class="row">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_category_menu"); ?>:</span>
                                      <select type="number" name="category_id" class="form-control select2" required>
                                        <option value="<?php echo $reject_skip->category_id; ?>">
                                            <?php echo $reject_skip->loan_name; ?> / <?php echo $reject_skip->loan_price; ?> -  <?php echo $reject_skip->loan_perday; ?>
                                        </option>
                                        <?php foreach ($loan_category as $loan_categorys): ?>
                                        <option value="<?php echo $loan_categorys->category_id; ?>"><?php echo $loan_categorys->loan_name; ?> / <?php echo $loan_categorys->loan_price; ?> - <?php echo $loan_categorys->loan_perday; ?></option>
                                        <?php endforeach; ?>
                                      </select>
                                    </div>

                                    
                                  <!--   <div class="col-lg-3 form-group-sub">
                                        <label class="form-control-label">*Group:</label>
                                        <select type="number" name="group_id" class="form-control select2">
                                            <option value="">Select Group</option>
                                            <?php //foreach ($group as $groups): ?>
                                            <option value="<?php //echo $groups->group_id; ?>"><?php //echo $groups->group_name; ?></option>
                                            <?php //endforeach; ?>
                                        </select>
                                    </div> -->
                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("employee_menu"); ?>:</span>
                                        <!-- Always the logged-in officer (enforced again in the controller). -->
                                        <input type="text" class="form-control" value="<?php echo html_escape($empl_data->empl_name); ?>" readonly>
                                        <input type="hidden" name="empl_id" value="<?php echo (int) $empl_data->empl_id; ?>">
                                    </div>

                                    <input type="hidden" name="comp_id" value="<?php echo $empl_data->comp_id; ?>">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer->customer_id; ?>">
                                    <input type="hidden" name="blanch_id" value="<?php echo $customer->blanch_id; ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_amount_appy_menu"); ?>:</span>
                                        <input type="text" inputmode="numeric" data-money name="how_loan" value="<?php echo number_format((float) $reject_skip->how_loan); ?>" placeholder="Loan Amount Applied" autocomplete="off" class="form-control input-sm" required>
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("loan_duration_menu"); ?>:</span>
                                    <select type="number" name="day" class="form-control"  required class="form-control input-sm">
                                    <option value="<?php echo $reject_skip->day; ?>">
                                        <?php if ($reject_skip->day == '1') {
                                            echo $this->lang->line("daily_menu");
                                          ?>
                                        <?php }elseif($reject_skip->day == '7'){
                                             echo $this->lang->line("weekly_menu");
                                         ?>
                                         <?php }elseif($reject_skip->day == '30' || $reject_skip->day == '31' || $reject_skip->day == '28' || $reject_skip->day == '29' ){
                                            echo $this->lang->line("monthly_menu");
                                          ?>
                                            <?php } ?>
                                    </option>
                                    <option value="1"><?php echo $this->lang->line("daily_menu") ?></option>
                                    <option value="7"><?php echo $this->lang->line("weekly_menu") ?></option>
                                    <?php 
                                    $month = date("m");
                                     $year = date("Y");
                                     $d = cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                     ?>
                                    <option value="<?php echo $d; ?>"><?php echo $this->lang->line("monthly_menu") ?></option>
                                    
                                </select>
                                 <input type="hidden" name="loan_status" value="open">
                                    </div>

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("number_repayment_menu") ?>:</span>
                                <input type="number" name="session" value="<?php echo $reject_skip->session; ?>" placeholder="Enter Number of Repayments" autocomplete="off" class="form-control input-sm" required>
                                    </div>
                                 
                                 <div class="col-lg-3 form-group-sub">
                                        <span><b><?php echo $this->lang->line("interst_formular_menu") ?>:</b></span>
                                        <select type="number" name="rate" class="form-control" required>
                                            <option value="<?php echo $reject_skip->rate; ?>">
                                                <?php if ($reject_skip->rate == 'SIMPLE') {
                                                 ?>
                                                <?php echo "SIMPLE FORMULAR"; ?>
                                                <?php }elseif ($reject_skip->rate == 'FLAT RATE') {
                                                    echo "FLAT RATE FORMULAR";
                                                 ?>
                                                 <?php }elseif($reject_skip->rate == 'REDUCING'){ ?>
                                                    <?php echo "REDUCING FORMULAR"; ?>
                                                    <?php } ?>
                                            </option>
                                            <?php foreach ($formular as $formulars): ?> 
                                            <option value="<?php echo $formulars->formular_name; ?>"><?php if ($formulars->formular_name == 'SIMPLE') {
                                                 ?>
                                                 SIMPLE FORMULAR
                                                <?php }elseif($formulars->formular_name == 'FLAT RATE'){ ?>
                                                 FLAT RATE FORMULAR
                                                    <?php }elseif ($formulars->formular_name == 'REDUCING') {
                                                     ?>
                                                     REDUCING FORMULAR
                                                     <?php } ?>
                                                        
                                                     </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- "Is the loan fee deducted from the loan?" is always YES: hidden. -->
                                    <input type="hidden" name="fee_status" value="<?php echo html_escape($ui_fee_yes); ?>">

                                    <div class="col-lg-3 form-group-sub">
                                        <span><?php echo $this->lang->line("reason_loan_menu") ?>:</span>
                                   <input type="text" name="reason" autocomplete="off" value="<?php echo $reject_skip->reason; ?>"  class="form-control input-sm" placeholder="Reason of Applying Loan:" required>
                                    </div> 
                              </div>
                           </div>
                               <br>

                        <div class="text-center">
                        <button type="submit" class="btn btn-primary"><i class="icon-drawer"><?php echo $this->lang->line("update_menu") ?></i></button>
                        <a href="<?php echo base_url("oficer/collelateral_session/{$reject_skip->loan_id}") ?>" class="btn btn-info btn-elevate btn-pill btn-sm"><?php echo $this->lang->line("skip_menu") ?></a>
                        </div>
                            
                            <?php echo form_close();  ?>
                        </div>
                    </div>

               <?php }else{ ?>
                    <div class="col-md-12">
                    <div class="card">
                        <div class="header">
                            <div class="text-center">
                            <h2>
                                <div class="alert alert-dismisible alert-danger">
                                  OOPS! <?php echo $this->lang->line("clamed_menu"); ?></div></a>
                                  <a href="<?php echo base_url("oficer/loan_application"); ?>" class="btn btn-primary"><?php echo $this->lang->line("back_menu") ?></a>
                              </h2>
                            </div>
                        </div>
                        <div class="body">
                       <div class="row">
                       </div>
                           </div>
                        <br>     
                    </div>
                    </div>
                <?php } ?>
                </div> 

        
                 
                    
                </div>
            </div>
        </div>
   



<style>
.lp-modal .modal-content { border: 0; border-radius: var(--radius, 12px); overflow: hidden; background: var(--surface, #fff); color: var(--text, #111827); }
.lp-modal .modal-header { background: var(--primary-grad, #0891b2); border: 0; }
.lp-modal .modal-title { color: #fff; font-weight: 700; }
.lp-modal .modal-header .close { color: #fff; opacity: .9; }
.lp-sub { color: var(--muted, #6b7280); margin-bottom: 14px; }
.lp-rows { border: 1px solid var(--border, #e5e7eb); border-radius: 10px; overflow: hidden; }
.lp-row { display: flex; justify-content: space-between; gap: 12px; padding: 11px 14px; }
.lp-row + .lp-row { border-top: 1px solid var(--border, #e5e7eb); }
.lp-row span { color: var(--text-2, #4b5563); }
.lp-row b { color: var(--text, #111827); text-align: right; }
.lp-row.hl { background: var(--primary-soft, #ecfeff); }
.lp-row.hl b { color: var(--primary-700, #0e7490); font-size: 1.15rem; }
.lp-row.big b { font-size: 1.15rem; }
.lp-errors { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; padding: 12px 16px; }
.lp-errors ul { margin: 6px 0 0 18px; padding: 0; }
.lp-modal .modal-footer { display: flex; gap: 10px; justify-content: flex-end; }
.lp-modal .modal-footer .btn { font-weight: 600; min-width: 130px; }
</style>

<div class="modal fade lp-modal" id="loanPreview" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_lp_title'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body" id="lpBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_lp_edit'); ?></button>
                <button type="button" class="btn btn-primary" id="lpConfirm"><?php echo lang('ui_lp_confirm'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
// Before the loan application is submitted, show the interest and repayment
// (calculated on the server with the system's own formulas) and ask to confirm.
document.addEventListener('DOMContentLoaded', function () {
    var forms = Array.prototype.filter.call(document.querySelectorAll('form'), function (f) {
        return /oficer\/(create|modify)_loanapplication\//.test(f.getAttribute('action') || '');
    });
    if (!forms.length) return;
    var $m = $('#loanPreview').appendTo('body');
    var body = document.getElementById('lpBody');
    var confirmBtn = document.getElementById('lpConfirm');
    var URL_ = <?php echo json_encode(base_url('oficer/loan_preview')); ?>;
    var T = <?php echo json_encode(array(
        'sub' => lang('ui_lp_sub'), 'product' => lang('ui_lp_product'), 'amount' => lang('ui_lp_amount'),
        'rate' => lang('ui_lp_rate'), 'interest' => lang('ui_lp_interest'), 'total' => lang('ui_lp_total'),
        'per' => lang('ui_lp_per'), 'count' => lang('ui_lp_count'), 'period' => lang('ui_lp_period'),
        'daily' => lang('ui_lp_daily'), 'weekly' => lang('ui_lp_weekly'), 'monthly' => lang('ui_lp_monthly'),
        'days' => lang('ui_lp_days'), 'errTitle' => lang('ui_form_errors_title'), 'failed' => lang('ui_lp_failed'),
        'loading' => lang('ui_lp_loading'),
    )); ?>;
    var activeForm = null;

    // Loan amount: show thousand separators while typing (100,000);
    // the commas are removed before the amount is sent.
    function digits(v) { return String(v || '').replace(/[^0-9]/g, ''); }
    function fmt(v) { var d = digits(v).replace(/^0+(?=\d)/, ''); return d ? Number(d).toLocaleString('en-US') : ''; }
    document.querySelectorAll('input[data-money]').forEach(function (el) {
        el.value = fmt(el.value);
        el.addEventListener('input', function () {
            var before = el.value.length, pos = el.selectionStart;
            el.value = fmt(el.value);
            var p = Math.max(0, pos + (el.value.length - before));
            try { el.setSelectionRange(p, p); } catch (e) {}
        });
    });

    function money(n) { return 'TZS ' + Number(n).toLocaleString('en-US'); }
    function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
    function row(label, value, cls) { return '<div class="lp-row ' + (cls || '') + '"><span>' + esc(label) + '</span><b>' + esc(value) + '</b></div>'; }
    function every(day) { day = +day; return day === 1 ? T.daily : (day === 7 ? T.weekly : T.monthly); }

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;          // already confirmed in the modal
            e.preventDefault();
            if (form.reportValidity && !form.reportValidity()) return;
            activeForm = form;
            var fd = new FormData();
            ['category_id', 'how_loan', 'day', 'session', 'rate'].forEach(function (k) {
                var el = form.querySelector('[name="' + k + '"]');
                fd.append(k, el ? (k === 'how_loan' ? digits(el.value) : el.value) : '');
            });
            body.innerHTML = '<p>' + esc(T.loading) + '</p>';
            confirmBtn.style.display = 'none';
            $m.modal('show');
            fetch(URL_, { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (!d.ok) {
                        var list = (d.errors || [T.failed]).map(function (x) { return '<li>' + esc(x) + '</li>'; }).join('');
                        body.innerHTML = '<div class="lp-errors"><strong>' + esc(T.errTitle) + '</strong><ul>' + list + '</ul></div>';
                        return;
                    }
                    body.innerHTML = '<p class="lp-sub">' + esc(T.sub) + '</p><div class="lp-rows">'
                        + row(T.product, d.product)
                        + row(T.amount, money(d.amount), 'big')
                        + row(T.rate, d.rate_pct + '% (' + d.formula + ')')
                        + row(T.interest, money(d.interest), 'big')
                        + row(T.total, money(d.total), 'hl')
                        + row(T.per + ' (' + every(form.querySelector('[name="day"]').value) + ')', money(d.per), 'hl')
                        + row(T.count, d.sessions)
                        + row(T.period, d.days + ' ' + T.days)
                        + '</div>';
                    confirmBtn.style.display = '';
                })
                .catch(function () { body.innerHTML = '<div class="lp-errors">' + esc(T.failed) + '</div>'; });
        });
    });

    confirmBtn.addEventListener('click', function () {
        if (!activeForm) return;
        confirmBtn.disabled = true;
        activeForm.dataset.confirmed = '1';
        activeForm.querySelectorAll('input[data-money]').forEach(function (el) { el.value = digits(el.value); });
        activeForm.submit();
    });
});
</script>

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