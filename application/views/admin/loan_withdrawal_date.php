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
                            <li class="breadcrumb-item active">Loan</li>
                            <li class="breadcrumb-item active">Loan Withdrawal</li>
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
                            
                            <h2>
    Loan Withdrawal /
    <?php echo ($blanch_id == 'all' || empty($blanch_data)) ? 'All BRANCHES' : html_escape($blanch_data->blanch_name); ?> /
    <?php if (!empty($duration)): ?><?php echo ucfirst($duration); ?> / <?php endif; ?>
    From: <?php echo $from; ?> - To: <?php echo $to; ?>
</h2>


                            
                            <div class="pull-right">
                                <a href="" data-toggle="modal" data-target="#addcontact2" class="btn btn-primary"><i class="icon-calendar">Filter</i></a>
                                <?php if (count($data) > 0 || count($datas) > 0): ?>
                                 <a href="<?php echo base_url('admin/loan_withdrawal_pdf?' . http_build_query(array('from' => $from, 'to' => $to, 'blanch_id' => $blanch_id, 'duration' => (string) @$duration))); ?>" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Download PDF</a>
                                 <a href="<?php echo base_url('admin/loan_withdrawal_excel?' . http_build_query(array('from' => $from, 'to' => $to, 'blanch_id' => $blanch_id, 'duration' => (string) @$duration))); ?>" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Download Excel</a>
                                <?php endif; ?>
                            </div>    
                         </div>
                          <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover js-basic-example dataTable table-custom">
                                    <thead class="thead-primary">
                                        <tr>
                                        
                                        <th>Branch Name</th>
                                        <th>Customer Name</th>
                                        <th>Loan Product</th>
                                        <th>Loan Withdrawal</th>
                                        <th>Principal + interest</th>
                                        <th>Method</th>
                                        <th>Duration Type</th>
                                        <th>Number of Repayment</th>
                                        <th>Restoration</th>
                                        <th>Withdrawal Date</th>
                                        <th>End Date</th>
                                        <th>Action</th>
                                        </tr>
                                    </thead>
                                   
       
                                    <tbody>

                                    <?php
$total_loan_aprove = 0;
$total_loan_int = 0;
?>

    <?php $no = 1 ?>    
    <?php if ($blanch_id == 'all'): ?>    
        <?php foreach ($datas as $branch_loans): ?>
            <?php foreach ($branch_loans as $loan_aproveds): ?>

                <?php
$total_loan_aprove += $loan_aproveds->loan_aprove;
$total_loan_int += $loan_aproveds->loan_int;
?>

                <tr>
                    <td><?php echo $loan_aproveds->blanch_name; ?></td>
                    <td><?php echo $loan_aproveds->f_name . ' ' . $loan_aproveds->m_name . ' ' . $loan_aproveds->l_name; ?></td>
                    <td><?php echo $loan_aproveds->loan_name; ?></td>
                    <td><?php echo number_format($loan_aproveds->loan_aprove); ?></td>
                    <td><?php echo number_format($loan_aproveds->loan_int); ?></td>
                    <td><?php echo $loan_aproveds->account_name; ?></td>
                    <td>
                        <?php
                            if ($loan_aproveds->day == 1) {
                                echo "Daily";
                            } elseif ($loan_aproveds->day == 7) {
                                echo "Weekly";
                            } elseif (in_array($loan_aproveds->day, [28, 29, 30, 31])) {
                                echo "Monthly";
                            }
                        ?>
                    </td>
                    <td><?php echo $loan_aproveds->session; ?></td> 
                    <td><?php echo number_format($loan_aproveds->restration); ?></td> 
                    <td><?php echo $loan_aproveds->loan_stat_date; ?></td> 
                    <td><?php echo substr($loan_aproveds->loan_end_date, 0, 10); ?></td> 
                    <td>
                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">

                <div class="btn-group" role="group">
                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   Action
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                      <?php if ($loan_aproveds->penat_status == 'NO') {
                                             ?>
                         <a class="dropdown-item" href="<?php echo base_url("admin/start_penart/$loan_aproveds->loan_id"); ?>" onclick="return confirm('Are You Sure?')"><i class="icon-pencil">Start Penart</i></a>
                    
                   <?php }elseif ($loan_aproveds->penat_status == 'YES') {
                                             ?>
                <a class="dropdown-item" href="<?php //echo base_url("admin/view_Dataloan/{$loan_pendings->customer_id}/{$loan_pendings->comp_id}") ?>" data-toggle="modal" data-target="#addcontact1<?php echo $loan_aproveds->loan_id; ?>"><i class="icon-pencil">Stop Penart</i></a>
                  
                        <?php } ?>
                    
                  

                     <a class="dropdown-item" href="<?php echo base_url("admin/delete_loanwith/{$loan_aproveds->loan_id}"); ?>" onclick="return confirm('Are you sure?')"><i class="icon-trash">Delete</i></a>
                    </div>
                </div>
                </div>
                                        
                                        </td> 
                </tr>
                
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <?php foreach ($data as $loan_aproveds): ?>
            <?php
