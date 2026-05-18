<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>

<div id="main-content" class="profilepage_2 blog-page">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-6 col-md-8 col-sm-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url("admin/index"); ?>"><i
                                    class="icon-home"></i></a></li>

                        <li class="breadcrumb-item active">Teller</li>
                        <li class="breadcrumb-item active">Customer Loan Information</li>
                    </ul>
                </div>

            </div>
        </div>

        <?php if ($das = $this->session->flashdata('massage')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-dismisible alert-success"> <a href="" class="close">&times;</a>
                        <?php echo $das; ?> </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($das = $this->session->flashdata('error')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-dismisible alert-danger"> <a href="" class="close">&times;</a>
                        <?php echo $das; ?> </div>
                </div>
            </div>
        <?php endif; ?>




        <style>
            .equal-card-row {
                display: flex;
                flex-wrap: wrap;
                align-items: stretch;
                margin-left: -12px;
                margin-right: -12px;
            }

            .equal-card-col {
                padding-left: 12px;
                padding-right: 12px;
                margin-bottom: 20px;
                width: 100%;
            }

            .summary-card-col {
                padding-left: 12px;
                padding-right: 12px;
                margin-bottom: 20px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .equal-card-col > .card {
                height: 100%;
            }

            .summary-table-wrap {
                width: 100%;
                max-width: 100%;
            }

            @media (min-width: 992px) {
                .equal-card-col {
                    width: 32%;
                }

                .summary-card-col {
                    width: 36%;
                }
            }
        </style>

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12">
                <div class="equal-card-row">
                    <div class="equal-card-col">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center text-center">
                                    <?php if ($customer->passport == TRUE) {
                                        ?>

                                        <img src="<?php echo base_url() . $customer->passport; ?>" alt="Admin"
                                            class="rounded-circle p-2 " width="110">
                                    <?php } else { ?>
                                        <img src="<?php echo base_url() . 'assets/img/male.jpeg'; ?>" alt="Admin"
                                            class="rounded-circle p-2 " width="110">
                                    <?php } ?>
                                    <div class="mt-3">
                                        <h4>
                                            <?php
                                            echo strtoupper(@$customer->f_name . ' ' . @$customer->m_name . ' ' . @$customer->l_name);
                                            ?>
                                        </h4>

                                        <b class="text-secondary mb-1"><?php echo @$customer->phone_no; ?></b>
                                        <p class="text-muted font-size-sm"></p>
                                        <?php
                                       
                                        $button_class = '';
                                        if ($loan_status->loan_status == 'New Customer') {
                                            $button_class = 'btn-primary'; // Green for new customers
                                        } elseif ($loan_status->loan_status == 'Old Customer') {
                                            $button_class = 'btn-warning'; // Blue for old customers
                                        } else {
                                            $button_class = 'btn-secondary'; // Gray as default for "No Loan"
                                        }
                                        ?>
                                        <button class="btn <?= $button_class ?>"><?= $loan_status->loan_status ?></button>
                                        <a href="<?php echo base_url("admin/customer_profile/$customer->customer_id") ?>"
                                            class="btn btn-success">View More</a>


                                    </div>
                                </div>
                                <?php @$customer_loan = $this->queries->get_loan_active_customer($customer->customer_id);
                                @$total_deposit = $this->queries->get_total_amount_paid_loan($customer_loan->loan_id);

                                @$out_stand = $this->queries->get_outstand_loan_customer($customer_loan->loan_id);
                                ?>
                                <hr class="my-4">
                                <ul class="list-group list-group-flush">
                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">

                                        <h6 class="mb-0">Customer Id</h6>

                                       <strong><span class="text-secondary"> <?php echo @$customer->customer_code; ?></span></strong> 

                                    </li>


                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">Withdraw Date</h6>
                                        <?php if (@$customer_loan->loan_stat_date == TRUE) {
                                            ?>

                                          <strong><span class="text-secondary">
                                          <?php echo @$customer_loan->loan_stat_date; ?></span></strong> 
                                        <?php } elseif (@$customer_loan->loan_stat_date == FALSE) {
                                            ?>
                                           <strong><span class="text-secondary">YYY-MM-DD</span></strong> 
                                        <?php } ?>

                                    </li>
                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">End Date</h6>
                                        <?php if (@$customer_loan->loan_end_date == TRUE) {
                                            ?>

                                           <strong><span
                                           class="text-secondary"><?php echo substr(@$customer_loan->loan_end_date, 0, 10); ?></span> </strong> 
                                        <?php } elseif (@$customer_loan->loan_end_date == FALSE) {
                                            ?>
                                            <strong><span class="text-secondary">YY-DD-MM</span></strong>
                                        <?php } ?>

                                    </li>
                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">Loan Amount</h6>
                                       <strong><span
                                       class="text-secondary"><?php echo number_format(@$customer_loan->loan_int); ?></span></strong> 
                                    </li>

                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">Collection</h6>
                                       <strong> <span
                                       class="text-secondary"><?php echo number_format(@$customer_loan->restration); ?></span></strong>
                                    </li>

                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">Paid Amount</h6>
                                        <?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                                            ?>
                                            <strong><span
                                            class="text-secondary"><?php echo number_format(@$customer_loan->loan_int); ?></span></strong>

                                            <span
                                                style="color: red">(<?php echo number_format(@$total_deposit->total_Deposit - @$customer_loan->loan_int); ?>)<span>
                                                <?php } else { ?>
                                                    <strong><span
                                                    class="text-secondary"><?php echo number_format(@$total_deposit->total_Deposit); ?></span></strong>
                                                <?php } ?>

                                    </li>

                                    <li
                                        class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                        <h6 class="mb-0">Remain debt</h6>
                                        <?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                                            ?>
                                            <strong><span class="text-secondary">0.00</span></strong>
                                        <?php } else { ?>
                                           <strong><span
                                           class="text-secondary"><?php echo number_format(@$customer_loan->loan_int - @$total_deposit->total_Deposit); ?></span></strong> 
                                        <?php } ?>

                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="summary-card-col">
                        <div style="border-bottom:1px solid #e5e7eb;box-shadow:0 1px 3px rgba(0,0,0,0.1);border-radius:4px;overflow:hidden;width:100%;">
                            <table style="width:100%;border-collapse:collapse;border-top:2px solid #34d399;">
                                <thead style="background-color:#f9fafb;">
                                    <tr>
                                        <th style="padding:8px 16px;font-size:12px;color:#6b7280;text-align:center;font-weight:600;letter-spacing:.05em;text-transform:uppercase;border-right:1px solid #d1d5db;">Loan Amount</th>
                                        <th style="padding:8px 16px;font-size:12px;color:#6b7280;text-align:center;font-weight:600;letter-spacing:.05em;text-transform:uppercase;border-right:1px solid #d1d5db;">Paid Amount</th>
                                        <th style="padding:8px 16px;font-size:12px;color:#6b7280;text-align:center;font-weight:600;letter-spacing:.05em;text-transform:uppercase;border-right:1px solid #d1d5db;">Remain Debt</th>
                                        <th style="padding:8px 16px;font-size:12px;color:#6b7280;text-align:center;font-weight:600;letter-spacing:.05em;text-transform:uppercase;">Length</th>
                                    </tr>
                                </thead>
                                <tbody style="background-color:#fff;">
                                    <tr style="border-top:1px solid #d1d5db;white-space:nowrap;">
                                        <td style="padding:16px;font-size:13px;color:#111827;text-align:center;border-right:1px solid #d1d5db;"><?php echo number_format(@$customer_loan->loan_int); ?></td>
                                        <td style="padding:16px;font-size:13px;color:#111827;text-align:center;border-right:1px solid #d1d5db;">
                                            <?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                                                echo number_format(@$customer_loan->loan_int);
                                            } else {
                                                echo number_format(@$total_deposit->total_Deposit);
                                            } ?>
                                        </td>
                                        <td style="padding:16px;font-size:13px;color:#111827;text-align:center;border-right:1px solid #d1d5db;">
                                            <?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                                                echo '0.00';
                                            } else {
                                                echo number_format(@$customer_loan->loan_int - @$total_deposit->total_Deposit);
                                            } ?>
                                        </td>
                                        <td style="padding:16px;font-size:13px;color:#111827;text-align:center;">
                                            <?php
                                            $day = @$customer_loan->day;
                                            $session = @$customer_loan->session;
                                            if ($day == 1) $period = 'Daily';
                                            elseif ($day == 7) $period = 'Weekly';
                                            elseif (in_array($day, [28,29,30,31])) $period = 'Monthly';
                                            else $period = '';
                                            echo htmlspecialchars($session . ' ' . $period);
                                            ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="equal-card-col">
                        <div class="card">
                            <div class="card-body">
                                <?php if (!empty($sponsors)) : ?>
                                    <?php foreach ($sponsors as $sponsor) : ?>
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div>
                                                <?php if (!empty($sponsor['sp_passport'])) { ?>
                                                    <img src="<?php echo base_url().$sponsor['sp_passport']; ?>" alt="Sponsor"
                                                        class="rounded-circle p-2" style="width:110px;height:110px;object-fit:cover;">
                                                <?php } else { ?>
                                                    <img src="<?php echo base_url().'assets/img/male.jpeg'; ?>" alt="Sponsor"
                                                        class="rounded-circle p-2" style="width:110px;height:110px;object-fit:cover;">
                                                <?php } ?>
                                            </div>
                                            <div class="mt-3">
                                                <h4><?= strtoupper(htmlspecialchars($sponsor['sp_name'].' '.$sponsor['sp_lname'])) ?></h4>
                                                <b class="text-secondary mb-1"><?= htmlspecialchars($sponsor['sp_phone_no']) ?></b>
                                                <p class="text-muted font-size-sm"></p>
                                                <button class="btn btn-info">Sponsor</button>
                                            </div>
                                        </div>

                                        <hr class="my-4">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0">Full Name</h6>
                                                <strong><span class="text-secondary"><?= htmlspecialchars($sponsor['sp_name'].' '.$sponsor['sp_lname']) ?></span></strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0">Phone</h6>
                                                <strong><span class="text-secondary"><?= htmlspecialchars($sponsor['sp_phone_no']) ?></span></strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0">Relationship</h6>
                                                <strong><span class="text-secondary"><?= htmlspecialchars($sponsor['sp_relation']) ?></span></strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0">Business</h6>
                                                <strong><span class="text-secondary"><?= htmlspecialchars($sponsor['sp_bussines_area']) ?></span></strong>
                                            </li>
                                        </ul>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <p>No Sponsor available.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="row clearfix">


            <style>
                .sam {
                    display: flex;
                }
            </style>






            <div class="col-lg-12">
                <div class="card">
                    <?php echo form_open("admin/search_customerData"); ?>
                    <div class="sam">

                        <select type="number" class="form-control select2" name="customer_id" required>
                            <option>Search Customer</option>
                            <?php foreach ($customery as $customer_datas): ?>
                                <option value="<?php echo $customer_datas->customer_id; ?>">
                                    <?php echo $customer_datas->f_name; ?>     <?php echo $customer_datas->m_name; ?>
                                    <?php echo $customer_datas->l_name; ?> / <?php echo $customer_datas->blanch_name; ?> /
                                    <?php echo $customer_datas->customer_code; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="icon-magnifier-add">Search</i></button>

                    </div>
                    <?php echo form_close(); ?>
                    <div class="body">
                        <div class="pull-right">
                            <?php if (@$customer_loan->loan_status == 'withdrawal' || @$customer_loan->loan_status == 'out') {
                                ?>
                                <a href="" class="btn btn-primary" data-toggle="modal" data-target="#addcontact1"><i
                                        class="icon-pencil">Deposit</i></a>
                            <?php } elseif (@$customer_loan->loan_status == 'disbarsed') {
                                ?>
                                <a href="" class="btn btn-success" data-toggle="modal" data-target="#addcontact2"><i
                                        class="icon-pencil">Withdrawal</i></a>
                            <?php } elseif (@$customer_loan->loan_status == 'done') { ?>
                                <a href="" class="btn btn-info" data-toggle="modal" data-target="#addcontact3"><i
                                        class="icon-pencil">Faini</i></a>
                            <?php } ?>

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

                                    <?php @$loan_desc = $this->queries->get_total_pay_description($customer_loan->loan_id);
                                    @$remain_balance = $this->queries->get_total_remain_with($customer_loan->loan_id);
                                    @$total_recovery = $this->queries->get_total_loan_pend($customer_loan->loan_id);
                                    @$total_penart = $this->queries->get_total_penart_loan($customer_loan->loan_id);
                                    @$total_deposit_penart = $this->queries->get_total_paypenart($customer_loan->loan_id);
                                    @$end_deposit = $this->queries->get_end_deposit_time($customer_loan->loan_id);
                                    ?>
                                      
                                    <?php 

                                   
                                    


                                    
                                    ?>

                                    <?php foreach ($loan_desc as $payisnulls): ?>
                                        <tr>
                                            <td class="c"><?php echo $payisnulls->date_data; ?></td>
                                            <td class="c"> <?php echo $payisnulls->emply; ?>
                                                <?php if ($payisnulls->emply == TRUE) {
                                                    ?>
                                                    /
                                                <?php } else { ?>
                                                <?php } ?>
                                                <?php echo $payisnulls->description; ?>
                                                <?php if ($payisnulls->p_method == TRUE) { ?>
                                                    /<?php echo $payisnulls->account_name; ?>
                                                <?php } else { ?>

                                                <?php } ?>
                                                <?php if ($payisnulls->fee_id == TRUE || $payisnulls->fee_id == '0') {
                                                    ?>
                                                    / <?php echo $payisnulls->fee_desc; ?>
                                                    <?php echo $payisnulls->fee_percentage; ?>
                                                    <?php echo $payisnulls->symbol; ?>
                                                <?php } else { ?>
                                                <?php } ?>
                                                <?php if ($payisnulls->p_method == FALSE) { ?>
                                                <?php } else { ?>
                                                    /
                                                <?php } ?>
                                                <?php //echo @$payisnulls->description; ?>
                                                <?php echo @$payisnulls->loan_name; ?>
                                                <?php if (@$payisnulls->day == 1) {
                                                    echo "Daily";
                                                } elseif (@$payisnulls->day == 7) {
                                                    echo "Weekly";
                                                } elseif (@$payisnulls->day == 30 || @$payisnulls->day == 31 || @$payisnulls->day == 28 || @$payisnulls->day == 29) {
                                                    echo "Monthly";
                                                    ?>
                                                <?php } ?>     <?php echo $payisnulls->session; ?> / AC/No.
                                                <?php echo @$payisnulls->loan_code; ?>
                                            </td>
                                            <td>
                                                <?php if ($payisnulls->depost == TRUE) { ?>
                                                    <?php echo round(@$payisnulls->depost, 2); ?>
                                                <?php } elseif ($payisnulls->depost == FALSE) { ?>
                                                    0.00
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if (@$payisnulls->withdrow == TRUE) {
                                                    ?>
                                                    <?php echo round(@$payisnulls->withdrow, 2); ?>
                                                <?php } elseif (@$payisnulls->withdrow == FALSE) {
                                                    ?>
                                                    0.00
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if (@$payisnulls->balance == TRUE) {
                                                    ?>
                                                    <?php echo round(@$payisnulls->balance, 2); ?>
                                                <?php } elseif (@$payisnulls->balance == FALSE) {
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
    document.addEventListener("DOMContentLoaded", function () {
    var paymentMethod = document.querySelector("select[name='p_method']");
    var mobilePaymentFields = document.getElementById("mobilePaymentFields");
    var jinaWakala = document.querySelector("input[name='jina_wakala']");
  

    paymentMethod.addEventListener("change", function () {
        var selectedMethod = this.options[this.selectedIndex].text.trim().toUpperCase();

        if (["M PESA", "TIGO PESA", "AIRTELMONEY"].includes(selectedMethod)) {
            mobilePaymentFields.style.display = "flex";
            jinaWakala.setAttribute("required", "required");
            withdrawalCharger.setAttribute("required", "required");
        } else {
            mobilePaymentFields.style.display = "none";
            jinaWakala.removeAttribute("required");
            withdrawalCharger.removeAttribute("required");
        }
    });
});

</script>


<div class="modal fade" id="addcontact1" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h7 class="title" id="defaultModalLabel"><?php echo $customer->f_name; ?>
                    <?php echo $customer->m_name; ?> <?php echo $customer->l_name; ?><br>With Date:<?php if (@$customer_loan->loan_stat_date == TRUE) {
                               ?>
                        <?php echo @$customer_loan->loan_stat_date; ?>
                    <?php } elseif (@$customer_loan->loan_stat_date == FALSE) {
                               ?>
                        YY-MM-DD
                    <?php } ?> - End Date: <?php if (@$customer_loan->loan_end_date == TRUE) {
                           ?>
                        <?php echo substr(@$customer_loan->loan_end_date, 0, 10); ?>
                    <?php } elseif (@$customer_loan->loan_end_date == FALSE) {
                           ?>
                        YY-MM-DD
                    <?php } ?> <br> End Deposit Amount : <?php echo number_format(@$end_deposit->depost); ?> <br>Deposit
                    Time : <?php echo @$end_deposit->deposit_day; ?>
                </h7>
            </div>
            <?php echo form_open("admin/deposit_loan/{$customer->customer_id}"); ?>
            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-md-4 col-6">
                        <span>Total Loan</span>
                        <input type="text" class="form-control"
                            value="<?php echo number_format(@$customer_loan->loan_int); ?>" readonly>
                    </div>
                    <div class="col-md-4 col-6">
                        <span>Amount Paid</span>
                        <input type="text" class="form-control" value="<?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                            ?>
                                        <?php echo number_format(@$customer_loan->loan_int); ?>
                                         (<?php echo number_format(@$total_deposit->total_Deposit - @$customer_loan->loan_int); ?>)
                                             <?php } else { ?><?php echo number_format(@$total_deposit->total_Deposit); ?>
                                                 <?php } ?>" readonly>
                    </div>
                    <div class="col-md-4 col-12">
                        <span>Remain Debt</span>
                        <input type="text" class="form-control" value="<?php if (@$total_deposit->total_Deposit > @$customer_loan->loan_int) {
                            ?>
                                                 0.00
                                                 <?php } else { ?><?php echo number_format(@$customer_loan->loan_int - @$total_deposit->total_Deposit); ?>
                                                <?php } ?>" readonly>
                    </div>
                    <div class="col-md-6 col-6">

                        <?php if ($customer_loan->loan_status == 'withdrawal') {
                            ?>
                            <span>Recovery Amount</span>
                            <input type="text" class="form-control"
                                value="<?php echo number_format($total_recovery->total_pending); ?>.00" readonly
                                style="color:red">
                        <?php } elseif ($customer_loan->loan_status == 'out') {
                            ?>
                            <span style="color:red;">Default Amount</span>
                            <input type="text" class="form-control"
                                value="<?php echo number_format($out_stand->total_out); ?>.00" readonly style="color:red">
                        <?php } else { ?>
                            <span>Recovery Amount</span>
                            <input type="text" class="form-control" value="0.00" readonly style="color:red">
                        <?php } ?>

                    </div>

                    <div class="col-md-6 col-6">
                        <span>Penalt</span>
                        <input type="text" class="form-control"
                            value="<?php echo number_format($total_penart->total_penart - $total_deposit_penart->total_penart_paid); ?>.00"
                            readonly style="color:red">
                    </div>
                    <div class="col-md-6 col-6">
                        <span>Select Account:</span>
                        <select type="number" class="form-control" name="p_method" required>
                            <option value="">---Select Account---</option>
                            <?php foreach ($acount as $acounts): ?>
                                <option value="<?php echo $acounts->trans_id; ?>"><?php echo $acounts->account_name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 col-6">
                        <span>Deposit </span>
                        <!-- <input type="number" class="form-control" name="depost" placeholder="Enter Deposit Amount" required>  -->
                        <input x-mask:dynamic="$money($input)" name="depost" class="form-control">
                    </div>
                   
    <div id="mobilePaymentFields" style="display: none;">
    <div class="col-md-6 col-6">
        <span> Wakala</span>
        <input type="text" class="form-control" name="jina_wakarecola" placeholder="Jina la Wakala">
    </div>
   
</div>
                    <input type="hidden" value="<?php echo $customer->customer_id; ?>" name="customer_id">
                    <input type="hidden" value="<?php echo $customer->comp_id; ?>" name="comp_id">
                    <input type="hidden" value="<?php echo $customer->blanch_id; ?>" name="blanch_id">
                    <input type="hidden" value="<?php echo $customer_loan->loan_id; ?>" name="loan_id">
                    <input type="hidden" value="LOAN RETURN" name="description">
                    <?php $date = date("Y-m-d"); ?>
                    <div class="col-md-12 col-12">
                        <span>Deposit Date</span>
                        <input type="date" class="form-control" value="<?php echo $date; ?>" name="deposit_date"
                            required>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Deposit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">CLOSE</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>



<div class="modal fade" id="addcontact2" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title" id="defaultModalLabel"><?php echo $customer->f_name; ?>
                    <?php echo $customer->m_name; ?> <?php echo $customer->l_name; ?>
                </h6>
            </div>
            <?php echo form_open("admin/create_withdrow_balance/{$customer->customer_id}"); ?>
            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-md-6 col-6">
                        <span>Total Withdrawal</span>
                        <input type="number" class="form-control" name="withdrow"
                            value="<?php echo $remain_balance->balance; ?>" readonly>
                    </div>
                    <div class="col-md-6 col-6">
                        <span>Select Account:</span>
                        <select type="number" class="form-control" name="method" required>
                            <option value="">---Select Account---</option>
                            <?php foreach ($acount as $acounts): ?>
                                <option value="<?php echo $acounts->trans_id; ?>"><?php echo $acounts->account_name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <input type="hidden" value="CASH WITHDRAWALS" name="description">
                    <input type="hidden" value="withdrawal" name="loan_status">
                    <input type="hidden" value="<?php echo $customer_loan->loan_id; ?>" name="loan_id">

                    <input type="hidden" value="<?php echo $customer->customer_id; ?>" name="customer_id">
                    <input type="hidden" value="<?php echo $customer->comp_id; ?>" name="comp_id">
                    <input type="hidden" value="<?php echo $customer->blanch_id; ?>" name="blanch_id">
                    <!-- <div class="col-md-4 col-6"> -->
                    <!-- <span>Code</span> -->
                    <!-- <input type="hidden" class="form-control" name="code" value="1" placeholder="Enter Code" required>      -->
                    <!--  </div> -->
                    <?php $date = date("Y-m-d"); ?>
                    <div class="col-md-6 col-6">
                        <span>withdrawal Date</span>
                        <input type="date"  class="form-control" value="<?php echo $date; ?>" name="with_date"
                            required>
                    </div>
                    <!-- <div class="col-md-6 col-6">
                        <span>code</span>
                        <input type="number" autocomplete="off" class="form-control" placeholder="Enter code"
                            name="code" required>
                    </div> -->

                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Withdrawal</button>
                <!-- <a href="</?php echo base_url("admin/get_loan_code_resend/{$customer->customer_id}") ?>"
                    class="btn btn-primary">Resend Code</a> -->
                <button type="button" class="btn btn-secondary" data-dismiss="modal">CLOSE</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>



<div class="modal fade" id="addcontact3" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="title" id="defaultModalLabel">Taarifa Ya Faini</h6>
            </div>
            <?php echo form_open("admin/samehe_faini/{$customer->customer_id}"); ?>
            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-md-6 col-6">
                        <span>Jumla ya Faini </span>
                        <input type="text" style="color: red" readonly class="form-control"
                            value="<?php echo number_format($total_penart->total_penart); ?>.00" required>
                    </div>
                    <div class="col-md-6 col-6">
                        <span>Faini Aliyo lipa </span>
                        <input type="text" style="color: red" readonly class="form-control"
                            value="<?php echo number_format($total_deposit_penart->total_penart_paid); ?>.00" required>
                    </div>
                    <div class="col-md-12 col-12">
                        <span>Faini Iliyo Baki Kulipwa </span>
                        <input type="text" style="color: red" readonly class="form-control"
                            value="<?php echo number_format($total_penart->total_penart - $total_deposit_penart->total_penart_paid); ?>.00"
                            required>
                    </div>

                    <input type="hidden" value="<?php echo $customer_loan->loan_id; ?>" name="loan_id">
                    <input type="hidden" value="<?php echo $customer->customer_id; ?>" name="customer_id">
                    <input type="hidden" value="<?php echo $customer->comp_id; ?>" name="comp_id">
                    <input type="hidden" value="<?php echo $customer->blanch_id; ?>" name="blanch_id">


                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Samehe</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Funga</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>