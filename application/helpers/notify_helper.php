<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('notify_events')) {
    // Events a recipient can subscribe to: key => language key of its label.
    function notify_events()
    {
        return array(
            'loan_application' => 'ui_nt_ev_loan_application',
            'loan_disbursed' => 'ui_nt_ev_loan_disbursed',
            'penalty_paid' => 'ui_nt_ev_penalty_paid',
            'penalty_leave' => 'ui_nt_ev_penalty_leave',
        );
    }
}

if (!function_exists('notify_event')) {
    // Notify (SMS and/or WhatsApp, per recipient) every active recipient of the company subscribed to $event whose
    // branch matches (or who follows all branches). Never throws: a failed
    // notification must not break the action that triggered it.
    function notify_event($comp_id, $blanch_id, $event, $message)
    {
        $CI =& get_instance();
        try {
            if (!$comp_id || !$CI->db->table_exists('tbl_notify_recipient')) { return 0; }
            $CI->load->helper(array('sms', 'whatsapp'));
            $sent = 0;
            if ($CI->db->table_exists('tbl_notify_sub')) {
                // One row per (recipient, event); the subscription carries its own branch scope.
                $rows = $CI->db->select('r.*, s.blanch_ids AS sub_branches')
                    ->from('tbl_notify_sub s')->join('tbl_notify_recipient r', 'r.nr_id = s.nr_id')
                    ->where(array('s.comp_id' => (int) $comp_id, 's.type' => $event, 's.active' => 1, 'r.active' => 1))
                    ->get()->result();
                foreach ($rows as $r) {
                    $ids = trim((string) $r->sub_branches);
                    if ($ids !== '' && !in_array((string) (int) $blanch_id, explode(',', $ids), true)) { continue; }
                    notify_deliver($r, $message, $comp_id);
                    $sent++;
                }
                return $sent;
            }
            $rows = $CI->db->where('comp_id', (int) $comp_id)->where('active', 1)->get('tbl_notify_recipient')->result();
            foreach ($rows as $r) {
                if (!in_array($event, explode(',', $r->events), true)) { continue; }
                $ids = isset($r->blanch_ids) ? trim((string) $r->blanch_ids) : (string) $r->blanch_id;
                if ($ids !== '' && !in_array((string) (int) $blanch_id, explode(',', $ids), true)) { continue; }
                notify_deliver($r, $message, $comp_id);
                $sent++;
            }
            return $sent;
        } catch (Throwable $e) {
            log_message('error', 'notify_event ' . $event . ': ' . $e->getMessage());
            return 0;
        }
    }
}

if (!function_exists('notify_channels')) {
    function notify_channels()
    {
        return array('sms' => 'SMS', 'whatsapp' => 'WhatsApp');
    }
}

if (!function_exists('notify_recipient_channels')) {
    // Channels a recipient uses. A WhatsApp group can only get WhatsApp.
    function notify_recipient_channels($r)
    {
        if (isset($r->kind) && $r->kind === 'group') { return array('whatsapp'); }
        $ch = isset($r->channels) && trim((string) $r->channels) !== '' ? explode(',', $r->channels) : array('sms');
        return array_values(array_unique(array_intersect($ch, array('sms', 'whatsapp'))));
    }
}

if (!function_exists('notify_wa_target')) {
    // WhatsApp address of a recipient: group JID or phone number.
    function notify_wa_target($r)
    {
        return (isset($r->kind) && $r->kind === 'group') ? (string) $r->wa_group : (string) $r->phone;
    }
}

