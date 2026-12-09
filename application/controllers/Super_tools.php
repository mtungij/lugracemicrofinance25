<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Command line tools for the super admin accounts (server access required):
 *   php index.php super_tools accounts       list super admin accounts
 *   php index.php super_tools password       set a new password (asks email + password)
 *   php index.php super_tools create         create a new super admin
 *   php index.php super_tools reset_2fa      remove the authenticator (next login sets it up again)
 */
class Super_tools extends CI_Controller {

	public function __construct() {
		parent::__construct();
		if (!is_cli()) { show_404(); }
	}

	public function index() {
		echo "Commands: accounts | password | create | reset_2fa\n";
		echo "Example:  php index.php super_tools password\n";
	}

	public function accounts() {
		$rows = $this->db->select('email, totp_enabled, last_login')->order_by('admin_id')->get('tbl_super_admin')->result();
		if (!$rows) { echo "No super admin accounts.\n"; return; }
		foreach ($rows as $u) {
			echo '  ' . $u->email
				. ($u->totp_enabled ? '  [authenticator on]' : '  [no authenticator]')
				. ($u->last_login ? '  last login ' . $u->last_login : '') . "\n";
		}
	}

	public function password() {
		$this->accounts();
		$email = $this->ask('Email: ');
		$user = $this->db->where('email', $email)->get('tbl_super_admin')->row();
		if (!$user) { echo "Super admin not found: {$email}\n"; exit(1); }
		$pass = $this->ask_new_password();
		$this->db->where('admin_id', $user->admin_id)->update('tbl_super_admin', array('password' => password_hash($pass, PASSWORD_DEFAULT)));
		echo "Password changed for {$user->email}.\n";
	}

	public function create() {
		$email = $this->ask('New super admin email: ');
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { echo "Invalid email.\n"; exit(1); }
		if ($this->db->where('email', $email)->count_all_results('tbl_super_admin')) { echo "That email already exists. Use: php index.php super_tools password\n"; exit(1); }
		$pass = $this->ask_new_password();
		$this->db->insert('tbl_super_admin', array('email' => $email, 'password' => password_hash($pass, PASSWORD_DEFAULT)));
		echo "Super admin {$email} created. Log in at welcome/super; the first login sets up the authenticator.\n";
	}

	public function reset_2fa() {
		$this->accounts();
		$email = $this->ask('Email: ');
		$user = $email !== '' ? $this->db->where('email', $email)->get('tbl_super_admin')->row() : null;
		if (!$user) { echo "Super admin not found: {$email}\n"; exit(1); }
		$this->db->where('admin_id', $user->admin_id)->update('tbl_super_admin', array(
			'totp_secret' => null, 'totp_enabled' => 0, 'totp_last_step' => null, 'recovery_codes' => null,
		));
		echo "Authenticator removed for {$user->email}. Next login will set it up again.\n";
	}

	private function ask($prompt, $hidden = false) {
		echo $prompt;
		$tty = $hidden && function_exists('stream_isatty') && @stream_isatty(STDIN);
		if ($tty) { shell_exec('stty -echo'); }
		$v = fgets(STDIN);
		if ($tty) { shell_exec('stty echo'); echo "\n"; }
		return trim((string) $v);
	}

	private function ask_new_password() {
		$p1 = $this->ask('New password (min 10 characters): ', true);
		if (strlen($p1) < 10) { echo "Password too short.\n"; exit(1); }
		$p2 = $this->ask('Repeat password: ', true);
		if (!hash_equals($p1, $p2)) { echo "Passwords do not match.\n"; exit(1); }
		return $p1;
	}
}
