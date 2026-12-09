<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('sms_company_token')) {
    // Token of the company (Company Settings), or the system default when empty.
    function sms_company_token($comp_id)
    {
        $CI =& get_instance();
        $token = '';
        if ($comp_id && $CI->db->field_exists('sms_token', 'tbl_company')) {
            $row = $CI->db->select('sms_token')->get_where('tbl_company', array('comp_id' => (int) $comp_id))->row();
            $token = $row ? trim((string) $row->sms_token) : '';
        }
        return $token !== '' ? $token : (string) $CI->config->item('sms_default_token');
    }
}

if (!function_exists('sms_send')) {
    // Sends one SMS through the gateway with the company's token.
    // Returns the raw gateway response, or FALSE when there is no token.
    function sms_send($phone, $message, $comp_id = null)
    {
        $CI =& get_instance();
        $token = sms_company_token($comp_id);
        if ($token === '') {
            log_message('error', 'SMS not sent: no SMS token for company ' . (int) $comp_id);
            return FALSE;
        }
        $phone = ltrim(preg_replace('/[^0-9+]/', '', (string) $phone), '+');
        $ch = curl_init($CI->config->item('sms_api_url'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array(
            'phoneNumbers' => array('+' . $phone),
            'message' => $message,
        )));
        $out = curl_exec($ch);
        curl_close($ch);
        return $out;
    }
}
