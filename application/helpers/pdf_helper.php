<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('mpdf_config')) {
    /**
     * mPDF settings with a writable temporary folder. By default mPDF writes to
     * vendor/mpdf/mpdf/tmp, which the web server usually may not write to
     * ("Temporary files directory ... is not writable"). Each OS user gets its own
     * folder under the system temp dir, because mPDF creates its cache files 0600.
     * Usage: new \Mpdf\Mpdf(mpdf_config(['format' => 'A4']))
     */
    function mpdf_config(array $config = array()) {
        if (empty($config['tempDir'])) {
            $dir = rtrim(sys_get_temp_dir(), '/') . '/mpdf-' . (function_exists('posix_geteuid') ? posix_geteuid() : 'app');
            if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
            $config['tempDir'] = $dir;
        }
        return $config;
    }
}