if (!function_exists('notify_reports')) {
    // Daily PDF reports that can be sent on WhatsApp, each at its own time
    // (tbl_notify_sub.send_time). branch: false = company-wide report only.
    function notify_reports()
    {
        return array(
            'rp_expected_today'     => array('label' => 'ui_nt_rp_expected_today', 'branch' => true),
            'rp_disbursed_today'    => array('label' => 'ui_nt_rp_disbursed_today', 'branch' => true),
            'rp_due_tomorrow'       => array('label' => 'ui_nt_rp_due_tomorrow', 'branch' => true),
            'rp_finished_today'     => array('label' => 'ui_nt_rp_finished_today', 'branch' => true),
            'rp_penalty_today'      => array('label' => 'ui_nt_rp_penalty_today', 'branch' => true),
            'rp_income_today'       => array('label' => 'ui_nt_rp_income_today', 'branch' => true),
            'rp_staff_tx'           => array('label' => 'ui_nt_rp_staff_tx', 'branch' => true),
            'rp_branch_tx'          => array('label' => 'ui_nt_rp_branch_tx', 'branch' => false),
            'rp_upcoming_deadlines' => array('label' => 'ui_nt_rp_upcoming_deadlines', 'branch' => true),
            'rp_bad_loans'          => array('label' => 'ui_nt_rp_bad_loans', 'branch' => true),
            'rp_missed_yesterday'   => array('label' => 'ui_nt_rp_missed_yesterday', 'branch' => true),
        );
    }
}

if (!function_exists('notify_build_report')) {
    // Builds one report PDF. Returns array(bytes, filename).
    function notify_build_report($key, $comp_id, $blanch_id)
    {
        $CI =& get_instance();
        $CI->load->helper('report');
        $today = date('Y-m-d');
        switch ($key) {
            case 'rp_expected_today':     return report_today_receivable_pdf($comp_id, $blanch_id, $today, lang('ui_nt_rp_expected_today'), 'makusanyo_leo');
            case 'rp_due_tomorrow':       return report_today_receivable_pdf($comp_id, $blanch_id, date('Y-m-d', strtotime('+1 day')), lang('ui_nt_rp_due_tomorrow'), 'makusanyo_kesho');
            case 'rp_disbursed_today':    return report_disbursed_pdf($comp_id, $today, $blanch_id);
            case 'rp_finished_today':     return report_finished_pdf($comp_id, $today, $blanch_id);
            case 'rp_penalty_today':      return report_income_pdf($comp_id, $today, $blanch_id, true);
            case 'rp_income_today':       return report_income_pdf($comp_id, $today, $blanch_id);
            case 'rp_staff_tx':           return report_teller_transactions_pdf($comp_id, $today, $blanch_id);
            case 'rp_branch_tx':          return report_branch_transactions_pdf($comp_id, $today);
            case 'rp_upcoming_deadlines': return report_upcoming_deadlines_pdf($comp_id, $blanch_id);
            case 'rp_bad_loans':          return report_bad_loans_pdf($comp_id, $blanch_id);
            case 'rp_missed_yesterday':   return report_missed_yesterday_pdf($comp_id, $blanch_id);
        }
        throw new InvalidArgumentException('Unknown report ' . $key);
    }
}

if (!function_exists('notify_recipient_branches')) {
    // Branch ids a recipient follows; empty array = all branches.
    function notify_recipient_branches($r)
    {
        $ids = isset($r->blanch_ids) ? trim((string) $r->blanch_ids) : (string) $r->blanch_id;
        return $ids === '' ? array() : array_values(array_filter(array_map('intval', explode(',', $ids))));
    }
}

