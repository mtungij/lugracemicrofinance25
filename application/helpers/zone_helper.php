<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Zone managers: officers (officer panel) who supervise several branches.
 * The officer panel works on one branch at a time (session blanch_id); a zone
 * manager switches between the branches given to them in tbl_employee_zone.
 * The position is found by its name, so its id may differ between servers.
 */

if (!function_exists('zone_position_id')) {
    /** position_id of ZONE MANAGER, or 0 when the migration has not run. */
    function zone_position_id() {
        static $id = null;
        if ($id !== null) { return $id; }
        $CI =& get_instance();
        $row = $CI->db->query("SELECT position_id FROM tbl_position WHERE UPPER(TRIM(position)) = 'ZONE MANAGER' ORDER BY position_id LIMIT 1")->row();
        $id = $row ? (int) $row->position_id : 0;
        return $id;
    }
}

if (!function_exists('zone_ready')) {
    function zone_ready() {
        static $ok = null;
        if ($ok === null) { $CI =& get_instance(); $ok = zone_position_id() > 0 && $CI->db->table_exists('tbl_employee_zone'); }
        return $ok;
    }
}

if (!function_exists('zone_is_manager_position')) {
    function zone_is_manager_position($position_id) {
        return zone_ready() && (int) $position_id === zone_position_id();
    }
}

if (!function_exists('zone_branches')) {
    /** Branches (blanch_id, blanch_name) a zone manager supervises, by name. */
    function zone_branches($empl_id, $comp_id) {
        if (!zone_ready()) { return array(); }
        $CI =& get_instance();
        return $CI->db->select('b.blanch_id, b.blanch_name')
            ->from('tbl_employee_zone z')
            ->join('tbl_blanch b', 'b.blanch_id = z.blanch_id AND b.comp_id = z.comp_id')
            ->where(array('z.empl_id' => (int) $empl_id, 'z.comp_id' => (int) $comp_id))
            ->order_by('b.blanch_name', 'ASC')->get()->result();
    }
}

if (!function_exists('zone_branch_ids')) {
    function zone_branch_ids($empl_id, $comp_id) {
        return array_map(function ($b) { return (int) $b->blanch_id; }, zone_branches($empl_id, $comp_id));
    }
}

if (!function_exists('zone_clean_ids')) {
    /** Keeps the posted branch ids that belong to the company. */
    function zone_clean_ids($ids, $comp_id) {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $ids))));
        if (!$ids) { return array(); }
        $CI =& get_instance();
        $rows = $CI->db->select('blanch_id')->where('comp_id', (int) $comp_id)->where_in('blanch_id', $ids)->get('tbl_blanch')->result();
        return array_map(function ($r) { return (int) $r->blanch_id; }, $rows);
    }
}

if (!function_exists('zone_save')) {
    /** Replaces the branches of a zone manager. */
    function zone_save($empl_id, $comp_id, array $ids) {
        $CI =& get_instance();
        $CI->db->where(array('empl_id' => (int) $empl_id, 'comp_id' => (int) $comp_id))->delete('tbl_employee_zone');
        foreach ($ids as $id) {
            $CI->db->insert('tbl_employee_zone', array('empl_id' => (int) $empl_id, 'blanch_id' => (int) $id, 'comp_id' => (int) $comp_id));
        }
    }
}

if (!function_exists('zone_session_branches')) {
    /**
     * Branches the logged-in officer may switch between: the zone branches of
     * a zone manager, otherwise an empty list (they stay on their own branch).
     */
    function zone_session_branches() {
        static $cache = null;
        if ($cache !== null) { return $cache; }
        $CI =& get_instance();
        $cache = array();
        if (zone_is_manager_position($CI->session->userdata('position_id'))) {
            $cache = zone_branches($CI->session->userdata('empl_id'), $CI->session->userdata('comp_id'));
        }
        return $cache;
    }
}
