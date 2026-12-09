<?php
// One login page for company admins, admin employees and officers (Welcome::Employee_signin).
$lang_now = $this->session->userdata('lang') ?: config_item('language');
$is_sw = $lang_now === 'kiswahili';
$err = $this->session->flashdata('mass');
$ok = $this->session->flashdata('massage');
$phone = (string) $this->session->flashdata('login_phone');
?><!doctype html>
<html lang="<?php echo $is_sw ? 'sw' : 'en'; ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mikoposoft | <?php echo lang('ui_login_title'); ?></title>
<link rel="icon" href="<?php echo base_url(); ?>assets/img/pwa/icon-32.png" type="image/png">
<link rel="manifest" href="<?php echo base_url(); ?>manifest.json">
<meta name="theme-color" content="#0891b2">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Mikoposoft">
<link rel="apple-touch-icon" href="<?php echo base_url(); ?>assets/img/pwa/icon-180.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
(function(){try{var t=localStorage.getItem('evamo-theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
</script>
<style>
:root { --cyan: #0891b2; --cyan-d: #0e7490; --ink: #0f172a; --muted: #64748b; --line: #e2e8f0; --bg: #f1f5f9; --card: #fff; --field: #fff; }
html[data-theme="dark"] { --ink: #e2e8f0; --muted: #94a3b8; --line: #334155; --bg: #0b1220; --card: #111827; --field: #0f172a; }
* { box-sizing: border-box; }
body { margin: 0; min-height: 100vh; font-family: 'Poppins', system-ui, sans-serif; background: var(--bg); color: var(--ink); display: flex; }
.lg-wrap { display: grid; grid-template-columns: 1.1fr 1fr; width: 100%; min-height: 100vh; }
.lg-brand { position: relative; overflow: hidden; color: #fff; padding: 48px 56px; display: flex; flex-direction: column; justify-content: space-between;
    background: radial-gradient(1200px 600px at -10% -10%, #22d3ee 0%, transparent 55%), linear-gradient(135deg, #0e7490 0%, #0891b2 45%, #0c4a6e 100%); }
.lg-brand::after { content: ""; position: absolute; right: -120px; bottom: -120px; width: 420px; height: 420px; border-radius: 50%; border: 60px solid rgba(255,255,255,.07); }
.lg-logo { background: #fff; border-radius: 14px; padding: 12px 18px; display: inline-block; box-shadow: 0 10px 30px rgba(0,0,0,.15); }
.lg-logo img { height: 34px; display: block; }
.lg-brand h1 { font-size: 2.3rem; font-weight: 800; line-height: 1.2; margin: 0 0 14px; max-width: 520px; }
.lg-brand p { opacity: .9; max-width: 460px; line-height: 1.7; margin: 0; }
.lg-points { list-style: none; padding: 0; margin: 28px 0 0; display: grid; gap: 12px; }
.lg-points li { display: flex; gap: 12px; align-items: center; opacity: .95; }
.lg-points span { width: 30px; height: 30px; border-radius: 9px; background: rgba(255,255,255,.16); display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; }
.lg-foot { font-size: .8rem; opacity: .75; position: relative; z-index: 1; }
.lg-side { display: flex; align-items: center; justify-content: center; padding: 32px 20px; position: relative;
    background: linear-gradient(160deg, rgba(241,245,249,.55), rgba(8,145,178,.25)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover no-repeat; }
html[data-theme="dark"] .lg-side { background: linear-gradient(160deg, rgba(11,18,32,.82), rgba(12,74,110,.7)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover no-repeat; }
.lg-card { position: relative; z-index: 1; }
.lg-top { position: absolute; top: 20px; right: 24px; display: flex; gap: 8px; }
.lg-chip { border: 1px solid var(--line); background: var(--card); color: var(--ink); border-radius: 999px; padding: 6px 14px; font-size: .8rem; font-weight: 600; text-decoration: none; cursor: pointer; font-family: inherit; }
.lg-chip.on { background: var(--cyan); border-color: var(--cyan); color: #fff; }
.lg-card { width: 100%; max-width: 410px; background: var(--card); backdrop-filter: blur(6px); border: 1px solid var(--line); border-radius: 20px; padding: 36px 32px; box-shadow: 0 24px 60px rgba(12,74,110,.28); }
.lg-card .lg-mlogo { display: none; text-align: center; margin-bottom: 18px; }
.lg-card .lg-mlogo img { height: 34px; }
.lg-card h2 { font-size: 1.55rem; font-weight: 800; margin: 0 0 6px; }
.lg-card .lg-sub { color: var(--muted); margin: 0 0 24px; font-size: .92rem; }
.lg-field { margin-bottom: 16px; }
.lg-field label { display: block; font-weight: 600; font-size: .86rem; margin-bottom: 7px; }
.lg-input { position: relative; }
.lg-input svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--muted); }
.lg-input input { width: 100%; height: 50px; border: 1.5px solid var(--line); border-radius: 12px; padding: 0 46px 0 44px; font-size: 1rem; font-family: inherit; background: var(--field); color: var(--ink); outline: none; transition: border-color .15s, box-shadow .15s; }
.lg-input input:focus { border-color: var(--cyan); box-shadow: 0 0 0 4px rgba(8,145,178,.15); }
.lg-eye { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: var(--muted); cursor: pointer; padding: 8px; border-radius: 8px; }
.lg-eye svg { position: static; transform: none; }
.lg-btn { width: 100%; height: 50px; border: 0; border-radius: 12px; background: var(--cyan); color: #fff; font-weight: 700; font-size: 1rem; font-family: inherit; cursor: pointer; margin-top: 6px; transition: background .15s; display: flex; align-items: center; justify-content: center; gap: 8px; }
.lg-btn:hover { background: var(--cyan-d); }
.lg-btn[disabled] { opacity: .75; cursor: wait; }
.lg-alert { border-radius: 12px; padding: 11px 14px; font-size: .88rem; margin-bottom: 18px; }
.lg-alert.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.lg-alert.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
html[data-theme="dark"] .lg-alert.err { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.35); color: #fca5a5; }
html[data-theme="dark"] .lg-alert.ok { background: rgba(16,185,129,.12); border-color: rgba(16,185,129,.35); color: #6ee7b7; }
.lg-help { text-align: center; color: var(--muted); font-size: .82rem; margin-top: 20px; line-height: 1.6; }
.lg-caps { display: none; color: #b45309; font-size: .78rem; margin-top: 6px; }
@media (max-width: 900px) {
    .lg-wrap { grid-template-columns: 1fr; }
    .lg-brand { display: none; }
    .lg-card .lg-mlogo { display: block; }
    .lg-side { padding-top: 70px; }
}
</style>
</head>
<body>
<div class="lg-wrap">
    <section class="lg-brand">
        <div style="position:relative;z-index:1"><span class="lg-logo"><img src="<?php echo base_url(); ?>assets/img/mikoposoft-logo.png" alt="Mikoposoft"></span></div>
        <div style="position:relative;z-index:1">
            <h1><?php echo lang('ui_login_hero'); ?></h1>
            <p><?php echo lang('ui_login_hero_sub'); ?></p>
            <ul class="lg-points">
                <li><span>&#10003;</span><?php echo lang('ui_login_pt1'); ?></li>
                <li><span>&#10003;</span><?php echo lang('ui_login_pt2'); ?></li>
                <li><span>&#10003;</span><?php echo lang('ui_login_pt3'); ?></li>
            </ul>
        </div>
        <div class="lg-foot">&copy; <?php echo date('Y'); ?> Mikoposoft &middot; Brainsoft Technology</div>
    </section>

    <section class="lg-side">
        <div class="lg-top">
            <a class="lg-chip<?php echo $is_sw ? ' on' : ''; ?>" href="<?php echo base_url('language/kiswahili'); ?>">SW</a>
            <a class="lg-chip<?php echo $is_sw ? '' : ' on'; ?>" href="<?php echo base_url('language/english'); ?>">EN</a>
            <button type="button" class="lg-chip" id="lgTheme" aria-label="Theme">&#9680;</button>
        </div>
        <div class="lg-card">
            <div class="lg-mlogo"><img src="<?php echo base_url(); ?>assets/img/mikoposoft-logo.png" alt="Mikoposoft"></div>
            <h2><?php echo lang('ui_login_welcome'); ?></h2>
            <p class="lg-sub"><?php echo lang('ui_login_sub'); ?></p>

            <?php if ($err): ?><div class="lg-alert err" role="alert"><?php echo html_escape($err); ?></div><?php endif; ?>
            <?php if ($ok): ?><div class="lg-alert ok" role="status"><?php echo html_escape($ok); ?></div><?php endif; ?>

            <?php echo form_open('welcome/Employee_signin', array('id' => 'lgForm', 'autocomplete' => 'on')); ?>
                <div class="lg-field">
                    <label for="lgPhone"><?php echo lang('ui_login_phone'); ?></label>
                    <div class="lg-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
                        <input type="tel" name="phone" id="lgPhone" inputmode="tel" autocomplete="username" required maxlength="16"
                               value="<?php echo html_escape($phone); ?>" placeholder="07XXXXXXXX"<?php echo $phone === '' ? ' autofocus' : ''; ?>>
                    </div>
                </div>
                <div class="lg-field">
                    <label for="lgPass"><?php echo lang('ui_login_password'); ?></label>
                    <div class="lg-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="password" id="lgPass" autocomplete="current-password" required placeholder="••••••"<?php echo $phone !== '' ? ' autofocus' : ''; ?>>
                        <button type="button" class="lg-eye" id="lgEye" aria-label="<?php echo lang('ui_cs_show'); ?>">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="lg-caps" id="lgCaps"><?php echo lang('ui_login_caps'); ?></div>
                </div>
                <button type="submit" class="lg-btn" id="lgBtn"><?php echo lang('ui_login_btn'); ?></button>
            <?php echo form_close(); ?>

            <div class="lg-help"><?php echo lang('ui_login_help'); ?></div>
        </div>
    </section>
</div>
<script>
(function () {
    var pass = document.getElementById('lgPass');
    document.getElementById('lgEye').addEventListener('click', function () {
        pass.type = pass.type === 'password' ? 'text' : 'password';
        pass.focus();
    });
    pass.addEventListener('keyup', function (e) {
        document.getElementById('lgCaps').style.display = e.getModifierState && e.getModifierState('CapsLock') ? 'block' : 'none';
    });
    document.getElementById('lgForm').addEventListener('submit', function () {
        var b = document.getElementById('lgBtn');
        b.disabled = true;
        b.textContent = <?php echo json_encode(lang('ui_login_wait')); ?>;
    });
    document.getElementById('lgTheme').addEventListener('click', function () {
        var r = document.documentElement, dark = r.getAttribute('data-theme') === 'dark';
        if (dark) { r.removeAttribute('data-theme'); } else { r.setAttribute('data-theme', 'dark'); }
        try { localStorage.setItem('evamo-theme', dark ? 'light' : 'dark'); } catch (e) {}
    });
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () { navigator.serviceWorker.register(<?php echo json_encode(base_url('sw.js')); ?>).catch(function () {}); });
    }
})();
</script>
</body>
</html>
