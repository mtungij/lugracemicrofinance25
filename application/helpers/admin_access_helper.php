<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Admin permissions (system access) for admin employees (position 22).
 *
 * The company account (role = admin) always has full access. An admin employee
 * whose tbl_employee.access_limited = 1 may only open the Admin pages whose
 * permission is in tbl_admin_privillage for them. Admin employees registered
 * before this existed keep access_limited = 0 (full access) until their
 * permissions are edited.
 */

if (!function_exists('admin_perm_keys')) {
    /** key => lang key of the label. Keys match tbl_admin_privillage.privillage. */
    function admin_perm_keys() {
        return array(
            'customer'    => 'ui_perm_customer',
            'loan'        => 'ui_perm_loan',
            'teller'      => 'ui_perm_teller',
            'income'      => 'ui_perm_income',
            'expenses'    => 'ui_perm_expenses',
            'capital'     => 'ui_perm_capital',
            'branch'      => 'ui_perm_branch',
            'employee'    => 'ui_perm_employee',
            'report'      => 'ui_perm_report',
            'comnication' => 'ui_perm_comnication',
            'setting'     => 'ui_perm_setting',
        );
    }
}

if (!function_exists('admin_perm_for_method')) {
    /**
     * Permission needed for an Admin controller method, or null when every
     * admin may open it (dashboard, own profile, lookups). First match wins.
     */
    function admin_perm_for_method($method) {
        $m = strtolower((string) $method);
        $special = admin_special_actions();
        if (isset($special[$m])) { return $special[$m][0]; }
        // Names the rules below would put in the wrong place.
        $exact = array(
            'penalty_leave' => 'loan', 'decide_penalty_leave' => 'loan', 'aprove_disbas_statusnotloanfee' => 'loan',
            'teller_oficer' => 'teller', 'create_default_loan_out' => 'teller', 'modify_cash_inhand' => 'teller',
            'deduction_branch_company' => 'income', 'blanch_company_transaction' => 'income', 'sub_admin' => 'employee',
            'create_withdrow_balance' => 'teller', // paying out money to a customer (deposit/withdraw page)
            'backdated' => 'report', 'print_backdate_cash' => 'report',
            'customer_loan_schedule_pdf' => 'loan', 'print_allcustomer' => 'customer', 'excel_allcustomer' => 'customer', 'update_party_info' => 'customer', 'loan_pending_excel' => 'report', 'loan_withdrawal_excel' => 'report', 'loan_calendar_pdf' => 'loan',
            'save_penalty_settings' => 'setting',
        );
        if (isset($exact[$m])) { return $exact[$m]; }
        $rules = array(
            null          => '/^(index|setting|change_password|change_password_oficer|password_check|fetch_.*|get_autodata|company_wa_status)$/',
            'comnication' => '/(sms|notification|reminder|send_email)/',
            'employee'    => '/(employee|empl_|leave|sal+ary|allowance|deduction$|create_deduction|modify_position|create_position|delete_position|^position$|privillage|_priv$|staff|oficer_info|teller_oficer)/',
            'setting'     => '/(loan_?category|loan_?fee|loanfee|penart_setting|formular|transaction_account|accounttype|^create_account$|^modify_account$|^delete_account$|region|local_?gov|provider|amount_setting|company_settings|company_profile|update_company_profile|comp_logo|member_status|fomu|hela_yafomu|^riba$|create_penarty|modify_penart|delete_penart|modify_faini|create_lastdetail|create_adjustment)/',
            'branch'      => '/^(blanch|create_blanch|modify_blanch|delete_blanch|view_blanchpanel|modify_blanch_account)$/',
            'capital'     => '/(capital|sharehold|share$|transfar_amount|comp_balance|company_balance|accountcomp_balance|blanch_amount|blanch_principal|principal_capital|blanchaccount|blanch_account|new_blance_account|main_account|main_interest_account|remain_accountcompany|account_balance|witdrow_balance|withdrow_balance|insert_record_company|interest_blanchbalance)/',
            'expenses'    => '/(expens|expnces|expences|expnses|requisition|requstion|request)/',
            'report'      => '/(report|^print_|statement|today_rece|receivable|receved|received|collection|monthly_|daily_|trial_balance|loss_profit|profitloss|cash_flow|cash_transaction|cashtransaction|branch_trans|blanch_company_transaction|blanchwise|blanchiwise|chefuchefu|pending_time|repaymant|repayment|default_loan|interest_payments|penalt_payments|upcoming_deadlines|finished_not_borrowed|customers_with_balance|missed_yesterday|general_operation|reconselation|^deleted_|_pdf$|teller_transaction|teller_trasior|filter_|loan_oficer_expectation|previous_|prev_|previour_|get_blanch_receved|get_blanch_report|get_cashinhand_data|branch_receivable|check_miamala|uncheck_miamala|view_received_blanch|view_receivable_blanch|cash_inhand|cashinhand|^table$|blanch_cash_flow|blanchwisepending)/',
            'income'      => '/(income|deducted|transfor|non_?deducted|nondeducted|kilichozidi|faini|samehe|penart|penalt|^get_interest$|insert_interest|update_loaninterest)/',
            'teller'      => '/(teller|deposit|depost|withdraw|witdrow|float|miamala|saving|prepaid|outstand|out_system|outsystem|default_loan_out|udjust|adjust|recovery|remainbalance|remain_balance|remain_deducted|cash_prev|cashdata|update_jumla|modify_jumla|jumla)/',
            'loan'        => '/(loan|loaan|disburse|disbas|disbursed|aprove|reject|penalty_leave|schedule|shedure|group|collelateral|colateral|sponser|aggrement|attach|lecord|kumaliza|increment_date|returntime|withtime|upadete_loan|startloan|^riba$|view_dataloan|parsonal_pending)/',
            'customer'    => '/(customer|subcustomer|sub_customer|member|verfication|otp|search_|female_|male_|closed_|pending_customer|active_customer|download_attach|insert_count_sms|update_code)/',
        );
        foreach ($rules as $key => $re) {
            if (preg_match($re, $m)) { return $key === '' ? null : $key; }
        }
        return 'setting'; // anything unknown needs the broadest admin permission
    }
}

