<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Sends the scheduled WhatsApp PDF reports (Admin > Simamia Taarifa).
// Command line only. Run every minute (or every few minutes):
//   * * * * * cd /var/www/html/evamo && php index.php notify_cron >> application/logs/notify_cron.log 2>&1
class Notify_cron extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) { show_404(); }
    }

    public function index()
    {
        // Reports are written in Swahili.
        $this->lang->load('menu', 'kiswahili');
        $this->load->helper(array('language', 'notify'));
        if (!$this->db->table_exists('tbl_notify_sub')) { return; }
        $lock = fopen(sys_get_temp_dir() . '/notify_cron.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) { return; }   // previous run still busy
        foreach (notify_run_due_reports() as $d) {
            echo date('Y-m-d H:i:s'), " sub {$d[0]} comp {$d[1]} {$d[2]}: {$d[3]}", ($d[4] !== '' ? " ({$d[4]})" : ''), "\n";
        }
        flock($lock, LOCK_UN);
    }
}