if (!function_exists('notify_send_sub')) {
    // Sends one report subscription now (cron or "send now"): one PDF for all
    // branches, or one per branch in its scope. Logs to tbl_notify_log.
    // $sub needs: sub_id, comp_id, nr_id, type, blanch_ids + recipient columns
    // (kind, phone, wa_group, channels). Returns array(status, detail).
    function notify_send_sub($sub, array &$cache = array())
    {
        $CI =& get_instance();
        $CI->load->helper(array('whatsapp', 'report'));
        $catalog = notify_reports();
        $key = $sub->type;
        $comp_id = (int) $sub->comp_id;
        $branches = trim((string) $sub->blanch_ids) === '' ? array() : array_values(array_filter(array_map('intval', explode(',', $sub->blanch_ids))));
        if (!isset($catalog[$key])) {
            $status = 'failed'; $detail = 'unknown report';
        } elseif (!in_array('whatsapp', notify_recipient_channels($sub), true)) {
            $status = 'skipped'; $detail = 'recipient has no WhatsApp';
        } else {
            if (!$catalog[$key]['branch']) { $branches = array(); }   // company-wide report
            $company = $CI->db->select('comp_name')->get_where('tbl_company', array('comp_id' => $comp_id))->row();
            $ok = true; $errs = array();
            foreach ($branches ?: array(null) as $bid) {
                try {
                    $ck = $comp_id . '|' . $key . '|' . (int) $bid;
                    if (!isset($cache[$ck])) { $cache[$ck] = notify_build_report($key, $comp_id, $bid); }
                    list($bytes, $file) = $cache[$ck];
                    $bname = $bid ? $CI->db->select('blanch_name')->get_where('tbl_blanch', array('blanch_id' => $bid))->row() : null;
                    $caption = '*' . lang($catalog[$key]['label']) . '*' . "\n" . ($company ? $company->comp_name : '')
                        . ' · ' . ($bname ? $bname->blanch_name : lang('ui_nt_all_branches')) . "\n" . date('d/m/Y H:i');
                    $res = wa_send_file(notify_wa_target($sub), $bytes, $file, $caption, $comp_id);
                    if (!$res['ok']) { $ok = false; $errs[] = $res['message']; }
                } catch (Throwable $e) {
                    $ok = false; $errs[] = $e->getMessage();
                    log_message('error', 'notify report ' . $key . ': ' . $e->getMessage());
                }
            }
            $status = $ok ? 'sent' : 'failed';
            $detail = mb_substr(implode('; ', array_unique($errs)), 0, 250);
        }
        $CI->db->insert('tbl_notify_log', array('comp_id' => $comp_id, 'nr_id' => (int) $sub->nr_id, 'sub_id' => (int) $sub->sub_id,
            'report' => $key, 'sent_on' => date('Y-m-d'), 'status' => $status, 'detail' => $detail));
        return array($status, $detail);
    }
}

if (!function_exists('notify_run_due_reports')) {
    // Cron: sends every active report subscription whose time has come today
    // and that was not sent yet today. The UPDATE claims the day first, so two
    // overlapping cron runs never send the same report twice.
    function notify_run_due_reports($now = null)
    {
        $CI =& get_instance();
        $now = $now ?: time();
        $today = date('Y-m-d', $now);
        $time = date('H:i:s', $now);
        $subs = $CI->db->select('s.*, r.kind, r.phone, r.wa_group, r.channels, r.name')
            ->from('tbl_notify_sub s')->join('tbl_notify_recipient r', 'r.nr_id = s.nr_id')
            ->where(array('s.active' => 1, 'r.active' => 1))
            ->where('s.send_time IS NOT NULL', null, false)->where('s.send_time <=', $time)
            ->group_start()->where('s.last_sent_on IS NULL', null, false)->or_where('s.last_sent_on <', $today)->group_end()
            ->order_by('s.comp_id')->get()->result();
        $cache = array();
        $done = array();
        foreach ($subs as $sub) {
            $CI->db->query('UPDATE tbl_notify_sub SET last_sent_on = ? WHERE sub_id = ? AND (last_sent_on IS NULL OR last_sent_on < ?)',
                array($today, $sub->sub_id, $today));
            if ($CI->db->affected_rows() < 1) { continue; }
            list($status, $detail) = notify_send_sub($sub, $cache);
            $done[] = array($sub->sub_id, $sub->comp_id, $sub->type, $status, $detail);
        }
        return $done;
    }
}

if (!function_exists('notify_next_run')) {
    // Next time a report subscription will be sent (timestamp).
    function notify_next_run($sub, $now = null)
    {
        $now = $now ?: time();
        $today_at = strtotime(date('Y-m-d', $now) . ' ' . $sub->send_time);
        $sent_today = $sub->last_sent_on && $sub->last_sent_on >= date('Y-m-d', $now);
        return ($today_at > $now && !$sent_today) ? $today_at : strtotime('+1 day', $today_at);
    }
}