if (!function_exists('admin_method_is_write')) {
    /**
     * True when an Admin method changes data (create, edit, delete, approve,
     * pay...). Such methods need the "full" level of their permission, even
     * when opened with a plain link. Unknown names are treated as reads only
     * when they look like a page or a report.
     */
    function admin_method_is_write($method) {
        $m = strtolower((string) $method);
        // Names that look like pages but change data (checked in the code).
        if (in_array($m, array('blanch_company_transaction', 'depost_balance', 'depost_blanch_accountbalance', 'get_loan_code_resend', 'get_remove_expenses'), true)) { return true; }
        if (preg_match('/^(filter_|search_|print_|get_|gets_|view_|report_pdf$|.*_pdf$|fetch_)/', $m)) { return false; }
        return (bool) preg_match('/^(create|careate|insert|update|upadate|upadete|modify|edit|delete|remove|add_|aprove|approve|disburse|reject|block|unblock|restore|samehe|pay_|start_|stop_|withdraw|witdrow|withdrawal_|transfar|minimize|send_|decide|return_|increment|deposit_loan|data_with_depost|uncheck|check_|verfy|verfication|change_|default_outsystem|collelateral_session|expenses_request_accept|notification_(save|action|sub_save|sub_action)|amount_setting|riba$)/', $m)
            || preg_match('/(_save|_action|_accept|_delete|_remove)$/', $m);
    }
}

if (!function_exists('admin_perm_actions')) {
    /** action => lang key. Order is the order shown on the form. */
    function admin_perm_actions() {
        return array(
            'view'    => 'ui_perm_act_view',
            'add'     => 'ui_perm_act_add',
            'edit'    => 'ui_perm_act_edit',
            'delete'  => 'ui_perm_act_delete',
            'approve' => 'ui_perm_act_approve',
            // Special actions of one part only (see admin_special_actions).
            'transfer' => 'ui_perm_act_transfer',
            'zone'     => 'ui_perm_act_zone',
        );
    }
}

if (!function_exists('admin_special_actions')) {
    /**
     * Features that get their own tick box instead of falling under the
     * usual actions: method => array(permission key, action).
     * Add every new admin feature that should be given or taken away on its own here.
     */
    function admin_special_actions() {
        return array(
            'transfer_employee_branch' => array('employee', 'transfer'),
            'save_zone_branches'       => array('employee', 'zone'),
        );
    }
}

