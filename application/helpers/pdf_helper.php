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

if (!function_exists('pdf_table_download')) {
    /**
     * Download a landscape A4 PDF of a simple table: company header, title,
     * then the rows (written in chunks so long lists fit in memory). A last
     * row whose first cell is TOTAL is printed bold.
     *
     * @param object $compdata tbl_company row (name, address, logo)
     * @param string $title    report title
     * @param array  $headers  column titles
     * @param array  $rows     list of arrays of plain values (escaped here)
     * @param string $filename without extension
     */
    function pdf_table_download($compdata, $title, array $headers, array $rows, $filename) {
        @ini_set('memory_limit', '1024M');
        @set_time_limit(300);
        $CI =& get_instance();
        $view = 'admin/table_report_pdf';
        $mpdf = new \Mpdf\Mpdf(mpdf_config(['mode' => 'utf-8', 'format' => 'A4-L', 'orientation' => 'L']));
        $mpdf->simpleTables = true;
        $mpdf->packTableData = true;
        $mpdf->SetTitle($title);
        $mpdf->SetFooter('{DATE d-m-Y H:i}||{PAGENO}/{nbpg}');
        $mpdf->WriteHTML($CI->load->view($view, ['part' => 'css'], true), \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($CI->load->view($view, ['part' => 'head', 'compdata' => $compdata, 'title' => $title], true), \Mpdf\HTMLParserMode::HTML_BODY);
        $chunks = $rows ? array_chunk($rows, 300) : array(array());
        foreach ($chunks as $chunk) {
            $mpdf->WriteHTML($CI->load->view($view, ['part' => 'rows', 'headers' => $headers, 'chunk' => $chunk], true), \Mpdf\HTMLParserMode::HTML_BODY);
        }
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename);
        $mpdf->Output($filename . '.pdf', 'D');
        exit;
    }
}
