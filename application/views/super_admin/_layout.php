<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$flash_ok = $this->session->flashdata('super_ok');
$flash_err = $this->session->flashdata('super_error');
$state_label = array('active' => 'Imelipwa', 'due_soon' => 'Inakaribia', 'expired' => 'Imezimwa', 'free' => 'Haijawekwa');
$code_label = array('pending' => 'Inasubiri', 'used' => 'Imetumika', 'cancelled' => 'Imefutwa');
$fmt_date = function ($d) { return $d ? date('d/m/Y', strtotime($d)) : '—'; };
?><!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0891b2">
<meta name="robots" content="noindex">
<title>Malipo ya Huduma · Mikoposoft</title>
<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/pwa/icon-32.png'); ?>">
<?php include APPPATH . 'views/super_admin/_pwa_head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root { --cyan:#0891b2; --cyan-d:#0e7490; --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f1f5f9; --card:#fff; }
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Poppins', system-ui, sans-serif; color: var(--ink); background: var(--bg); font-size: 14px; }
a { color: var(--cyan); text-decoration: none; }
.top { background: #fff; border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 10; }
.top-in { max-width: 1280px; margin: 0 auto; padding: 10px 20px; display: flex; align-items: center; gap: 18px; }
.top img { height: 30px; display: block; }
.top .tag { background: #ecfeff; color: var(--cyan-d); border-radius: 999px; padding: 3px 10px; font-size: .72rem; font-weight: 700; letter-spacing: .05em; }
.top nav { display: flex; gap: 4px; margin-left: 12px; }
.top nav a { color: var(--muted); font-weight: 600; padding: 7px 12px; border-radius: 9px; }
.top nav a.on, .top nav a:hover { background: #ecfeff; color: var(--cyan-d); }
.top .me { margin-left: auto; color: var(--muted); font-size: .82rem; display: flex; gap: 12px; align-items: center; }
.top .me a { color: #dc2626; font-weight: 600; }
.wrap { max-width: 1280px; margin: 0 auto; padding: 22px 20px 60px; }
h1 { font-size: 1.4rem; font-weight: 800; margin: 0 0 4px; }
.lead { color: var(--muted); margin: 0 0 20px; }
.card { background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 18px; margin-bottom: 18px; box-shadow: 0 4px 16px rgba(15,23,42,.04); }
.card h2 { font-size: 1.02rem; font-weight: 700; margin: 0 0 14px; display: flex; align-items: center; gap: 10px; }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 18px; }
.stat { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
.stat small { color: var(--muted); font-weight: 600; font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; }
.stat b { display: block; font-size: 1.45rem; font-weight: 800; margin-top: 4px; }
.stat.g b { color: #059669; } .stat.y b { color: #d97706; } .stat.r b { color: #dc2626; } .stat.c b { color: var(--cyan-d); }
table { width: 100%; border-collapse: collapse; }
th { text-align: left; font-size: .74rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; padding: 9px 10px; border-bottom: 1px solid var(--line); background: #f8fafc; white-space: nowrap; }
td { padding: 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
tr:last-child td { border-bottom: 0; }
.tbl { overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; }
.num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
.pill { display: inline-block; border-radius: 999px; padding: 3px 10px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.pill.active, .pill.used { background: #d1fae5; color: #047857; }
.pill.due_soon, .pill.pending { background: #fef3c7; color: #b45309; }
.pill.expired { background: #fee2e2; color: #b91c1c; }
.pill.free, .pill.cancelled { background: #f1f5f9; color: #64748b; }
.dots { display: flex; gap: 6px; flex-wrap: wrap; }
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 38px; padding: 0 16px; border-radius: 10px; border: 0; background: var(--cyan); color: #fff !important; font-weight: 600; font-family: inherit; font-size: .88rem; cursor: pointer; white-space: nowrap; }
.btn:hover { background: var(--cyan-d); }
.btn.sm { height: 32px; padding: 0 12px; font-size: .8rem; }
.btn.ghost { background: #fff; color: var(--ink) !important; border: 1px solid var(--line); }
.btn.ghost:hover { background: #f8fafc; }
.btn.red { background: #fff; color: #dc2626 !important; border: 1px solid #fecaca; }
input[type=text], input[type=number], input[type=date], input[type=search], select, textarea { height: 38px; border: 1.5px solid var(--line); border-radius: 10px; padding: 0 10px; font-family: inherit; font-size: .9rem; color: var(--ink); background: #fff; outline: none; width: 100%; }
input:focus, select:focus { border-color: var(--cyan); box-shadow: 0 0 0 3px rgba(8,145,178,.13); }
label.f { display: block; font-weight: 600; font-size: .82rem; margin-bottom: 6px; }
.alert { border-radius: 12px; padding: 11px 14px; margin-bottom: 16px; font-size: .9rem; }
.alert.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.alert.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.muted { color: var(--muted); } .small { font-size: .8rem; }
.code { font-family: ui-monospace, Menlo, Consolas, monospace; font-weight: 700; letter-spacing: .08em; }
.copy-ic { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; margin-left: 6px; vertical-align: middle; border: 1px solid var(--line); border-radius: 8px; background: #fff; color: var(--muted); cursor: pointer; padding: 0; }
.copy-ic svg { width: 14px; height: 14px; }
.copy-ic:hover { color: var(--cyan-d); border-color: #67e8f9; background: #ecfeff; }
.copy-ic.done { color: #047857; border-color: #6ee7b7; background: #ecfdf5; }
.toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 12px; }
.toolbar input, .toolbar select { width: auto; min-width: 180px; }
/* ---- phones ---- */
.mnav { display: none; }
@media (max-width: 760px) {
  body { font-size: 15px; padding-bottom: 72px; }
  .top-in { padding: 10px 14px; gap: 10px; }
  .top img { height: 26px; }
  .top nav, .top .me span { display: none; }
  .wrap { padding: 16px 12px 24px; }
  h1 { font-size: 1.25rem; }
  .lead { font-size: .88rem; }
  .card { padding: 14px; border-radius: 14px; margin-bottom: 14px; }
  .card h2 { font-size: .98rem; }
  .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
  .stat { padding: 11px 12px; }
  .stat small { font-size: .68rem; }
  .stat b { font-size: 1.2rem; }
  .toolbar { gap: 8px; }
  .toolbar input, .toolbar select { min-width: 0; width: 100%; flex: 1 1 100%; }
  .toolbar .btn { flex: 1 1 100%; }
  input[type=text], input[type=number], input[type=date], input[type=search], select, textarea { font-size: 16px; height: 44px; }
  .btn { height: 44px; }
  .btn.sm { height: 36px; }
  .alert { font-size: .86rem; }
  #newCode { font-size: 1.25rem !important; }

  /* tables become cards */
  .tbl:has(table.stack) { border: 0; overflow: visible; }
  table.stack, table.stack tbody, table.stack tr, table.stack td { display: block; width: 100%; }
  table.stack thead { display: none; }
  table.stack tr { border: 1px solid var(--line); border-radius: 12px; padding: 4px 12px; margin-bottom: 10px; background: #fff; }
  table.stack td { border: 0; border-bottom: 1px dashed var(--line); padding: 9px 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; text-align: right; }
  table.stack td:last-child { border-bottom: 0; }
  table.stack td::before { content: attr(data-label); color: var(--muted); font-size: .74rem; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; text-align: left; flex: 0 0 auto; }
  table.stack td[data-label=""]::before { display: none; }
  table.stack td[data-label=""] { justify-content: flex-end; }
  table.stack td:first-child { display: block; text-align: left; font-weight: 600; border-bottom: 1px solid var(--line); padding: 11px 0 9px; }
  table.stack td:first-child::before { display: none; }
  table.stack td > div:not(.dots) { text-align: right; }
  table.stack td .dots { justify-content: flex-end; }
  table.stack td.num .btn { width: 100%; }
  table.stack td form { width: 100%; } table.stack td form .btn { width: 100%; }
  table.stack td:empty, table.stack td.blank { display: none; }
  /* editable rows: label above the field */
  table.stack.edit td { display: block; text-align: left; min-width: 0 !important; }
  table.stack.edit td::before { display: block; margin-bottom: 6px; }
  table.stack.edit td:first-child::before { display: none; }
  table.stack.edit td:first-child { font-size: 1rem; }
  table.stack.edit td input[type=checkbox] { width: 22px !important; height: 22px !important; }
  table.stack.edit td[data-label] { text-align: left !important; }

  /* bottom navigation */
  .mnav { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 20; background: #fff; border-top: 1px solid var(--line);
          padding: 6px 6px calc(6px + env(safe-area-inset-bottom)); box-shadow: 0 -6px 20px rgba(15,23,42,.06); }
  .mnav a { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 6px 4px; border-radius: 10px; color: var(--muted); font-size: .72rem; font-weight: 600; }
  .mnav a svg { width: 22px; height: 22px; }
  .mnav a.on { color: var(--cyan-d); background: #ecfeff; }
  .mnav a.out { color: #dc2626; }
}
@media (max-width: 380px) { .top .tag { display: none; } .stats { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<header class="top"><div class="top-in">
  <a href="<?php echo base_url('super_admin/index'); ?>"><img src="<?php echo base_url('assets/img/mikoposoft-logo.png'); ?>" alt="Mikoposoft"></a>
  <span class="tag">SUPER ADMIN</span>
  <nav>
    <a href="<?php echo base_url('super_admin/index'); ?>" class="<?php echo $view === 'super_admin/dashboard' ? 'on' : ''; ?>">Malipo ya huduma</a>
    <a href="<?php echo base_url('super_admin/new_company'); ?>">Sajili kampuni</a>
  </nav>
  <div class="me"><span><?php echo $e($data['super_email']); ?></span><a href="<?php echo base_url('welcome/super_logout'); ?>">Toka</a></div>
</div></header>
<main class="wrap">
  <?php if ($flash_ok): ?><div class="alert ok"><?php echo $e($flash_ok); ?></div><?php endif; ?>
  <?php if ($flash_err): ?><div class="alert err"><?php echo $e($flash_err); ?></div><?php endif; ?>
  <?php extract($data); include APPPATH . 'views/' . $view . '.php'; ?>
</main>
<nav class="mnav" aria-label="Menyu">
  <a href="<?php echo base_url('super_admin/index'); ?>" class="<?php echo $view !== 'super_admin/new_company' ? 'on' : ''; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>Malipo</a>
  <a href="<?php echo base_url('super_admin/new_company'); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h6"/></svg>Sajili kampuni</a>
  <a href="<?php echo base_url('welcome/super_logout'); ?>" class="out"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>Toka</a>
</nav>
<script>
document.querySelectorAll('table.stack').forEach(function (t) {
  var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
  t.querySelectorAll('tbody tr').forEach(function (tr) {
    Array.prototype.forEach.call(tr.children, function (td, i) { if (!td.hasAttribute('data-label')) td.setAttribute('data-label', heads[i] || ''); });
  });
});
function copyText(txt) {
  if (navigator.clipboard && window.isSecureContext) { return navigator.clipboard.writeText(txt); }
  return new Promise(function (ok, fail) {
    var ta = document.createElement('textarea'); ta.value = txt; ta.setAttribute('readonly', '');
    ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select();
    try { document.execCommand('copy') ? ok() : fail(); } catch (e) { fail(e); } finally { ta.remove(); }
  });
}
function flashCopied(b) {
  b.classList.add('done');
  if (!b.classList.contains('copy-ic')) { var o = b.getAttribute('data-label') || b.textContent; b.setAttribute('data-label', o); b.textContent = 'Imenakiliwa ✓'; }
  setTimeout(function () { b.classList.remove('done'); if (b.getAttribute('data-label')) b.textContent = b.getAttribute('data-label'); }, 1500);
}
document.addEventListener('click', function (ev) {
  var b = ev.target.closest('[data-copy],[data-copy-text]'); if (!b) return;
  var txt = b.getAttribute('data-copy-text');
  if (txt === null) { var t = document.getElementById(b.getAttribute('data-copy')); if (!t) return; txt = t.value !== undefined ? t.value : t.textContent; }
  copyText(txt).then(function () { flashCopied(b); }, function () { window.prompt('Nakili:', txt); });
});
document.querySelectorAll('form[data-confirm]').forEach(function (f) {
  f.addEventListener('submit', function (ev) { if (!confirm(f.getAttribute('data-confirm'))) ev.preventDefault(); });
});
</script>
</body>
</html>