if (!function_exists('admin_perm_key_actions')) {
    /** Actions that apply to a permission key ("approve" only where money/approval happens). */
    function admin_perm_key_actions($key) {
        $acts = array('view', 'add', 'edit', 'delete');
        if (in_array($key, array('loan', 'teller', 'income', 'expenses', 'capital'), true)) { $acts[] = 'approve'; }
        foreach (admin_special_actions() as $m => $ka) {
            if ($ka[0] === $key && !in_array($ka[1], $acts, true)) { $acts[] = $ka[1]; }
        }
        return $acts;
    }
}

if (!function_exists('admin_parse_level')) {
    /** Stored level ('full', 'view' or 'view,add,...') => list of actions for $key. */
    function admin_parse_level($level, $key) {
        $level = strtolower(trim((string) $level));
        $valid = admin_perm_key_actions($key);
        if ($level === '' || $level === 'full') { return $valid; }
        return array_values(array_intersect($valid, array_map('trim', explode(',', $level))));
    }
}

if (!function_exists('admin_method_action')) {
    /**
     * Action a request on an Admin method needs: view, add, edit, delete or approve.
     * Pure form pages (registering) need "add". Unclear changes need "edit".
     */
    function admin_method_action($method, $http_method = 'get', $perm = null) {
        $m = strtolower((string) $method);
        $special = admin_special_actions();
        if (isset($special[$m])) { return $special[$m][1]; }
        if ($perm === null) { $perm = admin_perm_for_method($m); }
        // Pages that are only a "register new" form.
        $forms = array('customer', 'expnses_requisition_form', 'loan_applicationform');
        if (in_array($m, $forms, true)) { return 'add'; }
        // Names the rules below would put under the wrong action.
        $exact = array('create_withdrow_balance' => 'approve', 'employee_handover' => 'delete');
        if (isset($exact[$m]) && in_array($exact[$m], admin_perm_key_actions($perm), true)) { return $exact[$m]; }
        if (!admin_request_is_write($m, $http_method, $perm)) { return 'view'; }
        $act = 'edit';
        if (preg_match('/(^|_)(delete|remove)|_(delete|remove)$/', $m)) { $act = 'delete'; }
        elseif (preg_match('/^(create|careate|insert|add_|send_|collelateral_session)|_save$/', $m)) { $act = 'add'; }
        elseif (preg_match('/(aprove|approve|disburse|disbas|reject|samehe|^pay_|withdraw|witdrow|transfar|^decide|deposit|depost|^start_|^stop_|^return_|minimize|_accept$|^check_|^uncheck|verfy|verfication|default_outsystem|blanch_company_transaction|_action$)/', $m)) { $act = 'approve'; }
        if (!in_array($act, admin_perm_key_actions($perm), true)) { $act = 'edit'; }
        return $act;
    }
}

if (!function_exists('admin_session_perms')) {
    /**
     * null = full access; otherwise key => list of actions of the logged-in
     * admin employee (keys without any action are left out).
     */
    function admin_session_perms($refresh = false) {
        static $cache = false;
        if ($cache !== false && !$refresh) { return $cache; }
        $CI =& get_instance();
        $cache = null;
        if ($CI->session->userdata('role') === 'admin') { return $cache; }
        $empl_id = (int) $CI->session->userdata('empl_id');
        if (!$empl_id || !admin_access_position($CI->session->userdata('position_id'))) { return $cache; }
        if (!$CI->db->field_exists('access_limited', 'tbl_employee')) { return $cache; }
        $e = $CI->db->select('access_limited')->where('empl_id', $empl_id)->get('tbl_employee')->row();
        if (!$e || !(int) $e->access_limited) { return $cache; }
        $has_level = $CI->db->field_exists('level', 'tbl_admin_privillage');
        $cache = array();
        foreach ($CI->db->where('empl_id', $empl_id)->get('tbl_admin_privillage')->result() as $r) {
            if (!isset(admin_perm_keys_for((int) $CI->session->userdata('position_id'))[$r->privillage])) { continue; }
            $acts = admin_parse_level($has_level ? $r->level : 'full', $r->privillage);
            $prev = isset($cache[$r->privillage]) ? $cache[$r->privillage] : array();
            $acts = array_values(array_intersect(admin_perm_key_actions($r->privillage), array_merge($prev, $acts)));
            if ($acts) { $cache[$r->privillage] = $acts; }
        }
        return $cache;
    }
}

