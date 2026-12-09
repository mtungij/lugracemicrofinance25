<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Customer side of branch subscriptions: the "system locked" page and the
 * activation code form. Open to any logged-in user of a company.
 */
class Subscription extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $lang = $this->session->userdata('lang') ? $this->session->userdata('lang') : config_item('language');
        $this->lang->load('menu', $lang);
        $this->load->helper('subscription');
        if (!$this->session->userdata('comp_id')) {
            redirect('welcome/employee_login');
            exit;
        }
    }

    private function home_url() {
        $is_admin = $this->session->userdata('role') === 'admin' || (string) $this->session->userdata('position_id') === '22';
        return $is_admin ? 'admin/index' : 'oficer/index';
    }

    private function token() {
        $t = $this->session->userdata('sub_token');
        if (!$t) {
            $t = bin2hex(random_bytes(16));
            $this->session->set_userdata('sub_token', $t);
        }
        return $t;
    }

    public function index() { return $this->locked(); }

    public function locked() {
        $status = sub_session_status();
        $comp = $this->db->select('comp_name, comp_phone')->where('comp_id', (int) $this->session->userdata('comp_id'))->get('tbl_company')->row();
        $this->load->view('subscription/locked', array(
            'status'   => $status,
            'company'  => $comp,
            'token'    => $this->token(),
            'home_url' => $this->home_url(),
        ));
    }

    public function activate() {
        if ($this->input->method() !== 'post') { return redirect('subscription/locked'); }
        $token = (string) $this->input->post('token');
        if (!hash_equals($this->token(), $token)) {
            $this->session->set_flashdata('sub_error', lang('ui_sub_code_invalid'));
            return redirect('subscription/locked');
        }

        // At most 5 wrong codes per 15 minutes per session.
        $fails = (array) $this->session->userdata('sub_fails');
        $fails = array_values(array_filter($fails, function ($t) { return $t > time() - 900; }));
        if (count($fails) >= 5) {
            $this->session->set_flashdata('sub_error', lang('ui_sub_too_many'));
            return redirect('subscription/locked');
        }

        $who = $this->session->userdata('empl_id')
            ? 'empl:' . $this->session->userdata('empl_id') . ' ' . $this->session->userdata('empl_name')
            : 'company:' . $this->session->userdata('comp_id');
        $res = sub_redeem_code((int) $this->session->userdata('comp_id'), $this->input->post('code'), $who);

        if (!$res['ok']) {
            sleep(1);
            $fails[] = time();
            $this->session->set_userdata('sub_fails', $fails);
            $this->session->set_flashdata('sub_error', lang($res['error']));
            $this->session->set_flashdata('sub_code', (string) $this->input->post('code'));
            return redirect('subscription/locked');
        }

        $this->session->unset_userdata('sub_fails');
        $dates = array();
        foreach ($res['applied'] as $pair) { $dates[] = $pair[1]; }
        $until = $dates ? date('d/m/Y', strtotime(min($dates))) : '';
        $this->session->set_flashdata('sub_ok', sprintf(lang('ui_sub_activated'), $until));

        return redirect('subscription/locked');
    }
}
