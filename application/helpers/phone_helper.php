<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Tanzanian mobile numbers.
 * Accepts 0712345678, 712345678, 255712345678, +255 712 345 678 (spaces,
 * dashes and dots are ignored) and returns the stored form 255712345678.
 * Returns FALSE for anything with too few / too many digits or a non-mobile
 * prefix (the number after 255/0 must start with 6 or 7 and have 9 digits).
 */
if (!function_exists('tz_phone_normalize')) {
    function tz_phone_normalize($raw)
    {
        $raw = preg_replace('/[\s\-\.\(\)]/', '', (string) $raw);
        if (preg_match('/^(?:\+?255|0)?([67]\d{8})$/', $raw, $m)) {
            return '255' . $m[1];
        }
        return FALSE;
    }
}

/* HTML pattern matching tz_phone_normalize() (spaces not allowed client side). */
if (!function_exists('tz_phone_pattern')) {
    function tz_phone_pattern()
    {
        return '(\+?255|0)?[67][0-9]{8}';
    }
}

/*
 * Phone input attributes for registration forms: type, pattern, max length
 * and the error message the browser shows.
 */
if (!function_exists('tz_phone_attrs')) {
    function tz_phone_attrs()
    {
        $msg = htmlspecialchars(lang('ui_phone_invalid'), ENT_QUOTES, 'UTF-8');
        return 'type="tel" inputmode="tel" maxlength="13" pattern="' . tz_phone_pattern() . '"'
            . ' title="' . $msg . '"'
            . ' oninvalid="this.setCustomValidity(this.validity.valueMissing ? \'\' : this.title)"'
            . ' oninput="this.setCustomValidity(\'\')"';
    }
}
