<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Branch subscriptions.
 *
 * Each branch may have a row in tbl_branch_subscription with a monthly fee and a
 * due date. From the due date on (today >= due_date) the branch is locked until an
 * activation code moves the due date forward. Branches without a row, with
 * enforce = 0 or without a due date are never locked.
 */

if (!defined('SUB_WARN_DAYS')) { define('SUB_WARN_DAYS', 7); }
// Company users see the "payment due soon" banner only this many days before the
// due date (the super admin and the cron report still look SUB_WARN_DAYS ahead).
if (!defined('SUB_BANNER_DAYS')) { define('SUB_BANNER_DAYS', 1); }

if (!function_exists('sub_tables_ready')) {
    function sub_tables_ready() {
        static $ok = null;
        if ($ok === null) {
            $CI =& get_instance();
            $ok = $CI->db->table_exists('tbl_branch_subscription') && $CI->db->table_exists('tbl_subscription_code');
        }
        return $ok;
    }
}

if (!function_exists('sub_today')) {
    function sub_today() { return date('Y-m-d'); }
}

/** State of one subscription row: free | active | due_soon | expired. */
if (!function_exists('sub_row_state')) {
    function sub_row_state($row, $today = null) {
        $today = $today ?: sub_today();
        if (!$row || empty($row->enforce) || empty($row->due_date)) { return 'free'; }
        if ($today >= $row->due_date) { return 'expired'; }
        $days = (int) floor((strtotime($row->due_date) - strtotime($today)) / 86400);
        return $days <= SUB_WARN_DAYS ? 'due_soon' : 'active';
    }
}

if (!function_exists('sub_days_left')) {
    function sub_days_left($due_date, $today = null) {
        if (!$due_date) { return null; }
        $today = $today ?: sub_today();
        return (int) round((strtotime($due_date) - strtotime($today)) / 86400);
    }
}

/**
 * Branches of a company with their subscription (one object per branch):
 * blanch_id, blanch_name, monthly_fee, due_date, enforce, note, state, days_left.
 */
if (!function_exists('sub_company_branches')) {
    function sub_company_branches($comp_id) {
        $CI =& get_instance();
        if (!sub_tables_ready()) { return array(); }
        $rows = $CI->db->select('b.blanch_id, b.blanch_name, s.monthly_fee, s.due_date, s.enforce, s.note, s.updated_at, (s.blanch_id IS NOT NULL) AS has_sub', false)
            ->from('tbl_blanch b')
            ->join('tbl_branch_subscription s', 's.blanch_id = b.blanch_id', 'left')
            ->where('b.comp_id', (int) $comp_id)
            ->order_by('b.blanch_name', 'ASC')
            ->get()->result();
        $today = sub_today();
        foreach ($rows as $r) {
            $r->monthly_fee = (float) $r->monthly_fee;
            $r->enforce = $r->has_sub ? (int) $r->enforce : 0;
            $r->state = sub_row_state($r, $today);
            $r->days_left = sub_days_left($r->due_date, $today);
        }
        return $rows;
    }
}

/** Subscription state of a single branch (cached per request). */
if (!function_exists('sub_branch_state')) {
    function sub_branch_state($blanch_id) {
        static $cache = array();
        $blanch_id = (int) $blanch_id;
        if (!$blanch_id || !sub_tables_ready()) { return 'free'; }
        if (!isset($cache[$blanch_id])) {
            $CI =& get_instance();
            $row = $CI->db->where('blanch_id', $blanch_id)->get('tbl_branch_subscription')->row();
            $cache[$blanch_id] = array('state' => sub_row_state($row), 'row' => $row);
        }
        return $cache[$blanch_id]['state'];
    }
}

/**
 * What the logged-in user should see:
 *   locked    bool   - the user may not use the system
 *   expired   array  - expired branches relevant to the user
 *   due_soon  array  - branches whose due date is within SUB_BANNER_DAYS (banner)
 * Admins (company account / position 22) are only locked when every branch of the
 * company is expired; officers are locked when their own branch is expired.
 */
if (!function_exists('sub_session_status')) {
    function sub_session_status() {
        static $out = null;
        if ($out !== null) { return $out; }
        $out = array('locked' => false, 'expired' => array(), 'due_soon' => array(), 'is_admin' => false);
        $CI =& get_instance();
        $comp_id = (int) $CI->session->userdata('comp_id');
        if (!$comp_id || !sub_tables_ready()) { return $out; }

        $is_admin = $CI->session->userdata('role') === 'admin' || (string) $CI->session->userdata('position_id') === '22';
        $out['is_admin'] = $is_admin;
        $branches = sub_company_branches($comp_id);

        if (!$is_admin) {
            $own = (int) $CI->session->userdata('blanch_id');
            $branches = array_values(array_filter($branches, function ($b) use ($own) { return (int) $b->blanch_id === $own; }));
        }
        foreach ($branches as $b) {
            if ($b->state === 'expired') { $out['expired'][] = $b; }
            elseif ($b->state === 'due_soon' && $b->days_left !== null && $b->days_left <= SUB_BANNER_DAYS) { $out['due_soon'][] = $b; }
        }
        if ($is_admin) {
            $out['locked'] = count($branches) > 0 && count($out['expired']) === count($branches);
        } else {
            $out['locked'] = count($out['expired']) > 0;
        }
        return $out;
    }
}

