<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Welcome extends CI_Controller {
	public function __construct(){
    parent::__construct();
    $lang = ($this->session->userdata('lang')) ?
    $this->session->userdata('lang') : config_item('language');
    $this->lang->load('menu',$lang);
}
	public function index(){
		$this->load->model('queries');
		$this->load->view('home/index');
	}

	// 	public function forgot_password(){
	// 	$this->load->view('home/forgot_password');
	// }

	public function create_company(){
		$this->form_validation->set_rules('region_id','region','required');
		$this->form_validation->set_rules('comp_name','company name','required');
		$this->form_validation->set_rules('comp_phone','company phone number','required');
		$this->form_validation->set_rules('adress','adress','required');
		$this->form_validation->set_rules('comp_number','Registration number','required');
		$this->form_validation->set_rules('comp_email','company Email','required');
		$this->form_validation->set_rules('sms_status','sms','required');
		$this->form_validation->set_rules('password','password','required');
		$this->form_validation->set_error_delimiters('<div class="text-danger">','</div>');
		if ($this->form_validation->run() ) {
		     $data = $this->input->post();
		     $data['password'] = sha1($this->input->post('password'));
		      //   echo "<pre>";
		      // print_r($data);
		      // echo "</pre>";
		      //      exit();
		     $this->load->model('queries');
		      if ($this->queries->insert_company_data($data)) {
		           $this->session->set_flashdata('massage','Your Company Registration Successfully ');
		      }else{
		      	 $this->session->set_flashdata('error','Data Failed');
		      }
		      return redirect('welcome/register');
		}
		$this->register();
	}

	public function login(){
		return redirect('welcome/employee_login');
	}


	public function  register(){
		$this->load->model('queries');
		$region = $this->queries->get_region();
		$this->load->view('home/register',['region'=>$region]);
	}



   // Old company login URL: the one login form handles everyone now.
	public function signin(){
		return $this->Employee_signin();
	}
	// The one login page for everyone: company admins, admin employees
	// (position 22) and officers. Where the user lands depends on who they are,
	// never on the form: Admin and Oficer controllers check the session.
	public function employee_login(){
		if ($this->session->userdata('role') === 'admin' || (string) $this->session->userdata('position_id') === '22') {
			return redirect('admin/index');
		}
		if ($this->session->userdata('empl_id')) {
			return redirect('oficer/index');
		}
		$this->load->view('home/login');
	}

	// POST phone + password. Tries the employee account first, then the company
	// (admin) account with the same phone.
	public function Employee_signin(){
		if ($this->input->method() !== 'post') {
			return redirect('welcome/employee_login');
		}
		$phone = trim((string) ($this->input->post('phone') ?: ($this->input->post('empl_no') ?: $this->input->post('comp_phone'))));
		$password = (string) $this->input->post('password');
		if ($phone === '' || $password === '') {
			$this->session->set_flashdata('mass', $this->lang->line('invalid_account_menu'));
			$this->session->set_flashdata('login_phone', $phone);
			return redirect('welcome/employee_login');
		}
		$phones = $this->login_phone_variants($phone);

		// 1. Employee (officer, or admin employee with position 22).
		$user = $this->db->where_in('empl_no', $phones)->order_by('empl_id', 'ASC')->get('tbl_employee')->row();
		if ($user && $this->password_ok($password, $user->password)) {
			if ($user->empl_status !== 'open') {
				return $this->login_failed('blocked_menu', $phone);
			}
			$this->start_session(array(
				'empl_id' => $user->empl_id,
				'comp_id' => $user->comp_id,
				'blanch_id' => $user->blanch_id,
				'username' => $user->username,
				'empl_name' => $user->empl_name,
				'position_id' => $user->position_id,
			));
			return redirect((string) $user->position_id === '22' ? 'admin/index' : 'oficer/index');
		}

		// 2. Company account (the owner / admin of the company).
		$company = $this->db->where_in('comp_phone', $phones)->where('role', 'admin')->get('tbl_company')->result();
		foreach ($company as $c) {
			if (!$this->password_ok($password, $c->password)) { continue; }
			if ($c->comp_status !== 'open') {
				return $this->login_failed('blocked_menu', $phone);
			}
			$this->start_session(array(
				'comp_id' => $c->comp_id,
				'comp_phone' => $c->comp_phone,
				'comp_number' => $c->comp_number,
				'comp_name' => $c->comp_name,
				'role' => $c->role,
			));
			return redirect('admin/index');
		}

		return $this->login_failed('invalid_account_menu', $phone);
	}

	// Phone as typed plus the stored format (0XXXXXXXXX) from 255/+255/7XX input.
	private function login_phone_variants($phone){
		$out = array($phone);
		$d = preg_replace('/[^0-9]/', '', $phone);
		if ($d !== '') { $out[] = $d; }
		if (preg_match('/^255([0-9]{9})$/', $d, $m)) { $out[] = '0' . $m[1]; }
		if (preg_match('/^[67][0-9]{8}$/', $d)) { $out[] = '0' . $d; }
		if (preg_match('/^0([0-9]{9})$/', $d, $m)) { $out[] = '255' . $m[1]; }
		return array_values(array_unique($out));
	}

	// bcrypt ($2y$) or the old SHA1 hashes.
	private function password_ok($plain, $hash){
		$hash = (string) $hash;
		if ($hash === '') { return false; }
		if (preg_match('/^\$2y\$/', $hash)) { return password_verify($plain, $hash); }
		return hash_equals($hash, sha1($plain));
	}

	// Signs the user in on a clean session: nothing from a previous user (e.g. an
	// admin's "role") may carry over, and the session id changes.
	private function start_session(array $data){
		$this->clear_login_session();
		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata($data);
		$this->session->set_flashdata('massage', $this->lang->line('login_menu'));
	}

	// Removes every login key, keeps the chosen language.
	private function clear_login_session(){
		$keep = array('lang', '__ci_last_regenerate', '__ci_vars');
		foreach (array_keys((array) $this->session->userdata()) as $k) {
			if (!in_array($k, $keep, true)) { $this->session->unset_userdata($k); }
		}
	}

	private function login_failed($lang_key, $phone){
		sleep(1); // slows down password guessing
		$this->session->set_flashdata('mass', $this->lang->line($lang_key));
		$this->session->set_flashdata('login_phone', $phone);
		return redirect('welcome/employee_login');
	}

	 public function get_reminder_smsData(){
       	 $date = date("Y-m-d");
         $front = date('Y-m-d 23:59', strtotime('+1 day', strtotime($date)));
         // print_r($front);
         //    exit();
       	$data = $this->db->query("SELECT * FROM tbl_loans l  JOIN tbl_company ca ON ca.comp_id = l.comp_id WHERE l.loan_status = 'withdrawal'  AND l.return_date = '$front'");
       	    //echo "<pre>";
       	 $loans = $data->result();
       	      //exit();
       	  foreach($loans as $all_loans){
             //echo "<br>";
        	    //echo $all_loans->loan_id;
        	    //echo "<br>";
        	     //exit();
        	 $this->send_automatic_sms($all_loans->loan_id);
       	   }   
       }

       public function send_automatic_sms($loan_id){
       	$this->load->model('queries');
       	$data_loan = $this->queries->get_reminder_loan($loan_id);
       	 if (!empty($data_loan)) {
       	 	$phone_number = $data_loan->phone_no;
       	 	$comp_name = $data_loan->comp_name;
       	 	   // print_r($phone_number);
       	 	   // print_r($comp_name);
       	 	             //exit();
       	 	  $sms = $comp_name.' Inakukumbusha kulipa rejesho lako siku ya kesho Ahsante ';
            $massage = $sms;
            $phone = $phone_number;
            $this->sendsms($phone,$massage,$data_loan->comp_id);
       	 }
       }





       //begin withdrawal function
	//withdrow auto matic time
	public function get_autodata(){
      $data = $this->db->query("SELECT * FROM tbl_loans WHERE loan_status = 'withdrawal'");
      $all_loans = $data->result();
        foreach($all_loans as $loan){
        	  //  echo "<br>";
        	  //  echo $loan->loan_id;
        	  //   echo "<br>";
        	  // exit();
      $this->withdraw_automatic_loan($loan->loan_id);
        }

      }

      // public 
       public function withdraw_automatic_loan($loan_id){
      	ini_set("max_execution_time", 3600);
      	$this->load->model('queries');
      	$loan_data = $this->queries->get_loan_LoandataAutomatic($loan_id);
         if (!empty($loan_data)) {
      	  $loan_id = $loan_data->loan_id;
      	  $comp_id = $loan_data->comp_id;
      	  $category_id = $loan_data->category_id;
      	  $loan_aprove = $loan_data->loan_aprove;
      	  $session = $loan_data->session;
      	  $balance = $loan_data->balance;
      	  $description = $loan_data->description;
      	  $comp_id = $loan_data->comp_id;
      	  $blanch_id = $loan_data->blanch_id;
      	  $customer_id = $loan_data->customer_id;
      	  $group_id = $loan_data->group_id;
      	  $loan_status = $loan_data->loan_status;
      	  $loan_end_date = $loan_data->loan_end_date;
      	  $depost = $loan_data->depost;
      	  $restoration = $loan_data->restration;
      	  $loan_int = $loan_data->loan_int;
      	  $kumaliza = $depost;
      	    // print_r($loan_int);
      	    //      exit();
      	  $day = $loan_data->day;
      	  $renew_loan = $loan_data->renew_loan;
      	  $disburse_day = $loan_data->disburse_day;
      	  $dis_date = $loan_data->dis_date;
      	  //$rtn_date = $loan_data->rtn_date;
      	  $return_date = $loan_data->return_date;

      	  $old_balance_data = $balance;

      	  $interest_formular = $loan_data->interest_formular;
      	  $day = $loan_data->day;
      	  $interest = $interest_formular /100 * $loan_aprove;
      	  $total_loan_interest = $interest + $loan_aprove;

      	  $totalloan =  $loan_int;
			// print_r($totalloan);
			// exit();
      	  $total_session = $session;
      	  $time_return = $total_session;

      	  //$loan_returnday = $totalloan / $time_return;

      	  $loan_returnday = $restoration;

      	  $loanreturn = $loan_returnday;
           
      	  $withdraw_ba = $old_balance_data - $loanreturn;
      	  $remain = $withdraw_ba;
      	  $chukua_chote = $old_balance_data - $old_balance_data;

      	  //@$penart_category_loan = $this->queries->get_penart_category_comp($comp_id);
            
      	  // if (@$penart_category_loan->penart_category == 'LOAN PRODUCT') {
      	  // @$penart_loan_product = $this->queries->get_penart_byloan_product($comp_id,$category_id);
      	  // $penart_value_data = @$penart_loan_product->penart_value;

      	  // }elseif(@$penart_category_loan->penart_category == 'GENERAL') {
      	  //  @$penart_value_general = $this->queries->get_penart_general_loan($comp_id);
      	  //  $penart_value_data = @$penart_value_general->penart_value;
      	  //  }

      	//   $today = date("Y-m-d 23:59");
		$today = date("Y-m-d", strtotime("+1 day"));
      	//   $today = date("Y-m-d");
      	  @$loans = $this->queries->get_sum_loandepost($loan_id);
      	  $depost_data = @$loans->depos;
      	  $rem = $totalloan - $depost_data;
      	    //   print_r($rem);
      	    //    exit();
      	  //loan penart by samwel
      	   $penart_data = $loan_data->penat_status;
      	   $penart_status = $penart_data;
      	   // Approved "Ruhusa ya Faini": the missed installment still becomes arrears,
      	   // but no penalty is charged for the covered day(s).
      	   if ($penart_status == 'YES' && $this->penalty_leave_approved($loan_id, $return_date)) {
      	       $penart_status = 'NO';
      	   }
      	   $action_penart = $loan_data->action_penart;
      	   $action = $action_penart;
      	   $penart_value = $loan_data->penart;
      	   $money_value = $penart_value;
      	   $restoration_loan = $loan_data->restration;
      	   $lejesho = $restoration_loan;
      	   // Penalty settings (admin/penart_setting, migration step 12).
      	   // Per loan product: that product's penalty, else the general one.
      	   if (@$loan_data->penalty_mode === 'product' && @$loan_data->penalty_type !== null && @$loan_data->penalty_type !== '') {
      	       $action = $loan_data->penalty_type;
      	       $money_value = (float) $loan_data->penalty_value;
      	   }
      	   // Customer paid part of the instalment: no penalty that day when the company says so
      	   // (the unpaid part still becomes arrears as before).
      	   if (isset($loan_data->charge_partial) && !(int) $loan_data->charge_partial && $old_balance_data > 0 && $old_balance_data < $loanreturn) {
      	       $penart_status = 'NO';
      	   }
           
      	   //asilimia lejesho
      	   $percent_calc = $money_value / 100 * $lejesho;
            
           if ($old_balance_data >= $loanreturn) {
      	       $sua = 0;
      	  
      	   }elseif($old_balance_data == 0){
      	   	    $sua = 0;
      	   }elseif($loanreturn >= $old_balance_data) {
      	   	$sua = $loanreturn - $old_balance_data;
            }
             
             if ($renew_loan == FALSE) {
            $instalment = $day * 1;
             }else{
            $instalment = $day * $renew_loan;
            }

           @$loan_balance_check = $this->queries->get_Desc_balance($loan_id);
           $pay_balance_check = @$loan_balance_check->balance;
           $reamain_kulipwa = $lejesho - $pay_balance_check;

            @$deni_ckeck = $this->queries->check_loan_pending($loan_id);
            $total_pend = @$deni_ckeck->total_pend;
            $deni_baki = $total_pend + $reamain_kulipwa;

                 if($loan_end_date <= $today and $loan_status == 'withdrawal'){
                  $this->insert_outStandLoan($comp_id,$blanch_id,$loan_id,$group_id,$customer_id,$rem,$group_id);
                  	$this->update_loastatus_outstand($loan_id);
                  	$this->update_customer_status_out($customer_id);
                  	$this->update_recovery($loan_id);
                    }elseif($depost_data === $totalloan){
                    $this->update_loastatus($loan_id);
                    $this->insert_loan_kumaliza($comp_id,$blanch_id,$customer_id,$loan_id,$kumaliza,$group_id);
                    //$this->update_shedure_paid($loan_id);
                    $this->update_customer_status($customer_id);
                       	//echo"tayali";
                       }elseif($return_date == NULL){
                       	//echo "bado sana";
                    }elseif($return_date <= $today){
                    if($old_balance_data < $loanreturn and $penart_status == 'YES' and $action == 'MONEY VALUE'){ 
                    	//insert penart money value
                    	//echo "penati ya hela";
                   $this->insert_loanPenart_moneyValue($comp_id,$blanch_id,$customer_id,$loan_id,$money_value,$group_id);
                   $this->witdrow_balanceAutoYote($loan_id,$comp_id,$blanch_id,$customer_id,$old_balance_data,$chukua_chote,$description,$group_id);
                       // insert pending loan
                   $this->insert_pending_data($comp_id,$blanch_id,$customer_id,$loan_id,$totalloan,$day,$loanreturn,$old_balance_data,$group_id);
                   if ($total_pend == TRUE || $total_pend == '0') {
                   $this->update_pending_total($loan_id,$deni_baki);
                   }elseif ($total_pend == FALSE) {
                   $this->insert_pending_total($comp_id,$customer_id,$blanch_id,$loan_id,$reamain_kulipwa);	
                   }
                   //insert customer report money value
                   $this->insert_loan_pending_report($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$money_value,$group_id);
                   //$this->update_shedure_notpaid($loan_id);
                       //echo "anadaiwa";
                   }elseif($old_balance_data < $loanreturn and $penart_status == 'YES' and $action == 'PERCENTAGE VALUE'){
                   //	echo "penati ya asilimia";
                   	//insert loanpenart percentage value
                   $this->insert_loanPenart_percentage_Value($comp_id,$blanch_id,$customer_id,$loan_id,$percent_calc,$group_id);
                   $this->witdrow_balanceAutoYote($loan_id,$comp_id,$blanch_id,$customer_id,$old_balance_data,$chukua_chote,$description,$group_id);
                   	   //insert pending loan
                   $this->insert_pending_data($comp_id,$blanch_id,$customer_id,$loan_id,$totalloan,$day,$loanreturn,$old_balance_data,$group_id);
                   if ($total_pend == TRUE || $total_pend == '0') {
                   $this->update_pending_total($loan_id,$deni_baki);
                   }elseif ($total_pend == FALSE) {
                   $this->insert_pending_total($comp_id,$customer_id,$blanch_id,$loan_id,$reamain_kulipwa);	
                   }
                   	   //update return date
                      //insert customer report percentage value
                   $this->insert_loan_pending_reportPercentage_value($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$percent_calc,$group_id);
                   //$this->update_shedure_notpaid($loan_id);
                   }elseif($old_balance_data < $loanreturn and $penart_status == 'NO'){
                   	 //echo "hakuna penart";
                   	 //insert loan penart
                   $this->insert_pending_data($comp_id,$blanch_id,$customer_id,$loan_id,$totalloan,$day,$loanreturn,$old_balance_data,$group_id);
                    //insert customer report no penart 
                   $this->insert_loan_penart_free($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$group_id);
                   $this->witdrow_balanceAutoYote($loan_id,$comp_id,$blanch_id,$customer_id,$old_balance_data,$chukua_chote,$description,$group_id);
                   if ($total_pend == TRUE || $total_pend == '0') {
                   $this->update_pending_total($loan_id,$deni_baki);
                   }elseif ($total_pend == FALSE) {
                   $this->insert_pending_total($comp_id,$customer_id,$blanch_id,$loan_id,$reamain_kulipwa);	
                   }
                   //$this->update_shedure_notpaid($loan_id);
                   
                   }if($old_balance_data >= $loanreturn){
                   	  //echo "makato yanaendelea";
                    $this->witdrow_balanceAuto($loan_id,$comp_id,$blanch_id,$customer_id,$loanreturn,$remain,$description,$group_id);
                    $this->insert_loan_penartPaid($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$group_id); 
                    //$this->update_shedure_paid($loan_id); 
                    }
                    //ilinitesa sana hii update return time
                    $this->update_returntime($loan_id,$instalment,$dis_date);
                    }
                  }
                 }

                 // elseif($old_balance_data < $loanreturn){
                 // {
                 //    }
    
          //update return date
// True when an admin approved a penalty leave covering the installment date
// (or today, when the job runs late for an earlier installment).
private function penalty_leave_approved($loan_id, $return_date){
    if (!$this->db->table_exists('tbl_penalty_leave')) { return false; }
    $days = array_unique(array_filter(array(substr((string) $return_date, 0, 10), date('Y-m-d'))));
    foreach ($days as $d) {
        $hit = $this->db->where('loan_id', (int) $loan_id)->where('status', 'approved')
            ->where('date_from <=', $d)->where('date_to >=', $d)
            ->count_all_results('tbl_penalty_leave');
        if ($hit) { return true; }
    }
    return false;
}

public function update_returntime($loan_id,$instalment,$dis_date){
$now = date("Y-m-d H:i");
$someDate = DateTime::createFromFormat("Y-m-d H:i",$now);
$someDate->add(new DateInterval('P'.$instalment.'D'));
     $return_data = $someDate->format("Y-m-d 23:59");
     $rtn = $someDate->format("Y-m-d");
$sqldata="UPDATE `tbl_loans` SET `dis_date`='$now',`return_date`= '$return_data',`date_show`='$rtn',`dep_status`='open' WHERE `loan_id`= '$loan_id'";
  $query = $this->db->query($sqldata);
   return true;
}



     public function update_customer_status_out($customer_id){
     $sqldata="UPDATE `tbl_customer` SET `customer_status`= 'out' WHERE `customer_id`= '$customer_id'";
     $query = $this->db->query($sqldata);
     return true;
     }

      public function update_recovery($loan_id){
       //$today = date("Y-m-d");
     $sqldata="UPDATE `tbl_pending_total` SET `total_pend`= '0' WHERE `loan_id`= '$loan_id'";
     $query = $this->db->query($sqldata);
     return true;	
      }

      public function update_pending_total($loan_id,$deni_baki){
      //$today = date("Y-m-d");
     $sqldata="UPDATE `tbl_pending_total` SET `total_pend`= '$deni_baki' WHERE `loan_id`= '$loan_id'";
     $query = $this->db->query($sqldata);
     return true;	
      }

      public function insert_pending_total($comp_id,$customer_id,$blanch_id,$loan_id,$reamain_kulipwa){
      	$date = date("Y-m-d");
         $this->db->query("INSERT INTO  tbl_pending_total (`comp_id`,`customer_id`,`blanch_id`,`loan_id`,`total_pend`,`date`) VALUES ('$comp_id','$customer_id','$blanch_id','$loan_id','$reamain_kulipwa','$date')");	
        }

     public function update_shedure_paid($loan_id){
     $today = date("Y-m-d");
     //$today = date("2022-02-16");
     $sqldata="UPDATE `tbl_test_date` SET `date_status`= 'paid' WHERE `loan_id`= '$loan_id' AND `date` ='$today'";
    // print_r($sqldata);
    //    exit();
     $query = $this->db->query($sqldata);
     return true;	
     }


     public function update_shedure_notpaid($loan_id){
     $today = date("Y-m-d");
     //$today = date("2022-02-16");
     $sqldata="UPDATE `tbl_test_date` SET `date_status`= 'not paid' WHERE `loan_id`= '$loan_id' AND `date` ='$today'";
    // print_r($sqldata);
    //    exit();
     $query = $this->db->query($sqldata);
     return true;	
     }

         //update customer status
public function update_customer_status($customer_id){
$sqldata="UPDATE `tbl_customer` SET `customer_status`= 'close' WHERE `customer_id`= '$customer_id'";
    // print_r($sqldata);
    //    exit();
  $query = $this->db->query($sqldata);
   return true;
}

   //insert penart in fixed amount by samwel damian
           public function insert_loanPenart_moneyValue($comp_id,$blanch_id,$customer_id,$loan_id,$money_value,$group_id){
    	$day_penart = date("Y-m-d H:i");
    $this->db->query("INSERT INTO tbl_store_penalt (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`total_penart`,`penart_day`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$money_value','$day_penart','$group_id')");
       }  

       //insert penart in percentage by samwel damian
     public function insert_loanPenart_percentage_Value($comp_id,$blanch_id,$customer_id,$loan_id,$percent_calc,$group_id){
    	$day_penart = date("Y-m-d H:i");
    $this->db->query("INSERT INTO tbl_store_penalt (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`total_penart`,`penart_day`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$percent_calc','$day_penart','$group_id')");
       }
      //insert receivable pending penart report yes/money value
       public function insert_loan_pending_report($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$money_value,$group_id){
       	$report_day = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`penart_amount`,`rep_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$loanreturn','$sua','$money_value','$report_day','$group_id')");
       }

         //insert receivable pending penart report yes/percentage value
       public function insert_loan_pending_reportPercentage_value($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$percent_calc,$group_id){
       	$report_day = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`penart_amount`,`rep_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$loanreturn','$sua','$percent_calc','$report_day','$group_id')");
       }



       //insert loan free penart
       public function insert_loan_penart_free($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua,$group_id){
       		$report_day = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`rep_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$loanreturn','$sua','$report_day','$group_id')");
       }

            //insert paid not penart
       public function insert_loan_penartPaid($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$group_id){
       		$report_day = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`rep_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$loanreturn','$loanreturn','$report_day','$group_id')");
       }

               //insert paid kumaliza
       public function insert_loan_kumaliza($comp_id,$blanch_id,$customer_id,$loan_id,$kumaliza,$group_id){
       		$report_day = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`rep_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$kumaliza','$kumaliza','$report_day','$group_id')");
       }

  //insert pending report by samwel
       public function insert_pending_data($comp_id,$blanch_id,$customer_id,$loan_id,$totalloan,$day,$loanreturn,$old_balance_data,$group_id){
    $day_pend = date("Y-m-d");
    $someDate = DateTime::createFromFormat("Y-m-d",$day_pend);
    $someDate->add(new DateInterval("P1D"));
    $action = $someDate->format("Y-m-d");
    $this->db->query("INSERT INTO tbl_loan_pending (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`total_loan`,`return_day`,`return_total`,`pend_date`,`action_date`,`group_id`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$totalloan','$day','$loanreturn'-$old_balance_data,'$day_pend','$action','$group_id')");
      }


             //insert paid customer report and  penart status  No
     public function insert_loan_customer_report_loanStatusNo($comp_id,$blanch_id,$customer_id,$loan_id,$loanreturn,$sua){
       		$report_day = date("Y-m-d");
      $this->db->query("INSERT INTO tbl_customer_report (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`recevable_amount`,`pending_amount`,`rep_date`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$loanreturn','$sua','$report_day')");
       }

       public function insert_outStandLoan($comp_id,$blanch_id,$loan_id,$group_id,$customer_id,$rem){
       	$out_day = date("Y-m-d");
        $this->db->query("INSERT INTO tbl_outstand_loan (`comp_id`,`blanch_id`,`customer_id`,`loan_id`,`group_id`,`outstand_date`,`remain_amount`) VALUES ('$comp_id','$blanch_id','$customer_id','$loan_id','$group_id','$out_day','$rem')");

       }

         //update loan out_stand
    public function update_loastatus_outstand($loan_id){
  $sqldata="UPDATE `tbl_loans` SET `loan_status`= 'out' WHERE `loan_id`= '$loan_id'";
    // print_r($sqldata);
    //    exit();
  $query = $this->db->query($sqldata);
   return true;
}

          //update loan status
  public function update_loastatus($loan_id){
  $sqldata="UPDATE `tbl_loans` SET `loan_status`= 'done' WHERE `loan_id`= '$loan_id'";
    // print_r($sqldata);
    //    exit();
  $query = $this->db->query($sqldata);
   return true;
  }


  public function witdrow_balanceAuto($loan_id,$comp_id,$blanch_id,$customer_id,$loanreturn,$remain,$description,$group_id){
    $date = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_pay (`loan_id`,`blanch_id`,`comp_id`,`customer_id`,`withdrow`,`balance`,`description`,`auto_date`,`group_id`,`date_data`) VALUES ('$loan_id','$blanch_id','$comp_id','$customer_id','$loanreturn','$remain','SYSTEM/LOAN RETURN','$date','$group_id','$date')");
         //echo "good data";
  }


      
    public function witdrow_balanceAutoYote($loan_id,$comp_id,$blanch_id,$customer_id,$old_balance_data,$chukua_chote,$description,$group_id){
    $date = date("Y-m-d");
    $this->db->query("INSERT INTO tbl_pay (`loan_id`,`blanch_id`,`comp_id`,`customer_id`,`withdrow`,`balance`,`description`,`auto_date`,`group_id`,`date_data`) VALUES ('$loan_id','$blanch_id','$comp_id','$customer_id','$old_balance_data','$chukua_chote','SYSTEM/LOAN RETURN','$date','$group_id','$date')");
         //echo "good data";
    }

      //end withdrawal function


	public function admin_login(){
		return redirect('welcome/employee_login');
	}

	public function forgot_password(){
	$this->load->view('home/forgot_password');
	}

	public function search_phone_number(){
	$this->load->model('queries');
	$comp_phone = $this->input->post('comp_phone');
	$phone_data = $this->queries->search_phone($comp_phone);
	@$comp_id = $phone_data->comp_id;
	@$comp_data = $this->queries->view_com($comp_id);
	 // print_r($comp_data);
	 //         exit();
     $this->load->view('home/password',['phone_data'=>$phone_data,'comp_data'=>$comp_data]);
	}

	public function update_password($comp_id){
      $this->form_validation->set_rules('new_password','New pasword','required|matches[password]');
      $this->form_validation->set_rules('password','pasword','required');
      $this->form_validation->set_error_delimiters('<div class="text-danger">','</div>');
      if ($this->form_validation->run()) {
      	   //$data = $this->input->post();
      	   $data['password'] = sha1($this->input->post('password'));
      	   // print_r($data);
      	   //      exit();
      	   $this->load->model('queries');
      	  if ($this->queries->update_comppassword($comp_id,$data)) {
      	       $this->session->set_flashdata('massage','Password changed successfully');
      	   }else{
      	       $this->session->set_flashdata('error','Failed');

      	   }
      	   return redirect('welcome/search_phone_number');
      }
      $this->search_phone_number();
	}

	//super login

	public function super(){
		if ($this->session->userdata('super_admin_id') && $this->session->userdata('super_2fa')) { return redirect('super_admin/index'); }
		$this->load->view('home/super_admin');
	}

	// Super admin login, step 1: email + password. Step 2 (super_2fa) is the
	// authenticator app code; the first time, step 2 sets the app up.
	public function super_signin(){
		if ($this->input->method() !== 'post') { return redirect('welcome/super'); }
		$email = trim((string) $this->input->post('email'));
		$password = (string) $this->input->post('password');
		if ($email !== '' && $password !== '') {
			$user = $this->db->where('email', $email)->get('tbl_super_admin')->row();
			if ($user && $this->password_ok($password, $user->password)) {
				$this->clear_login_session();
				$this->session->sess_regenerate(TRUE);
				$this->session->set_userdata('super_pending', array('id' => (int) $user->admin_id, 'at' => time(), 'fails' => 0));
				$this->session->set_userdata('super_2fa_token', bin2hex(random_bytes(16)));
				return redirect('welcome/super_2fa');
			}
		}
		sleep(1);
		$this->session->set_flashdata('mass', 'Email au nenosiri si sahihi.');
		$this->session->set_flashdata('login_email', $email);
		return redirect('welcome/super');
	}

	// Super admin whose password was accepted in the last 10 minutes, or null.
	private function super_pending_user(){
		$p = $this->session->userdata('super_pending');
		if (!is_array($p) || empty($p['id']) || time() - (int) $p['at'] > 600) { return null; }
		return $this->db->where('admin_id', (int) $p['id'])->get('tbl_super_admin')->row();
	}

	private function super_2fa_fail($message){
		$p = (array) $this->session->userdata('super_pending');
		$p['fails'] = (int) (isset($p['fails']) ? $p['fails'] : 0) + 1;
		sleep(1);
		if ($p['fails'] >= 5) {
			$this->clear_login_session();
			$this->session->set_flashdata('mass', 'Umekosea code mara nyingi. Ingia upya.');
			return redirect('welcome/super');
		}
		$this->session->set_userdata('super_pending', $p);
		$this->session->set_flashdata('mass', $message);
		return redirect('welcome/super_2fa');
	}

	private function super_complete_login($user, $notice = null){
		$this->db->where('admin_id', $user->admin_id)->update('tbl_super_admin', array('last_login' => date('Y-m-d H:i:s')));
		$recovery = $this->session->userdata('super_recovery_show');
		$this->start_session(array(
			'super_admin_id' => $user->admin_id,
			'super_email' => $user->email,
			'super_2fa' => true,
		));
		if ($notice) { $this->session->set_flashdata('super_ok', $notice); }
		if ($recovery) {
			$this->session->set_userdata('super_recovery_show', $recovery);
			return redirect('welcome/super_recovery');
		}
		return redirect('super_admin/index');
	}

	// Step 2: enter the authenticator code (or set the app up the first time).
	public function super_2fa(){
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
		$this->load->helper('totp');
		$user = $this->super_pending_user();
		if (!$user) {
			$this->clear_login_session();
			$this->session->set_flashdata('mass', 'Muda umeisha. Ingia upya.');
			return redirect('welcome/super');
		}
		$setup = !(int) $user->totp_enabled || !$user->totp_secret;
		if ($setup && !$this->session->userdata('super_setup_secret')) {
			$this->session->set_userdata('super_setup_secret', totp_new_secret());
		}
		$secret = $setup ? $this->session->userdata('super_setup_secret') : $user->totp_secret;

		if ($this->input->method() === 'post') {
			if (!hash_equals((string) $this->session->userdata('super_2fa_token'), (string) $this->input->post('token'))) {
				return $this->super_2fa_fail('Ombi si sahihi. Jaribu tena.');
			}
			$typed = trim((string) $this->input->post('code'));

			if ($setup) {
				$step = totp_verify($secret, $typed);
				if ($step === false) { return $this->super_2fa_fail('Code si sahihi. Hakikisha saa ya simu iko sahihi kisha weka code mpya.'); }
				list($plain, $hashes) = totp_recovery_codes();
				$this->db->where('admin_id', $user->admin_id)->update('tbl_super_admin', array(
					'totp_secret' => $secret, 'totp_enabled' => 1, 'totp_last_step' => $step, 'recovery_codes' => $hashes,
				));
				$this->session->set_userdata('super_recovery_show', $plain);
				return $this->super_complete_login($user);
			}

			if (preg_match('/[A-Za-z]/', $typed)) {
				$left = totp_use_recovery($user->recovery_codes, $typed);
				if ($left === false) { return $this->super_2fa_fail('Recovery code si sahihi au imeshatumika.'); }
				$this->db->where('admin_id', $user->admin_id)->update('tbl_super_admin', array('recovery_codes' => $left));
				return $this->super_complete_login($user, 'Umeingia kwa recovery code. Zimebaki ' . count(json_decode($left, true)) . '. Ukipoteza simu, ondoa authenticator ya zamani.');
			}

			$step = totp_verify($secret, $typed, $user->totp_last_step);
			if ($step === false) { return $this->super_2fa_fail('Code si sahihi au imeshatumika. Subiri code inayofuata.'); }
			// Only one login per code, even with two requests at the same time.
			$this->db->where('admin_id', $user->admin_id)
				->group_start()->where('totp_last_step IS NULL', null, false)->or_where('totp_last_step <', $step)->group_end()
				->update('tbl_super_admin', array('totp_last_step' => $step));
			if ($this->db->affected_rows() !== 1) { return $this->super_2fa_fail('Code imeshatumika. Subiri code inayofuata.'); }
			return $this->super_complete_login($user);
		}

		$this->load->view('home/super_2fa', array(
			'mode' => $setup ? 'setup' : 'verify',
			'secret' => $setup ? $secret : null,
			'uri' => $setup ? totp_uri($secret, $user->email) : null,
			'email' => $user->email,
			'token' => $this->session->userdata('super_2fa_token'),
			'recovery_left' => count(json_decode((string) $user->recovery_codes, true) ?: array()),
		));
	}

	// Recovery codes, shown once right after the authenticator was set up.
	public function super_recovery(){
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
		$codes = $this->session->userdata('super_recovery_show');
		if (!$this->session->userdata('super_2fa') || !$codes) { return redirect('super_admin/index'); }
		$this->session->unset_userdata('super_recovery_show');
		$this->load->view('home/super_2fa', array('mode' => 'recovery', 'codes' => $codes, 'email' => $this->session->userdata('super_email')));
	}


// ---- SMS reminders (restored) ----
public function Send_reminder_automatic(){
$today = date('Y-m-d');
$comp_id = 164;

$query = $this->db->query("
    SELECT * 
    FROM tbl_loans l 
    JOIN tbl_customer c ON l.customer_id = c.customer_id 
    WHERE l.comp_id = '$comp_id' 
    AND DATE(l.date_show) = '$today' 
    AND l.loan_status = 'withdrawal'
");

$result = $query->result();
	


	foreach ($result as $auto_reminders) {
	$this->send_reminder_auto_receivable($auto_reminders->comp_id,$auto_reminders->customer_id,$auto_reminders->loan_id);
	}

}



//send sms reminder Function
private function send_reminder_auto_receivable($comp_id,$customer_id,$loan_id){
    $this->load->model('queries');
    $data_sms = $this->queries->get_loan_reminder($customer_id);
    $loan_restoration = $this->queries->get_restoration_loan($loan_id);
    $compdata = $this->queries->get_companyData($comp_id);
    $comp_name = $compdata->comp_name;

	$phone = $data_sms->phone_no;
	$first_name = $data_sms->f_name;
	$midle_name = $data_sms->m_name;
	$last_name = $data_sms->l_name;

	$restoration = $loan_restoration->restration;
	$massage = 'Mpendwa Mteja, tunakukumbusha kulipa rejesho la Tsh ' . number_format($restoration) . 
           ' kwa ' . $comp_name . ' kabla ya saa 05:30 jioni ili kuepuka faini ya ucheleweshaji';

	//    echo "<pre>";
	// print_r($phone);
	//      exit();
	$this->sendsms($phone,$massage,$comp_id);
}



// 20:00
//send pending loan
public function Send_reminder_automatic_pending(){
$today = date('Y-m-d');
 $comp_id = 164;
$data = $this->db->query("SELECT * FROM tbl_loans l LEFT JOIN tbl_customer c ON c.customer_id = l.customer_id WHERE l.comp_id = '$comp_id' AND l.dep_status = 'open' AND l.date_show = '$today' AND l.loan_status = 'withdrawal'");
	$auto_reminder =  $data->result();

	foreach ($auto_reminder as $auto_reminders) {
	$this->send_reminder_auto_pending($auto_reminders->comp_id,$auto_reminders->customer_id,$auto_reminders->loan_id);
	}

}


private function send_reminder_auto_pending($comp_id,$customer_id,$loan_id){
    $this->load->model('queries');
    $data_sms = $this->queries->get_loan_reminder($customer_id);
    $loan_restoration = $this->queries->get_restoration_loan($loan_id);
    $compdata = $this->queries->get_companyData($comp_id);
    $comp_name = $compdata->comp_name;

	$phone = $data_sms->phone_no;
	$first_name = $data_sms->f_name;
	$midle_name = $data_sms->m_name;
	$last_name = $data_sms->l_name;

	$restoration = $loan_restoration->restration;
	$massage = ' Mteja Rejesho lako la leo Halijapokelewa '.' '. $comp_name .' '. 'Epuka Kuchajiwa  Faini Ya Kulaza Rejesho kwa Kutokulipa kwa Wakati Ahsante.';
	//    echo "<pre>";
	// print_r($phone);
	//      exit();
	$this->sendsms($phone,$massage,$comp_id);
}

// Sends an SMS with the token saved on Company Settings (see helpers/sms_helper.php).
private function sendsms($phone,$massage,$comp_id = null){
	$this->load->helper('sms');
	return sms_send($phone, $massage, $comp_id ?: $this->session->userdata('comp_id'));
}

	// Logout for everyone (company admin, admin employee, officer): clears the whole session.
	public function logout(){
		$this->clear_login_session();
		$this->session->sess_regenerate(TRUE);
		$this->session->set_flashdata('massage',$this->lang->line('logout_menu'));
		return redirect('welcome/employee_login');
	}

	public function empl_logout(){
		return $this->logout();
	}

	//super log out
	public function super_logout(){
		$this->clear_login_session();
		$this->session->sess_regenerate(TRUE);
		return redirect('welcome/super');
	}

		//general Manager log out
	public function general_manager_logout(){
		return $this->logout();
	}

	// public function test_month()
	// {
	// $day_data = 168;
	// $months = floor($day_data / 30);
 //  $days = $day_data-($months*30);
 //  echo  $months ."Months " . $days ."days";
	// }






}
