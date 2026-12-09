<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * TOTP (RFC 6238) for authenticator apps: Google Authenticator, Microsoft
 * Authenticator, Authy... SHA1, 6 digits, 30 second steps.
 */

if (!function_exists('totp_base32_encode')) {
    function totp_base32_encode($bin) {
        $alpha = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        foreach (str_split($bin) as $c) { $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT); }
        $out = '';
        foreach (str_split($bits, 5) as $chunk) { $out .= $alpha[bindec(str_pad($chunk, 5, '0'))]; }
        return $out;
    }
}

if (!function_exists('totp_base32_decode')) {
    function totp_base32_decode($b32) {
        $alpha = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $b32 = strtoupper(preg_replace('/[^A-Za-z2-7]/', '', (string) $b32));
        $bits = '';
        foreach (str_split($b32) as $c) { $bits .= str_pad(decbin(strpos($alpha, $c)), 5, '0', STR_PAD_LEFT); }
        $out = '';
        foreach (str_split($bits, 8) as $byte) { if (strlen($byte) === 8) { $out .= chr(bindec($byte)); } }
        return $out;
    }
}

/** New random secret (160 bits, base32). */
if (!function_exists('totp_new_secret')) {
    function totp_new_secret() { return totp_base32_encode(random_bytes(20)); }
}

if (!function_exists('totp_code_at')) {
    function totp_code_at($secret, $step) {
        $key = totp_base32_decode($secret);
        $msg = pack('N2', ($step >> 32) & 0xFFFFFFFF, $step & 0xFFFFFFFF);
        $h = hash_hmac('sha1', $msg, $key, true);
        $o = ord($h[19]) & 0x0F;
        $n = ((ord($h[$o]) & 0x7F) << 24) | (ord($h[$o + 1]) << 16) | (ord($h[$o + 2]) << 8) | ord($h[$o + 3]);
        return str_pad((string) ($n % 1000000), 6, '0', STR_PAD_LEFT);
    }
}

/**
 * Checks a 6-digit code, allowing one step of clock drift either way.
 * Returns the matching step (int) or false. Steps <= $last_step are refused so
 * a code can be used only once.
 */
if (!function_exists('totp_verify')) {
    function totp_verify($secret, $code, $last_step = null, $time = null) {
        $code = preg_replace('/\D/', '', (string) $code);
        if (strlen($code) !== 6 || !$secret) { return false; }
        $now = (int) floor(($time === null ? time() : $time) / 30);
        foreach (array(0, -1, 1) as $d) {
            $step = $now + $d;
            if ($last_step !== null && $step <= (int) $last_step) { continue; }
            if (hash_equals(totp_code_at($secret, $step), $code)) { return $step; }
        }
        return false;
    }
}

if (!function_exists('totp_uri')) {
    function totp_uri($secret, $account, $issuer = 'Mikoposoft') {
        return 'otpauth://totp/' . rawurlencode($issuer) . ':' . rawurlencode($account)
            . '?secret=' . $secret . '&issuer=' . rawurlencode($issuer) . '&algorithm=SHA1&digits=6&period=30';
    }
}

/** 8 one-time recovery codes: [plain list, JSON of hashes]. */
if (!function_exists('totp_recovery_codes')) {
    function totp_recovery_codes($n = 8) {
        $alpha = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $plain = array(); $hashes = array();
        for ($i = 0; $i < $n; $i++) {
            $raw = '';
            for ($j = 0; $j < 10; $j++) { $raw .= $alpha[random_int(0, 31)]; }
            $code = substr($raw, 0, 5) . '-' . substr($raw, 5);
            $plain[] = $code;
            $hashes[] = password_hash($code, PASSWORD_DEFAULT);
        }
        return array($plain, json_encode($hashes));
    }
}

/** Uses a recovery code: returns the remaining hashes JSON, or false when no match. */
if (!function_exists('totp_use_recovery')) {
    function totp_use_recovery($json, $typed) {
        $raw = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $typed));
        if (strlen($raw) !== 10) { return false; }
        $code = substr($raw, 0, 5) . '-' . substr($raw, 5);
        $list = json_decode((string) $json, true) ?: array();
        foreach ($list as $i => $h) {
            if (password_verify($code, $h)) {
                unset($list[$i]);
                return json_encode(array_values($list));
            }
        }
        return false;
    }
}
