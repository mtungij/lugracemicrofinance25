<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Checks branch subscriptions and prints/logs a report (CLI only).
 *
 *   php index.php subscription_cron                 report for today
 *   php index.php subscription_cron index 2026-12-20 what the status will be on that date
 *
 * Locking itself happens live on every page load; this command only reports.
 * Cron (daily 00:05):
 *   5 0 * * * cd /var/www/html/evamo && php index.php subscription_cron >> application/logs/subscription_cron.log 2>&1
 */
class Subscription_cron extends CI_Controller {

	public function __construct() {
		parent::__construct();
		if (!is_cli()) { show_404(); }
		$this->load->helper('subscription');
	}

	public function index($date = null) {
		if (!sub_tables_ready()) { echo "Subscription tables missing. Run application/sql/2026-12-10_update.sql\n"; exit(1); }
		$today = date('Y-m-d');
		if ($date !== null) {
			if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) { echo "Date must be YYYY-MM-DD\n"; exit(1); }
		}
		$on = $date ?: $today;

		$rows = $this->db->select('s.*, b.blanch_name, c.comp_name, c.comp_phone')
			->from('tbl_branch_subscription s')
			->join('tbl_blanch b', 'b.blanch_id = s.blanch_id')
			->join('tbl_company c', 'c.comp_id = s.comp_id')
			->order_by('c.comp_name, b.blanch_name')->get()->result();

		$groups = array('expired' => array(), 'due_soon' => array(), 'active' => array(), 'free' => array());
		foreach ($rows as $r) {
			$r->state = sub_row_state($r, $on);
			$r->days = sub_days_left($r->due_date, $on);
			$groups[$r->state][] = $r;
		}
		$branches_total = (int) $this->db->count_all('tbl_blanch');

		echo str_repeat('=', 72) . "\n";
		echo 'Subscription check ' . date('Y-m-d H:i') . ($on !== $today ? "   (simulating {$on})" : '') . "\n";
		echo str_repeat('=', 72) . "\n";
		printf("Locked: %d   Due within %d days: %d   Paid: %d   Not set: %d (+%d branches with no row)\n\n",
			count($groups['expired']), SUB_WARN_DAYS, count($groups['due_soon']), count($groups['active']),
			count($groups['free']), max(0, $branches_total - count($rows)));

		$titles = array('expired' => 'LOCKED (unpaid)', 'due_soon' => 'DUE SOON');
		foreach ($titles as $k => $title) {
			if (!$groups[$k]) { continue; }
			echo $title . "\n";
			foreach ($groups[$k] as $r) {
				$when = $r->days < 0 ? abs($r->days) . ' days ago' : ($r->days === 0 ? 'today' : 'in ' . $r->days . ' days');
				printf("  %-28s %-22s due %s (%s)  fee %s\n",
					mb_strimwidth($r->comp_name, 0, 28, '…'), mb_strimwidth($r->blanch_name, 0, 22, '…'),
					date('d/m/Y', strtotime($r->due_date)), $when, sub_money($r->monthly_fee));
			}
			echo "\n";
		}

		$pending = $this->db->where('status', 'pending')->where('expires_at >=', date('Y-m-d H:i:s'))->count_all_results('tbl_subscription_code');
		$month = $this->db->select('COUNT(*) n, COALESCE(SUM(amount),0) total', false)->where('status', 'used')->where('used_at >=', date('Y-m-01'))->get('tbl_subscription_code')->row();
		printf("Codes waiting to be entered: %d   Paid this month: %d codes, %s\n", $pending, $month->n, sub_money($month->total));
	}
}