$total_loan_aprove += $loan_aproveds->loan_aprove;
$total_loan_int += $loan_aproveds->loan_int;
?>

            <tr>
                <td><?php echo $loan_aproveds->blanch_name; ?></td>
                <td><?php echo $loan_aproveds->f_name . ' ' . $loan_aproveds->m_name . ' ' . $loan_aproveds->l_name; ?></td>
                <td><?php echo $loan_aproveds->loan_name; ?></td>
                
                <td><?php echo number_format($loan_aproveds->loan_aprove); ?></td>
                <td><?php echo number_format($loan_aproveds->loan_int); ?></td>
                <td><?php echo $loan_aproveds->account_name; ?></td>
                <td>
                    <?php
                        if ($loan_aproveds->day == 1) {
                            echo "Daily";
                        } elseif ($loan_aproveds->day == 7) {
                            echo "Weekly";
                        } elseif (in_array($loan_aproveds->day, [28, 29, 30, 31])) {
                            echo "Monthly";
                        }
                    ?>
                </td>
                <td><?php echo $loan_aproveds->session; ?></td> 
                <td><?php echo number_format($loan_aproveds->restration); ?></td> 
                <td><?php echo $loan_aproveds->loan_stat_date; ?></td> 
                <td><?php echo substr($loan_aproveds->loan_end_date, 0, 10); ?></td> 
                <td>
                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">

                <div class="btn-group" role="group">
                    <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   Action
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                      <?php if ($loan_aproveds->penat_status == 'NO') {
                                             ?>
                         <a class="dropdown-item" href="<?php echo base_url("admin/start_penart/$loan_aproveds->loan_id"); ?>" onclick="return confirm('Are You Sure?')"><i class="icon-pencil">Start Penart</i></a>
                    
                   <?php }elseif ($loan_aproveds->penat_status == 'YES') {
                                             ?>
                <a class="dropdown-item" href="<?php //echo base_url("admin/view_Dataloan/{$loan_pendings->customer_id}/{$loan_pendings->comp_id}") ?>" data-toggle="modal" data-target="#addcontact1<?php echo $loan_aproveds->loan_id; ?>"><i class="icon-pencil">Stop Penart</i></a>
                  
                        <?php } ?>
                    
                  

                     <a class="dropdown-item" href="<?php echo base_url("admin/delete_loanwith/{$loan_aproveds->loan_id}"); ?>" onclick="return confirm('Are you sure?')"><i class="icon-trash">Delete</i></a>
                    </div>
                </div>
                </div>
                                        
                                        </td> 
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>


                                <td>
             
                    </div>
                </div>
                </div>
                                        
                                        </td>           
                                 </tr>
      


                           
                              
                                    </tbody>
                                      <tr>
                                    <td><b>TOTAL:</b></td>
                                    <td></td>
                                    <td></td>
                                    <td><b><?php echo number_format($total_loan_aprove); ?></b></td>
                                    <td><b><?php echo number_format($total_loan_int); ?></b></td>
                                    <td></td>
                                    
                                    <td></td>
                                    <td></td>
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

<?php
// "Stop Penart" reason modals, one per loan on the page (all branches or one).
$stop_rows = array();
if ($blanch_id == 'all') { foreach ($datas as $branch_loans) { foreach ($branch_loans as $r) { $stop_rows[] = $r; } } }
else { $stop_rows = $data; }
foreach ($stop_rows as $loan_aproveds): if (@$loan_aproveds->penat_status !== 'YES') { continue; } ?>
<div class="modal fade" id="addcontact1<?php echo (int) $loan_aproveds->loan_id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title">Leason To Stop Penart</h6>
            </div>
            <?php echo form_open("admin/stop_penart/" . (int) $loan_aproveds->loan_id); ?>
            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <span>Leason</span>
                       <textarea placeholder="Enter Leason" class="form-control" rows="3" name="description"></textarea>
                    </div>
                    <input type="hidden" value="<?php echo (int) $_SESSION['comp_id']; ?>" name="comp_id">
                    <input type="hidden" value="<?php echo (int) $loan_aproveds->blanch_id; ?>" name="blanch_id">
                    <input type="hidden" value="<?php echo (int) $loan_aproveds->loan_id; ?>" name="loan_id">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">CLOSE</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<?php endforeach; ?>


<div class="modal fade" id="addcontact2" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title" id="defaultModalLabel">Filter Loan Withdrawal</h6>
            </div>
            <?php echo form_open("admin/filter_loan_withdrawal"); ?>
            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-md-12 col-12">
                        <span>Select Branch</span>
                       <select type="number" class="form-control" name="blanch_id">
                           <option value="all">All Branches</option>
                           <?php foreach ($blanch as $blanchs): ?>
                           <option value="<?php echo $blanchs->blanch_id; ?>"<?php echo (isset($blanch_id) && (string) $blanch_id === (string) $blanchs->blanch_id) ? ' selected' : ''; ?>><?php echo $blanchs->blanch_name; ?></option>
                           <?php endforeach; ?>
                       </select>
                    </div>
                    <div class="col-md-6 col-6">
                        <?php $date = date("Y-m-d"); ?>
                        <span>From:</span>
                       <input type="date" name="from" value="<?php echo $date; ?>" class="form-control">
                    </div>
                      <div class="col-md-6 col-6">
                        <span>To:</span>
                       <input type="date" name="to" value="<?php echo $date; ?>" class="form-control">
                    </div>
                    <div class="col-md-12 col-12" style="margin-top:8px">
                        <span>Duration Type</span>
                       <select class="form-control" name="duration">
                           <option value="">All</option>
                           <option value="daily"<?php echo @$duration === 'daily' ? ' selected' : ''; ?>>Daily</option>
                           <option value="weekly"<?php echo @$duration === 'weekly' ? ' selected' : ''; ?>>Weekly</option>
                           <option value="monthly"<?php echo @$duration === 'monthly' ? ' selected' : ''; ?>>Monthly</option>
                       </select>
                    </div>
                    <input type="hidden" name="loan_status" value="withdrawal">
                   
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



