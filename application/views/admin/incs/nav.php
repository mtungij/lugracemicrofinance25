<div id="wrapper">

    <nav class="navbar navbar-fixed-top app-topbar">
        <div class="container-fluid">
            <div class="navbar-btn">
                <button type="button" class="btn-toggle-offcanvas"><?php echo ui_icon('menu'); ?></button>
            </div>

            <div class="navbar-brand">
                <a href=""><img src="<?php echo base_url() ?>assets/img/mikopo.png" alt="Lucid Logo" class="img-responsive logo"></a>                
            </div>
            <?php 
  @$comp_id = $this->session->userdata('comp_id');
  // Only users who may see customers get the list of every customer.
  $nav_can_customers = !function_exists('admin_can') || admin_can('customer', 'view');
  $customer_search = $nav_can_customers ? $this->queries->get_allcustomerDatagroup($comp_id) : array();
             ?>
            <div class="navbar-right">
                <?php if ($nav_can_customers): ?>
                <form id="navbar-search" class="navbar-form search-form" style="width:300px;">
                    
                   <select type="number" class="form-control select2" name=""onchange="location = this.value;">
                       <option value="">Search customer</option>
                        <?php foreach ($customer_search as $customer_searchs): ?>
                       <option value="<?php echo base_url("admin/customer_profile/{$customer_searchs->customer_id}"); ?>"><?php echo $customer_searchs->f_name; ?> <?php echo $customer_searchs->m_name; ?> <?php echo $customer_searchs->l_name; ?> - (<?php echo $customer_searchs->blanch_name; ?>)</option>
                       <?php endforeach ?>
                   </select>
               </form>
                <?php endif; ?>

                <?php
                $ui_lang = $this->session->userdata('lang') ? $this->session->userdata('lang') : config_item('language');
                $ui_is_sw = ($ui_lang === 'kiswahili');
                $ui_flag_tz = '<svg viewBox="0 0 30 20" aria-hidden="true"><path fill="#1eb53a" d="M0 0h30L0 20z"/><path fill="#00a3dd" d="M30 0v20H0z"/><path stroke="#fcd116" stroke-width="8" d="M0 20L30 0"/><path stroke="#000" stroke-width="5" d="M0 20L30 0"/></svg>';
                $ui_flag_gb = '<svg viewBox="0 0 60 40" aria-hidden="true"><path fill="#012169" d="M0 0h60v40H0z"/><path stroke="#fff" stroke-width="8" d="M0 0l60 40M60 0L0 40"/><path stroke="#c8102e" stroke-width="3" d="M0 0l60 40M60 0L0 40"/><path stroke="#fff" stroke-width="12" d="M30 0v40M0 20h60"/><path stroke="#c8102e" stroke-width="7" d="M30 0v40M0 20h60"/></svg>';
                ?>
                <div class="topbar-actions">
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
                            <span class="user-chip-name"><?php echo htmlspecialchars((string)@$_SESSION['comp_name']); ?></span>
                            <?php echo ui_icon('chevron-down'); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right um-menu">
                            <div class="um-head">
                                <small><?php echo lang('ui_um_signed_in'); ?></small>
                                <b><?php echo htmlspecialchars((string) (@$_SESSION['empl_name'] ?: @$_SESSION['comp_name'])); ?></b>
                            </div>
                            <a href="<?php echo base_url('admin/setting#Account'); ?>" class="um-item">
                                <?php echo ui_icon('users'); ?>
                                <span class="um-text"><?php echo lang('ui_um_my_profile'); ?><small><?php echo lang('ui_um_my_profile_sub'); ?></small></span>
                            </a>
                            <a href="<?php echo base_url('admin/company_settings'); ?>" class="um-item">
                                <?php echo ui_icon('building'); ?>
                                <span class="um-text"><?php echo lang('ui_um_company'); ?><small><?php echo lang('ui_um_company_sub'); ?></small></span>
                            </a>
                            <div class="divider"></div>
                            <a href="<?php echo base_url('welcome/logout'); ?>" class="um-item um-logout"><?php echo ui_icon('log-out'); ?> <span class="um-text"><?php echo lang('ui_logout'); ?></span></a>
                        </div>
                        <style>
                        .um-menu { min-width: 300px; padding: 0 0 6px; overflow: hidden; }
                        .um-menu .um-head { padding: 14px 18px; background: var(--surface-2, #f3f4f6); border-bottom: 1px solid var(--border, #e5e7eb); margin-bottom: 6px; }
                        .um-menu .um-head small { display: block; color: var(--muted, #6b7280); font-size: .8rem; }
                        .um-menu .um-head b { color: var(--text, #111827); }
                        .um-menu .um-item { display: flex !important; align-items: center; gap: 10px; }
                        .um-menu .um-text { flex: 1; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
                        .um-menu .um-text small { color: var(--muted, #9ca3af); font-size: .72rem; white-space: nowrap; }
                        .um-menu .um-logout, .um-menu .um-logout svg { color: #ef4444 !important; }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </nav>
<?php $this->load->view('subscription/_banner'); ?>
