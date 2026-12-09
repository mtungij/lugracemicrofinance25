<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Bottom bar shown to logged-in users when a branch is unpaid or about to be due.
if (!function_exists('sub_session_status')) { return; }
$sb = sub_session_status();
if (!$sb['expired'] && !$sb['due_soon']) { return; }
$sb_e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$sb_list = function ($rows) use ($sb_e) {
    $out = array();
    foreach ($rows as $b) { $out[] = $sb_e($b->blanch_name) . ' (' . date('d/m/Y', strtotime($b->due_date)) . ')'; }
    return implode(', ', $out);
};
$sb_level = $sb['expired'] ? 'bad' : 'warn';
$sb_text = $sb['expired']
    ? sprintf(lang('ui_sub_banner_expired'), $sb_list($sb['expired']))
    : sprintf(lang('ui_sub_banner_soon'), $sb_list($sb['due_soon']));
$sb_key = 'sub-banner-' . md5($sb_text . date('Y-m-d'));
?>
<div class="sub-banner sub-<?php echo $sb_level; ?>" id="subBanner" data-key="<?php echo $sb_key; ?>" role="status">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
  <span class="sub-banner-text"><?php echo $sb_text; ?></span>
  <a class="sub-banner-btn" href="<?php echo base_url('subscription/locked'); ?>"><?php echo $sb_e(lang('ui_sub_enter_code')); ?></a>
  <button type="button" class="sub-banner-x" aria-label="close" onclick="try{sessionStorage.setItem(this.parentNode.getAttribute('data-key'),'1')}catch(e){}this.parentNode.style.display='none'">&times;</button>
</div>
<style>
.sub-banner { position: fixed; left: 50%; bottom: 16px; transform: translateX(-50%); z-index: 2000; width: calc(100% - 32px); max-width: 880px;
  display: flex; align-items: center; gap: 12px; padding: 12px 14px 12px 16px; border-radius: 14px; font-size: .88rem; line-height: 1.45;
  box-shadow: 0 16px 40px rgba(15,23,42,.22); font-family: inherit; }
.sub-banner svg { width: 22px; height: 22px; flex: 0 0 auto; }
.sub-banner-text { flex: 1; }
.sub-banner.sub-warn { background: #fffbeb; color: #92400e; border: 1px solid #fcd34d; }
.sub-banner.sub-bad { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }
.sub-banner-btn { flex: 0 0 auto; border-radius: 10px; padding: 7px 14px; font-weight: 600; text-decoration: none !important; color: #fff !important; white-space: nowrap; }
.sub-warn .sub-banner-btn { background: #d97706; } .sub-bad .sub-banner-btn { background: #dc2626; }
.sub-banner-x { border: 0; background: transparent; color: inherit; font-size: 22px; line-height: 1; cursor: pointer; opacity: .7; padding: 0 4px; }
@media (max-width: 640px) { .sub-banner { flex-wrap: wrap; } .sub-banner-text { flex-basis: calc(100% - 40px); } }
</style>
<script>try{var sbx=document.getElementById('subBanner');if(sbx&&sessionStorage.getItem(sbx.getAttribute('data-key'))){sbx.style.display='none';}}catch(e){}</script>
