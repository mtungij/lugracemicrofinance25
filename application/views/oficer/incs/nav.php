<div id="wrapper">

    <nav class="navbar navbar-fixed-top app-topbar">
        <div class="container-fluid">
            <div class="navbar-btn">
                <button type="button" class="btn-toggle-offcanvas"><?php echo ui_icon('menu'); ?></button>
            </div>

            <div class="navbar-brand">
                <a href=""><img src="<?php echo base_url() ?>assets/img/mikopo.png" alt="Lucid Logo" class="img-responsive logo"></a>                
            </div>
            
            <div class="navbar-right">
                                

                <?php
                $ui_lang = $this->session->userdata('lang') ? $this->session->userdata('lang') : config_item('language');
                $ui_is_sw = ($ui_lang === 'kiswahili');
                $ui_flag_tz = '<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#1eb53a" d="M0 0h30L0 20z"/><path fill="#00a3dd" d="M30 0v20H0z"/><path stroke="#fcd116" stroke-width="8" d="M0 20L30 0"/><path stroke="#000" stroke-width="5" d="M0 20L30 0"/></svg>';
                $ui_flag_gb = '<svg viewBox="0 0 60 40" aria-hidden="true"><path fill="#012169" d="M0 0h60v40H0z"/><path stroke="#fff" stroke-width="8" d="M0 0l60 40M60 0L0 40"/><path stroke="#c8102e" stroke-width="3" d="M0 0l60 40M60 0L0 40"/><path stroke="#fff" stroke-width="12" d="M30 0v40M0 20h60"/><path stroke="#c8102e" stroke-width="7" d="M30 0v40M0 20h60"/></svg>';
                ?>
                <div class="topbar-actions">
                    <?php $zone_list = function_exists('zone_session_branches') ? zone_session_branches() : array();
                    if (count($zone_list) > 1):
                        $zone_cur = (int) $this->session->userdata('blanch_id'); $zone_name = '';
                        foreach ($zone_list as $zb) { if ((int) $zb->blanch_id === $zone_cur) { $zone_name = $zb->blanch_name; } } ?>
                    <div class="dropdown zone-switch">
                        <a href="javascript:void(0);" class="lang-pill" data-toggle="dropdown" title="<?php echo html_escape(lang('ui_zone_switch')); ?>">
                            <?php echo ui_icon('building'); ?><span class="zone-name"><?php echo html_escape($zone_name); ?></span><?php echo ui_icon('chevron-down'); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div style="padding:6px 14px;font-size:.72rem;font-weight:700;letter-spacing:.04em;color:var(--muted,#6b7280);text-transform:uppercase"><?php echo lang('ui_zone_switch'); ?></div>
                            <?php foreach ($zone_list as $zb): ?>
                            <form method="post" action="<?php echo base_url('oficer/switch_branch'); ?>" style="margin:0">
                                <input type="hidden" name="blanch_id" value="<?php echo (int) $zb->blanch_id; ?>">
                                <button type="submit" class="dropdown-item" style="width:100%;text-align:left;border:0;background:none;padding:8px 14px;<?php echo (int) $zb->blanch_id === $zone_cur ? 'font-weight:700;color:#0891b2' : ''; ?>"><?php echo (int) $zb->blanch_id === $zone_cur ? '&#10003; ' : ''; ?><?php echo html_escape($zb->blanch_name); ?></button>
                            </form>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <style>.zone-switch .zone-name{max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}@media (max-width:600px){.zone-switch .zone-name{max-width:80px}}</style>
                    <?php endif; ?>
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="lang-pill" data-toggle="dropdown" title="Language">
                            <?php echo ui_icon('globe'); ?><?php echo $ui_is_sw ? $ui_flag_tz : $ui_flag_gb; ?><?php echo $ui_is_sw ? 'SW' : 'EN'; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right lang-menu">
                            <a href="<?php echo base_url('language/kiswahili'); ?>"<?php echo $ui_is_sw ? ' class="active"' : ''; ?>><?php echo $ui_flag_tz; ?> <span>Kiswahili</span></a>
                            <a href="<?php echo base_url('language/english'); ?>"<?php echo $ui_is_sw ? '' : ' class="active"'; ?>><?php echo $ui_flag_gb; ?> <span>English</span></a>
                        </div>
                    </div>
                    <button type="button" class="topbar-icon" id="themeToggle" title="Dark mode"><?php echo ui_icon('moon','icon-moon') . ui_icon('sun','icon-sun'); ?></button>
                    <button type="button" class="topbar-icon accent" id="installApp" title="Install app"><?php echo ui_icon('download'); ?></button>
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="user-chip" data-toggle="dropdown">
                            <img src="<?php echo base_url(); ?>assets/img/male.jpeg" alt="">
                            <span class="user-chip-name"><?php echo htmlspecialchars((string)@$_SESSION['empl_name']); ?></span>
                            <?php echo ui_icon('chevron-down'); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="<?php echo base_url('oficer/setting'); ?>"><?php echo ui_icon('settings'); ?> <?php echo lang('ui_settings'); ?></a>
                            <div class="divider"></div>
                            <a href="<?php echo base_url('welcome/empl_logout'); ?>"><?php echo ui_icon('log-out'); ?> <?php echo lang('ui_logout'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
<?php $this->load->view('subscription/_banner'); ?>
