<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mikoposoft owner area: branch subscriptions (monthly fee + due date) for every
 * company, activation codes and payment history. Login: welcome/super.
 */
class Super_admin extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('subscription');
		if (!$this->session->userdata('super_admin_id') || !$this->session->userdata('super_2fa')) {
			redirect('welcome/super');
			exit;
		}
		if ($this->input->method() === 'post' && !hash_equals($this->csrf(), (string) $this->input->post('token'))) {
			show_error('Ombi si sahihi. Pakia ukurasa upya kisha ujaribu tena.', 403);
		}
	}

	private function csrf() {
		$t = $this->session->userdata('super_token');
		if (!$t) {
			$t = bin2hex(random_bytes(16));
			$this->session->set_userdata('super_token', $t);
		}
		return $t;
	}

	private function render($view, array $data) {
		$data['token'] = $this->csrf();
		$data['super_email'] = $this->session->userdata('super_email');
		$this->load->view('super_admin/_layout', array('view' => $view, 'data' => $data));
	}

	private function company_or_404($comp_id) {
		$c = $this->db->where('comp_id', (int) $comp_id)->get('tbl_company')->row();
		if (!$c) { show_404(); }
		return $c;
	}

	/** Dashboard: every company with its branch subscription summary. */
	public function index() {
		$companies = $this->db->select('comp_id, comp_name, comp_phone, comp_status')->order_by('comp_name', 'ASC')->get('tbl_company')->result();
		$totals = array('companies' => count($companies), 'branches' => 0, 'active' => 0, 'due_soon' => 0, 'expired' => 0, 'free' => 0, 'monthly' => 0);
		foreach ($companies as $c) {
			$c->branches = sub_company_branches($c->comp_id);
			$c->counts = array('active' => 0, 'due_soon' => 0, 'expired' => 0, 'free' => 0);
			$c->monthly = 0;
			$c->next_due = null;
			foreach ($c->branches as $b) {
				$c->counts[$b->state]++;
				$totals[$b->state]++;
				$totals['branches']++;
				if ($b->enforce) { $c->monthly += $b->monthly_fee; }
				if ($b->enforce && $b->due_date && (!$c->next_due || $b->due_date < $c->next_due)) { $c->next_due = $b->due_date; }
			}
			$totals['monthly'] += $c->monthly;
		}
		$month_start = date('Y-m-01 00:00:00');
		$collected = $this->db->select_sum('amount')->where('status', 'used')->where('used_at >=', $month_start)->get('tbl_subscription_code')->row();
		$totals['collected'] = (float) ($collected ? $collected->amount : 0);

		$recent = $this->db->select('sc.*, c.comp_name')->from('tbl_subscription_code sc')
			->join('tbl_company c', 'c.comp_id = sc.comp_id', 'left')
			->order_by('sc.code_id', 'DESC')->limit(10)->get()->result();

		$this->render('super_admin/dashboard', array('companies' => $companies, 'totals' => $totals, 'recent' => $recent, 'branch_names' => $this->branch_names()));
	}

	/** One company: edit branch fees/dates, create codes, payment history. */
	public function company($comp_id = 0) {
		$company = $this->company_or_404($comp_id);
		$branches = sub_company_branches($company->comp_id);
		$codes = $this->db->where('comp_id', $company->comp_id)->order_by('code_id', 'DESC')->get('tbl_subscription_code')->result();
		$this->render('super_admin/company', array(
			'company' => $company, 'branches' => $branches, 'codes' => $codes,
			'branch_names' => $this->branch_names($company->comp_id),
			'new_code_id' => (int) $this->session->flashdata('new_code_id'),
		));
	}

	private function branch_names($comp_id = null) {
		if ($comp_id) { $this->db->where('comp_id', (int) $comp_id); }
		$out = array();
		foreach ($this->db->select('blanch_id, blanch_name')->get('tbl_blanch')->result() as $b) { $out[(int) $b->blanch_id] = $b->blanch_name; }
		return $out;
	}

	/** Saves fee, due date and enforce flag for every branch of a company. */
	public function save_branches($comp_id = 0) {
		$company = $this->company_or_404($comp_id);
		if ($this->input->method() !== 'post') { return redirect('super_admin/company/' . $company->comp_id); }
		$fees = (array) $this->input->post('fee');
		$dues = (array) $this->input->post('due');
		$enforce = (array) $this->input->post('enforce');
		$notes = (array) $this->input->post('note');
		$errors = array();
		$saved = 0;

		$this->db->trans_start();
		foreach ($this->db->where('comp_id', $company->comp_id)->get('tbl_blanch')->result() as $b) {
			$bid = (int) $b->blanch_id;
			if (!array_key_exists($bid, $fees)) { continue; }
			$fee_raw = str_replace(array(',', ' '), '', (string) $fees[$bid]);
			$due = trim((string) (isset($dues[$bid]) ? $dues[$bid] : ''));
			if ($fee_raw !== '' && (!is_numeric($fee_raw) || $fee_raw < 0)) { $errors[] = $b->blanch_name . ': ada si sahihi'; continue; }
			if ($due !== '' && !(preg_match('/^\d{4}-\d{2}-\d{2}$/', $due) && strtotime($due))) { $errors[] = $b->blanch_name . ': tarehe si sahihi'; continue; }
			$on = !empty($enforce[$bid]) ? 1 : 0;
			$row = array(
				'comp_id' => $company->comp_id,
				'monthly_fee' => $fee_raw === '' ? 0 : round((float) $fee_raw, 2),
				'due_date' => $due === '' ? null : $due,
				'enforce' => $on,
				'note' => substr(trim((string) (isset($notes[$bid]) ? $notes[$bid] : '')), 0, 255) ?: null,
			);
			if ($this->db->where('blanch_id', $bid)->count_all_results('tbl_branch_subscription')) {
				$this->db->where('blanch_id', $bid)->update('tbl_branch_subscription', $row);
			} else {
				$row['blanch_id'] = $bid;
				$this->db->insert('tbl_branch_subscription', $row);
			}
			$saved++;
		}
		$this->db->trans_complete();

		if ($errors) { $this->session->set_flashdata('super_error', implode(' · ', $errors)); }
		if ($saved) { $this->session->set_flashdata('super_ok', 'Mabadiliko ya matawi ' . $saved . ' yamehifadhiwa.'); }
		return redirect('super_admin/company/' . $company->comp_id . '#branches');
	}

	/** Records a payment as an activation code; optionally applies it right away. */
	public function create_code($comp_id = 0) {
		$company = $this->company_or_404($comp_id);
		if ($this->input->method() !== 'post') { return redirect('super_admin/company/' . $company->comp_id); }
		$valid = array_keys($this->branch_names($company->comp_id));
		$ids = array_values(array_intersect(array_map('intval', (array) $this->input->post('blanch_ids')), $valid));
		$months = (int) $this->input->post('months');
		$amount_raw = str_replace(array(',', ' '), '', (string) $this->input->post('amount'));
		$days = (int) $this->input->post('expires_days');
		$back = 'super_admin/company/' . $company->comp_id . '#codes';

		if (!$ids) { $this->session->set_flashdata('super_error', 'Chagua angalau tawi moja.'); return redirect($back); }
		if ($months < 1 || $months > 24) { $this->session->set_flashdata('super_error', 'Idadi ya miezi iwe kati ya 1 na 24.'); return redirect($back); }
		if ($amount_raw === '' || !is_numeric($amount_raw) || $amount_raw < 0) { $this->session->set_flashdata('super_error', 'Kiasi kilicholipwa si sahihi.'); return redirect($back); }
		$days = max(1, min(90, $days ?: 7));

		$this->db->trans_start();
		$code = sub_generate_code();
		$this->db->insert('tbl_subscription_code', array(
			'comp_id' => $company->comp_id,
			'code' => $code,
			'blanch_ids' => implode(',', $ids),
			'months' => $months,
			'amount' => round((float) $amount_raw, 2),
			'status' => 'pending',
			'note' => substr(trim((string) $this->input->post('note')), 0, 255) ?: null,
			'created_by' => (int) $this->session->userdata('super_admin_id'),
			'created_at' => date('Y-m-d H:i:s'),
			'expires_at' => date('Y-m-d H:i:s', strtotime('+' . $days . ' days')),
		));
		$code_id = (int) $this->db->insert_id();
		if ($this->input->post('apply_now')) {
			$row = $this->db->query('SELECT * FROM tbl_subscription_code WHERE code_id = ? FOR UPDATE', array($code_id))->row();
			sub_apply_code_row($row, 'super:' . $this->session->userdata('super_email'));
		}
		$this->db->trans_complete();

		if (!$this->db->trans_status()) { $this->session->set_flashdata('super_error', 'Imeshindikana kuhifadhi malipo.'); return redirect($back); }
		$this->session->set_flashdata('new_code_id', $code_id);
		$back = 'super_admin/company/' . $company->comp_id . '#newcode';
		$this->session->set_flashdata('super_ok', $this->input->post('apply_now')
			? 'Malipo yamerekodiwa na matawi yamewashwa moja kwa moja.'
			: 'Activation code imetengenezwa. Mtumie mteja ili aiweke kwenye mfumo.');
		return redirect($back);
	}

	public function cancel_code($code_id = 0) {
		if ($this->input->method() !== 'post') { return redirect('super_admin/index'); }
		$row = $this->db->where('code_id', (int) $code_id)->get('tbl_subscription_code')->row();
		if (!$row) { show_404(); }
		$this->db->where(array('code_id' => $row->code_id, 'status' => 'pending'))->update('tbl_subscription_code', array('status' => 'cancelled'));
		$this->session->set_flashdata($this->db->affected_rows() ? 'super_ok' : 'super_error',
			$this->db->affected_rows() ? 'Code ' . $row->code . ' imefutwa.' : 'Code hii haiwezi kufutwa (imeshatumika au imefutwa).');
		return redirect('super_admin/company/' . $row->comp_id . '#codes');
	}

	// ---- old company registration form (kept, now behind the super admin login)
	public function new_company() {
		$this->load->view('super_admin/comapany', array('token' => $this->csrf()));
	}

	public function register_company() {
		if ($this->input->method() !== 'post') { return redirect('super_admin/new_company'); }
		$fields = array('comp_name', 'comp_phone', 'adress', 'comp_number', 'comp_email', 'region_id', 'sms_status');
		$data = array();
		foreach ($fields as $f) {
			$v = $this->input->post($f);
			if ($v !== null) { $data[$f] = trim((string) $v); }
		}
		$data['password'] = sha1((string) $this->input->post('password'));
		$this->load->model('queries');
		$this->queries->insert_company_data($data);
		$this->session->set_flashdata('super_ok', 'Kampuni imesajiliwa.');
		return redirect('super_admin/index');
	}
}