if (!function_exists('admin_actions')) {
    /** Actions the logged-in admin has on a permission key. */
    function admin_actions($key) {
        if ($key === null) { return array_keys(admin_perm_actions()); }
        $perms = admin_session_perms();
        if ($perms === null) { return admin_perm_key_actions($key); }
        return isset($perms[$key]) ? $perms[$key] : array();
    }
}

if (!function_exists('admin_can')) {
    /** May the logged-in admin do $action ('view', 'add', 'edit', 'delete', 'approve') on $key? */
    function admin_can($key, $action = 'view') {
        if ($key === null) { return true; }
        return in_array($action, admin_actions($key), true);
    }
}

if (!function_exists('admin_request_is_write')) {
    /** A request changes data when the method is a write, or it is a POST that is not a search/report. */
    function admin_request_is_write($method, $http_method = 'get', $perm = null) {
        if (admin_method_is_write($method)) { return true; }
        if (strtolower((string) $http_method) !== 'post' || $perm === 'report') { return false; }
        return !preg_match('/^(filter_|search_|print_|get_|gets_|view_|fetch_)|_pdf$|report|statement|schedule/', strtolower((string) $method));
    }
}

if (!function_exists('admin_own_customer_ok')) {
    /**
     * A user who may register customers but not see them all may still finish
     * the registration of the customers they registered in this session.
     */
    function admin_own_customer_ok($method) {
        $m = strtolower((string) $method);
        if (!in_array($m, array('customer_details', 'customer_profile', 'update_customerid', 'customer_extra', 'save_customer_extra', 'save_customer_photo'), true)) { return false; }
        if (!admin_can('customer', 'add')) { return false; }
        $CI =& get_instance();
        $id = $m === 'update_customerid' ? $CI->input->post('id') : $CI->uri->segment(3);
        $mine = (array) $CI->session->userdata('my_new_customers');
        return ctype_digit((string) $id) && in_array((int) $id, array_map('intval', $mine), true);
    }
}

if (!function_exists('admin_remember_new_customer')) {
    /** Called after a customer is registered (see admin_own_customer_ok). */
    function admin_remember_new_customer($customer_id) {
        $CI =& get_instance();
        $mine = array_map('intval', (array) $CI->session->userdata('my_new_customers'));
        $mine[] = (int) $customer_id;
        $CI->session->set_userdata('my_new_customers', array_slice(array_values(array_unique($mine)), -50));
    }
}

if (!function_exists('admin_can_method')) {
    function admin_can_method($method, $http_method = 'get', $check_own = true) {
        $perm = admin_perm_for_method($method);
        if (admin_can($perm, admin_method_action($method, $http_method, $perm))) { return true; }
        return $check_own && admin_own_customer_ok($method);
    }
}

if (!function_exists('admin_save_perms')) {
    /**
     * Replaces the admin permissions of an employee ($acts = key => list of actions)
     * and marks the account as limited.
     */
    function admin_save_perms($empl_id, $comp_id, array $acts) {
        $CI =& get_instance();
        $has_level = $CI->db->field_exists('level', 'tbl_admin_privillage');
        $CI->db->where('empl_id', (int) $empl_id)->delete('tbl_admin_privillage');
        $saved = array();
        foreach ($acts as $k => $list) {
            if (!isset(admin_perm_keys()[$k])) { continue; }
            $list = array_values(array_intersect(admin_perm_key_actions($k), (array) $list));
            if (!$list) { continue; }
            $row = array('comp_id' => (int) $comp_id, 'empl_id' => (int) $empl_id, 'privillage' => $k);
            if ($has_level) { $row['level'] = implode(',', $list); }
            $CI->db->insert('tbl_admin_privillage', $row);
            $saved[$k] = $list;
        }
        $CI->db->where('empl_id', (int) $empl_id)->update('tbl_employee', array('access_limited' => 1));
        return $saved;
    }
}

if (!function_exists('admin_grantable_levels')) {
    /**
     * Keeps only the actions the logged-in admin may give: never more than their own.
     * $wanted = key => list of actions (form: perms[key][]=action).
     */
    function admin_grantable_levels(array $wanted) {
        $out = array();
        foreach (admin_perm_keys() as $k => $label) {
            $want = isset($wanted[$k]) ? array_map('strval', (array) $wanted[$k]) : array();
            $list = array_values(array_intersect(admin_actions($k), $want));
            if ($list) { $out[$k] = $list; }
        }
        return $out;
    }
}

