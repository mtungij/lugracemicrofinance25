<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// WhatsApp through the gowa server (see config gowa_*). Every call uses basic
// auth and the company's device id in the X-Device-Id header; gowa answers
// {code, message, results} with code = SUCCESS when it worked.

if (!function_exists('wa_device_id')) {
    // The company's linked WhatsApp device id ('' when not set up).
    function wa_device_id($comp_id)
    {
        $CI =& get_instance();
        if (!$comp_id || !$CI->db->field_exists('wa_device_id', 'tbl_company')) { return ''; }
        $row = $CI->db->select('wa_device_id')->get_where('tbl_company', array('comp_id' => (int) $comp_id))->row();
        return $row ? trim((string) $row->wa_device_id) : '';
    }
}

if (!function_exists('wa_request')) {
    // Low-level call. Returns array('ok' => bool, 'message' => string, 'results' => array).
    function wa_request($method, $path, array $payload, $device_id)
    {
        $CI =& get_instance();
        $base = rtrim((string) $CI->config->item('gowa_url'), '/');
        $user = (string) $CI->config->item('gowa_username');
        $pass = (string) $CI->config->item('gowa_password');
        if ($base === '' || $pass === '') {
            return array('ok' => false, 'message' => 'WhatsApp gateway is not configured', 'results' => array());
        }
        if ($device_id === '') {
            return array('ok' => false, 'message' => 'No WhatsApp device id for this company', 'results' => array());
        }
        $url = $base . $path;
        if ($method === 'GET' && $payload) { $url .= '?' . http_build_query($payload); }
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $user . ':' . $pass,
            CURLOPT_HTTPHEADER => array('X-Device-Id: ' . $device_id, 'Accept: application/json', 'Content-Type: application/json'),
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 30,
        ));
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            $multipart = false;
            foreach ($payload as $v) { if ($v instanceof CURLFile) { $multipart = true; } }
            if ($multipart) {
                // File upload: let curl build multipart/form-data (no JSON header).
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('X-Device-Id: ' . $device_id, 'Accept: application/json'));
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_TIMEOUT, 120);
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            }
        }
        $raw = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err = curl_error($ch);
        curl_close($ch);
        $body = json_decode((string) $raw, true);
        if (is_array($body) && isset($body['code']) && $body['code'] === 'SUCCESS') {
            return array('ok' => true, 'message' => (string) @$body['message'], 'results' => is_array(@$body['results']) ? $body['results'] : array());
        }
        $msg = is_array($body) && !empty($body['message']) ? $body['message'] : ($curl_err ?: 'WhatsApp request failed (HTTP ' . $http . ')');
        return array('ok' => false, 'message' => $msg, 'results' => array());
    }
}

if (!function_exists('wa_target')) {
    // Who to send to: a WhatsApp group JID (...@g.us) as is, or a phone number
    // as digits without a leading 0 (2557XXXXXXXX).
    function wa_target($to)
    {
        $to = trim((string) $to);
        if (strpos($to, '@') !== false) { return $to; }
        return ltrim(preg_replace('/[^0-9]/', '', $to), '0');
    }
}

if (!function_exists('wa_send')) {
    // Text message to a number (2557XXXXXXXX). *bold*, _italic_ and \n work.
    function wa_send($phone, $message, $comp_id)
    {
        $phone = wa_target($phone);
        $res = wa_request('POST', '/send/message', array('phone' => $phone, 'message' => $message), wa_device_id($comp_id));
        if (!$res['ok']) { log_message('error', 'WhatsApp not sent to ' . $phone . ': ' . $res['message']); }
        return $res;
    }
}

if (!function_exists('wa_device_status')) {
    // Connection state of the company's number: logged_in, connected, connecting, disconnected...
    function wa_device_status($comp_id)
    {
        $id = wa_device_id($comp_id);
        return wa_request('GET', '/devices/' . rawurlencode($id) . '/status', array(), $id);
    }
}

if (!function_exists('wa_device_info')) {
    // The company's device entry from GET /devices: id, display_name, state, jid.
    function wa_device_info($comp_id)
    {
        $id = wa_device_id($comp_id);
        $res = wa_request('GET', '/devices', array(), $id);
        foreach ($res['ok'] ? $res['results'] : array() as $d) {
            if (is_array($d) && isset($d['id']) && $d['id'] === $id) { return $d; }
        }
        return array();
    }
}

if (!function_exists('wa_send_file')) {
    // Sends a document (e.g. a PDF report) with a caption. $bytes = file contents.
    function wa_send_file($to, $bytes, $filename, $caption, $comp_id)
    {
        $tmp = tempnam(sys_get_temp_dir(), 'wa');
        if ($tmp === false || file_put_contents($tmp, $bytes) === false) {
            return array('ok' => false, 'message' => 'Could not write temp file', 'results' => array());
        }
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename);
        $file = new CURLFile($tmp, 'application/pdf', $filename);
        $to = wa_target($to);
        $res = wa_request('POST', '/send/file', array('phone' => $to, 'caption' => $caption, 'file' => $file), wa_device_id($comp_id));
        @unlink($tmp);
        if (!$res['ok']) { log_message('error', 'WhatsApp file not sent to ' . $to . ': ' . $res['message']); }
        return $res;
    }
}

if (!function_exists('wa_groups')) {
    // Groups the company's WhatsApp number belongs to: array(array('jid','name','members')).
    function wa_groups($comp_id)
    {
        $res = wa_request('GET', '/user/my/groups', array(), wa_device_id($comp_id));
        if (!$res['ok']) { return $res + array('groups' => array()); }
        $list = isset($res['results']['data']) && is_array($res['results']['data']) ? $res['results']['data'] : array();
        $groups = array();
        foreach ($list as $g) {
            if (empty($g['JID'])) { continue; }
            $groups[] = array('jid' => $g['JID'], 'name' => isset($g['Name']) && $g['Name'] !== '' ? $g['Name'] : $g['JID'],
                'members' => isset($g['ParticipantCount']) ? (int) $g['ParticipantCount'] : (isset($g['Participants']) ? count($g['Participants']) : 0));
        }
        usort($groups, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });
        return array('ok' => true, 'message' => '', 'groups' => $groups);
    }
}
