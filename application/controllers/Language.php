<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Language extends CI_Controller {

    public function kiswahili(){
		$this->session->set_userdata('lang','kiswahili');
		$this->go_back();
	}

	public function english(){
		$this->session->set_userdata('lang','english');
		$this->go_back();
	}

	// Return to the page the user came from (same site only), else the home route.
	private function go_back(){
		$this->load->library('user_agent');
		$ref = $this->agent->referrer();
		if ($ref && strpos($ref, base_url()) === 0) {
			redirect($ref, 'refresh');
		}
		redirect('/', 'refresh');
	}

}