if (!function_exists('admin_access_position')) {
    /**
     * Positions whose users get System Access tick boxes: every position. Admin
     * (22) in the admin panel; officers and zone managers in the officer panel,
     * on their own branch(es) only.
     */
    function admin_access_position($position_id) {
        return (int) $position_id > 0;
    }
}

if (!function_exists('admin_perm_keys_for')) {
    /**
     * Parts that can be given to a position. Officers and zone managers work in
     * the officer panel on their own branch(es) only, so company-wide parts
     * (employees, branches, settings, messages) do not apply to them.
     */
    function admin_perm_keys_for($position_id) {
        $all = admin_perm_keys();
        if ((string) $position_id === '22') { return $all; }
        // No capital: the officer panel has no capital pages (only internal balance updates).
        return array_intersect_key($all, array_flip(array('customer', 'loan', 'teller', 'income', 'expenses', 'report')));
    }
}

if (!function_exists('admin_officer_old_perms')) {
    /**
     * System Access matching an officer's old privileges (tbl_empl_priv), used
     * to fill the tick boxes before their System Access is first saved.
     */
    function admin_officer_old_perms($empl_id) {
        $CI =& get_instance();
        $map = array('customer' => 'customer', 'loan' => 'loan', 'teller' => 'teller', 'float' => 'teller', 'saving' => 'teller',
            'income' => 'income', 'expenses' => 'expenses', 'report' => 'report');
        $out = array();
        foreach ($CI->db->where('empl_id', (int) $empl_id)->get('tbl_empl_priv')->result() as $r) {
            if (isset($map[$r->privillage])) { $out[$map[$r->privillage]] = admin_perm_key_actions($map[$r->privillage]); }
        }
        return $out;
    }
}

if (!function_exists('oficer_perm_for_method')) {
    /** Permission an Oficer (officer panel) method needs for a zone manager; null = always allowed. */
    function oficer_perm_for_method($method) {
        $m = strtolower((string) $method);
        if (in_array($m, array('index', 'setting', 'change_password', 'password_check', 'switch_branch'), true)) { return null; }
        $teller = array('leo', 'madeni', 'transanction_oficer', 'update_account_blanch_balance', 'insert_transaction_fee', 'mobile_payment',
            'delete_transaction', 'remove_transaction_fee', 'update_njesystem', 'insert_njesystem', 'delete_stoo_transaction', 'out_ofsyastem',
            'default_balance', 'create_transaction_default', 'update_insystem_balance', 'delete_transaction_mistak',
            'remove_transaction_mistak_default', 'insert_record_trans_data', 'update_from_account', 'update_to_account');
        if (in_array($m, $teller, true)) { return 'teller'; }
        if (in_array($m, array('local_government', 'update_local_govdetails', 'create_local_govdetails', 'insert_loanfee', 'insert_loanfee_money',
            'update_loastatus', 'update_loastatus_done', 'request_penalty_leave', 'loan_schedule_pdf'), true)) { return 'loan'; }
        if (in_array($m, array('insert_deduction_today_balance', 'update_deduction_today_balance', 'insert_deduction_balance'), true)) { return 'income'; }
        if (in_array($m, array('insert_count_sms', 'update_count_sms'), true)) { return 'customer'; }
        return admin_perm_for_method($m);
    }
}

if (!function_exists('oficer_can_method')) {
    /** May the logged-in zone manager use this officer-panel method? (true for everyone else) */
    function oficer_can_method($method, $http_method = 'get') {
        if (admin_session_perms() === null) { return true; }
        $perm = oficer_perm_for_method($method);
        if (admin_can($perm, admin_method_action($method, $http_method, $perm))) { return true; }
        return admin_own_customer_ok($method);
    }
}

if (!function_exists('pw_matches')) {
    /** Password check for both stored formats: bcrypt (new) and sha1 (old accounts). */
    function pw_matches($plain, $hash) {
        $hash = (string) $hash;
        if ($hash === '') { return false; }
        if (preg_match('/^\$2y\$/', $hash)) { return password_verify((string) $plain, $hash); }
        return hash_equals($hash, sha1((string) $plain));
    }
}