if (!function_exists('notify_deliver')) {
    // Sends one message to one recipient through each of their channels
    // (default SMS). Returns array(channel => bool ok).
    function notify_deliver($r, $message, $comp_id)
    {
        $CI =& get_instance();
        $CI->load->helper(array('sms', 'whatsapp'));
        $out = array();
        foreach (notify_recipient_channels($r) as $ch) {
            try {
                if ($ch === 'sms') {
                    $out['sms'] = sms_send($r->phone, $message, $comp_id) !== false;
                } elseif ($ch === 'whatsapp') {
                    $res = wa_send(notify_wa_target($r), $message, $comp_id);
                    $out['whatsapp'] = !empty($res['ok']);
                }
            } catch (Throwable $e) {
                log_message('error', 'notify ' . $ch . ' to ' . $r->phone . ': ' . $e->getMessage());
                $out[$ch] = false;
            }
        }
        return $out;
    }
}

if (!function_exists('notify_loan')) {
    // Builds the SMS for a loan event and sends it. $extra: amount, reason, days...
    function notify_loan($event, $loan_id, array $extra = array())
    {
        $CI =& get_instance();
        try {
            $l = $CI->db->query("SELECT l.loan_id, l.comp_id, l.blanch_id, l.customer_id, l.how_loan, l.loan_aprove, l.loan_code,
                    CONCAT_WS(' ', c.f_name, c.m_name, c.l_name) AS customer, c.phone_no, b.blanch_name, e.empl_name
                FROM tbl_loans l
                LEFT JOIN tbl_customer c ON c.customer_id = l.customer_id
                LEFT JOIN tbl_blanch b ON b.blanch_id = l.blanch_id
                LEFT JOIN tbl_employee e ON e.empl_id = ?
                WHERE l.loan_id = ?", array((int) $CI->session->userdata('empl_id'), (int) $loan_id))->row();
            if (!$l) { return 0; }
            $officer = $l->empl_name ?: '-';
            $amount = number_format((float) (isset($extra['amount']) ? $extra['amount'] : ($l->loan_aprove ?: $l->how_loan)));
            switch ($event) {
                case 'loan_application':
                    $msg = notify_loan_application_text($l);
                    break;
                case 'loan_disbursed':
                    $msg = "Mkopo umetolewa: {$l->customer}, Tsh {$amount}, tawi {$l->blanch_name}, afisa {$officer}.";
                    break;
                case 'penalty_paid':
                    $msg = notify_penalty_paid_text($l, $officer, $extra);
                    break;
                case 'penalty_leave':
                    $days = isset($extra['days']) ? $extra['days'] : '';
                    $reason = isset($extra['reason']) ? mb_substr($extra['reason'], 0, 60) : '';
                    $msg = "Ombi la ruhusa ya faini: {$l->customer} ({$days}), sababu: {$reason}. Afisa {$officer}. Ingia kuidhinisha.";
                    break;
                default:
                    return 0;
            }
            return notify_event($l->comp_id, $l->blanch_id, $event, $msg);
        } catch (Throwable $e) {
            log_message('error', 'notify_loan ' . $event . ': ' . $e->getMessage());
            return 0;
        }
    }
}

if (!function_exists('notify_loan_application_text')) {
    // "Habari! Mteja *X* amefunguliwa kwa ajili ya maombi ya mkopo ..." with the
    // customer's loan history (loans given before this application).
    function notify_loan_application_text($l)
    {
        $CI =& get_instance();
        $given = array('disbarsed', 'withdrawal', 'out', 'done');
        $count = (int) $CI->db->where('customer_id', $l->customer_id)->where('loan_id !=', $l->loan_id)
            ->where_in('loan_status', $given)->count_all_results('tbl_loans');
        $name = preg_replace('/\s+/', ' ', trim($l->customer));
        $msg = "Habari! Mteja *{$name}* amefunguliwa kwa ajili ya maombi ya mkopo katika tawi la {$l->blanch_name}.\n"
             . "Simu: {$l->phone_no}.\n"
             . "Kiasi kinachoombwa: TZS " . number_format((float) (isset($l->how_loan) ? $l->how_loan : 0)) . ".\n"
             . "Afisa: " . (!empty($l->empl_name) ? $l->empl_name : '-') . ".\n\n"
             . "*Taarifa ya Historia ya Mkopo:*\n";
        if ($count === 0) {
            return $msg . "Huyu ni mwombaji mpya; hajawahi kuwa na mkopo kabla ya ombi hili.";
        }
        $last = $CI->db->query("SELECT l.loan_id, l.loan_status, l.loan_aprove, l.how_loan, l.loan_int,
                (SELECT MIN(o.loan_stat_date) FROM tbl_outstand o WHERE o.loan_id = l.loan_id) AS given_on,
                (SELECT COALESCE(SUM(d.depost),0) FROM tbl_depost d WHERE d.loan_id = l.loan_id) AS paid
            FROM tbl_loans l
            WHERE l.customer_id = ? AND l.loan_id != ? AND l.loan_status IN ('disbarsed','withdrawal','out','done')
            ORDER BY l.loan_id DESC LIMIT 1", array((int) $l->customer_id, (int) $l->loan_id))->row();
        $amount = number_format((float) ($last->loan_aprove ?: $last->how_loan));
        $date = $last->given_on ? date('d/m/Y', strtotime($last->given_on)) : '-';
        $left = max(0, (float) $last->loan_int - (float) $last->paid);
        if ($last->loan_status === 'done' || $left <= 0) {
            $state = 'Umelipwa kikamilifu';
        } elseif ($last->loan_status === 'out') {
            $state = 'Umepitiliza muda, deni TZS ' . number_format($left);
        } elseif ($last->loan_status === 'disbarsed') {
            $state = 'Bado haujatolewa';
        } else {
            $state = 'Unaendelea kulipwa, deni TZS ' . number_format($left);
        }
        return $msg
             . "Mwombaji amewahi kuwa na mikopo {$count} kabla ya ombi hili.\n"
             . "Mkopo wa mwisho: TZS {$amount} ({$date}).\n"
             . "Hali ya malipo: {$state}.";
    }
}

if (!function_exists('notify_penalty_paid_text')) {
    // "Habari, malipo ya faini yamefanyika <tawi>. ..." + today's penalty total of the branch
    // (all payments of this penalty income type in the branch on the payment date).
    function notify_penalty_paid_text($l, $officer, array $extra)
    {
        $CI =& get_instance();
        $amount = (float) (isset($extra['amount']) ? $extra['amount'] : 0);
        $day = !empty($extra['day']) ? date('Y-m-d', strtotime($extra['day'])) : date('Y-m-d');
        $blanch_id = !empty($extra['blanch_id']) ? (int) $extra['blanch_id'] : (int) $l->blanch_id;
        $total = $amount;
        if (!empty($extra['inc_id'])) {
            $total = (float) $CI->db->query("SELECT COALESCE(SUM(receve_amount),0) AS t FROM tbl_receve
                WHERE blanch_id = ? AND inc_id = ? AND receve_day = ?", array($blanch_id, (int) $extra['inc_id'], $day))->row()->t;
        }
        $name = preg_replace('/\s+/', ' ', trim($l->customer));
        return "Habari, malipo ya faini yamefanyika {$l->blanch_name}.\n"
             . "Mteja: {$name} ({$l->phone_no}).\n"
             . "Afisa: {$officer}.\n"
             . "Kiasi: " . number_format($amount) . " TZS.\n"
             . "Muda: " . date('d/m/Y h:i A') . ".\n"
             . "Jumla leo tawi: " . number_format($total) . " TZS.";
    }
}