/** Random code like 7KQ4-M2XP-9HTR (no 0/O/1/I to avoid typing mistakes). */
if (!function_exists('sub_generate_code')) {
    function sub_generate_code() {
        $CI =& get_instance();
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($try = 0; $try < 10; $try++) {
            $raw = '';
            for ($i = 0; $i < 12; $i++) { $raw .= $alphabet[random_int(0, strlen($alphabet) - 1)]; }
            $code = implode('-', str_split($raw, 4));
            if (!$CI->db->where('code', $code)->count_all_results('tbl_subscription_code')) { return $code; }
        }
        throw new RuntimeException('Could not generate a unique code');
    }
}

if (!function_exists('sub_normalize_code')) {
    function sub_normalize_code($code) {
        $raw = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $code));
        if (strlen($raw) !== 12) { return null; }
        return implode('-', str_split($raw, 4));
    }
}

/** New due date after paying $months: counted from the current due date, or from today if already passed. */
if (!function_exists('sub_extend_date')) {
    function sub_extend_date($due_date, $months, $today = null) {
        $today = $today ?: sub_today();
        $base = ($due_date && $due_date > $today) ? $due_date : $today;
        $d = new DateTime($base);
        $day = (int) $d->format('d');
        $d->modify('first day of this month')->modify('+' . (int) $months . ' month');
        $d->setDate((int) $d->format('Y'), (int) $d->format('m'), min($day, (int) $d->format('t')));
        return $d->format('Y-m-d');
    }
}

/**
 * Applies a code row (already locked FOR UPDATE inside a transaction) to its branches.
 * Returns the applied map [blanch_id => [old_due, new_due]].
 */
if (!function_exists('sub_apply_code_row')) {
    function sub_apply_code_row($code_row, $used_by) {
        $CI =& get_instance();
        $ids = array_filter(array_map('intval', explode(',', $code_row->blanch_ids)));
        $applied = array();
        foreach ($ids as $bid) {
            $branch = $CI->db->where(array('blanch_id' => $bid, 'comp_id' => $code_row->comp_id))->get('tbl_blanch')->row();
            if (!$branch) { continue; }
            $sub = $CI->db->query('SELECT * FROM tbl_branch_subscription WHERE blanch_id = ? FOR UPDATE', array($bid))->row();
            $old = $sub ? $sub->due_date : null;
            $new = sub_extend_date($old, $code_row->months);
            if ($sub) {
                $CI->db->where('blanch_id', $bid)->update('tbl_branch_subscription', array('due_date' => $new, 'enforce' => 1));
            } else {
                $CI->db->insert('tbl_branch_subscription', array('blanch_id' => $bid, 'comp_id' => $code_row->comp_id, 'due_date' => $new, 'enforce' => 1));
            }
            $applied[$bid] = array($old, $new);
        }
        $CI->db->where('code_id', $code_row->code_id)->update('tbl_subscription_code', array(
            'status'  => 'used',
            'used_at' => date('Y-m-d H:i:s'),
            'used_by' => substr((string) $used_by, 0, 120),
            'applied' => json_encode($applied),
        ));
        return $applied;
    }
}

/**
 * Redeems a code typed by a customer of $comp_id.
 * Returns ['ok' => bool, 'error' => lang key, 'applied' => map].
 */
if (!function_exists('sub_redeem_code')) {
    function sub_redeem_code($comp_id, $typed, $used_by) {
        $CI =& get_instance();
        $code = sub_normalize_code($typed);
        if (!$code) { return array('ok' => false, 'error' => 'ui_sub_code_invalid'); }

        $CI->db->trans_start();
        $row = $CI->db->query('SELECT * FROM tbl_subscription_code WHERE code = ? AND comp_id = ? FOR UPDATE', array($code, (int) $comp_id))->row();
        if (!$row) { $CI->db->trans_complete(); return array('ok' => false, 'error' => 'ui_sub_code_invalid'); }
        if ($row->status === 'used') { $CI->db->trans_complete(); return array('ok' => false, 'error' => 'ui_sub_code_used'); }
        if ($row->status !== 'pending' || ($row->expires_at && $row->expires_at < date('Y-m-d H:i:s'))) {
            $CI->db->trans_complete(); return array('ok' => false, 'error' => 'ui_sub_code_expired');
        }
        $applied = sub_apply_code_row($row, $used_by);
        $CI->db->trans_complete();
        if (!$CI->db->trans_status()) { return array('ok' => false, 'error' => 'ui_sub_code_invalid'); }
        return array('ok' => true, 'applied' => $applied, 'row' => $row);
    }
}

if (!function_exists('sub_money')) {
    function sub_money($n) { return number_format((float) $n, 0); }
}
