<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$ok_msg = $this->session->flashdata('sub_ok');
$err_msg = $this->session->flashdata('sub_error');
$typed = $this->session->flashdata('sub_code');
$locked = $status['locked'];
$rows = array_merge($status['expired'], $status['due_soon']);
$support = getenv('SUPPORT_PHONE') ?: '';
$state_label = array(
    'expired' => lang('ui_sub_st_expired'), 'due_soon' => lang('ui_sub_st_due_soon'),
    'active' => lang('ui_sub_st_active'), 'free' => lang('ui_sub_st_free'),
);
?><!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $e(lang('ui_sub_title')); ?> · Mikoposoft</title>
<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/pwa/icon-32.png'); ?>">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>(function(){try{var t=localStorage.getItem('evamo-theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
<style>
:root { --cyan:#0891b2; --cyan-d:#0e7490; --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --card:#fff; --field:#fff; }
html[data-theme="dark"] { --ink:#e2e8f0; --muted:#94a3b8; --line:#334155; --card:#111827; --field:#0f172a; }
* { box-sizing:border-box; }
body { margin:0; min-height:100vh; font-family:'Poppins',system-ui,sans-serif; color:var(--ink); display:flex; align-items:center; justify-content:center; padding:24px 16px;
  background: linear-gradient(160deg, rgba(241,245,249,.6), rgba(8,145,178,.3)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover fixed no-repeat; }
html[data-theme="dark"] body { background: linear-gradient(160deg, rgba(11,18,32,.85), rgba(12,74,110,.75)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover fixed no-repeat; }
.card { width:100%; max-width:480px; background:var(--card); border:1px solid var(--line); border-radius:20px; padding:34px 30px; box-shadow:0 24px 60px rgba(12,74,110,.28); }
.logo { text-align:center; margin-bottom:18px; } .logo img { height:34px; }
.ic { width:64px; height:64px; border-radius:18px; margin:0 auto 14px; display:flex; align-items:center; justify-content:center; }
.ic.lock { background:#fef2f2; color:#dc2626; } .ic.ok { background:#ecfdf5; color:#059669; } .ic.warn { background:#fffbeb; color:#d97706; }
html[data-theme="dark"] .ic.lock { background:rgba(239,68,68,.15); } html[data-theme="dark"] .ic.ok { background:rgba(16,185,129,.15); } html[data-theme="dark"] .ic.warn { background:rgba(245,158,11,.15); }
.ic svg { width:32px; height:32px; }
h1 { text-align:center; font-size:1.45rem; font-weight:800; margin:0 0 8px; }
.sub { text-align:center; color:var(--muted); font-size:.92rem; line-height:1.6; margin:0 0 20px; }
.list { border:1px solid var(--line); border-radius:14px; overflow:hidden; margin-bottom:20px; }
.list div { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:11px 14px; font-size:.88rem; }
.list div + div { border-top:1px solid var(--line); }
.list small { color:var(--muted); display:block; font-size:.76rem; }
.pill { border-radius:999px; padding:3px 10px; font-size:.74rem; font-weight:600; white-space:nowrap; }
.pill.expired { background:#fee2e2; color:#b91c1c; } .pill.due_soon { background:#fef3c7; color:#b45309; }
label { display:block; font-weight:600; font-size:.86rem; margin-bottom:7px; }
input { width:100%; height:52px; border:1.5px solid var(--line); border-radius:12px; padding:0 14px; font-size:1.15rem; letter-spacing:.18em; text-transform:uppercase; text-align:center; font-family:ui-monospace,Menlo,Consolas,monospace; background:var(--field); color:var(--ink); outline:none; }
input:focus { border-color:var(--cyan); box-shadow:0 0 0 4px rgba(8,145,178,.15); }
.btn { width:100%; height:50px; border:0; border-radius:12px; background:var(--cyan); color:#fff; font-weight:700; font-size:1rem; font-family:inherit; cursor:pointer; margin-top:12px; display:flex; align-items:center; justify-content:center; text-decoration:none; }
.btn:hover { background:var(--cyan-d); }
.btn.ghost { background:transparent; color:var(--muted); border:1px solid var(--line); margin-top:10px; height:44px; font-weight:600; font-size:.9rem; }
.alert { border-radius:12px; padding:11px 14px; font-size:.88rem; margin-bottom:16px; }
.alert.err { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; } .alert.ok { background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; }
html[data-theme="dark"] .alert.err { background:rgba(239,68,68,.12); border-color:rgba(239,68,68,.35); color:#fca5a5; }
html[data-theme="dark"] .alert.ok { background:rgba(16,185,129,.12); border-color:rgba(16,185,129,.35); color:#6ee7b7; }
.help { text-align:center; color:var(--muted); font-size:.82rem; margin-top:18px; line-height:1.6; }
.help a { color:var(--cyan); font-weight:600; text-decoration:none; }
</style>
</head>
<body>
<div class="card">
  <div class="logo"><img src="<?php echo base_url('assets/img/mikoposoft-logo.png'); ?>" alt="Mikoposoft"></div>

  <?php if ($locked): ?>
    <div class="ic lock"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></div>
    <h1><?php echo $e(lang('ui_sub_locked_title')); ?></h1>
    <p class="sub"><?php echo $e(lang($status['is_admin'] ? 'ui_sub_locked_admin' : 'ui_sub_locked_text')); ?></p>
  <?php elseif ($rows): ?>
    <div class="ic warn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg></div>
    <h1><?php echo $e(lang('ui_sub_title')); ?></h1>
    <p class="sub"><?php echo $e(lang('ui_sub_partial_text')); ?></p>
  <?php else: ?>
    <div class="ic ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></div>
    <h1><?php echo $e(lang('ui_sub_ok_title')); ?></h1>
  <?php endif; ?>

  <?php if ($ok_msg): ?><div class="alert ok"><?php echo $e($ok_msg); ?></div><?php endif; ?>
  <?php if ($err_msg): ?><div class="alert err"><?php echo $e($err_msg); ?></div><?php endif; ?>

  <?php if ($rows): ?>
  <div class="list">
    <?php foreach ($rows as $b): ?>
    <div>
      <span><strong><?php echo $e($b->blanch_name); ?></strong>
        <small><?php echo $e(lang('ui_sub_due')); ?>: <?php echo $e(date('d/m/Y', strtotime($b->due_date))); ?> · <?php echo $e(lang('ui_sub_fee')); ?>: <?php echo sub_money($b->monthly_fee); ?></small></span>
      <span class="pill <?php echo $e($b->state); ?>"><?php echo $e($b->state === 'due_soon' ? sprintf(lang('ui_sub_days_left'), max(0, $b->days_left)) : $state_label[$b->state]); ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($rows || $locked): ?>
  <form method="post" action="<?php echo base_url('subscription/activate'); ?>" autocomplete="off">
    <input type="hidden" name="token" value="<?php echo $e($token); ?>">
    <label for="code"><?php echo $e(lang('ui_sub_code_label')); ?></label>
    <input id="code" name="code" maxlength="20" placeholder="XXXX-XXXX-XXXX" value="<?php echo $e($typed); ?>" required autofocus>
    <button class="btn" type="submit"><?php echo $e(lang('ui_sub_activate_btn')); ?></button>
  </form>
  <?php endif; ?>

  <?php if (!$locked): ?>
    <a class="btn<?php echo $rows ? ' ghost' : ''; ?>" id="goHome" href="<?php echo base_url($home_url); ?>"><?php echo $e(lang('ui_sub_continue')); ?><?php if ($ok_msg && !$rows): ?> <span id="goIn" style="opacity:.8;margin-left:6px">(5)</span><?php endif; ?></a>
  <?php endif; ?>
  <a class="btn ghost" href="<?php echo base_url('welcome/logout'); ?>"><?php echo $e(lang('ui_logout')); ?></a>

  <p class="help"><?php echo $e(lang('ui_sub_help')); ?>
    <?php if ($support): ?><br><a href="tel:<?php echo $e(preg_replace('/[^0-9+]/', '', $support)); ?>"><?php echo $e($support); ?></a><?php endif; ?></p>
</div>
<script>
document.getElementById('code') && document.getElementById('code').addEventListener('input', function () {
  var v = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 12);
  this.value = v.replace(/(.{4})(?=.)/g, '$1-');
});
(function () {
  var n = document.getElementById('goIn'); if (!n) return;
  var left = 5, t = setInterval(function () {
    left--; n.textContent = '(' + left + ')';
    if (left <= 0) { clearInterval(t); location.href = document.getElementById('goHome').href; }
  }, 1000);
})();
</script>
</body>
</html>
