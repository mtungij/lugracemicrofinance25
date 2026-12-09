<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$err = $this->session->flashdata('mass');
?><!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="referrer" content="no-referrer">
<title>Uthibitisho · Super Admin · Mikoposoft</title>
<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/pwa/icon-32.png'); ?>">
<?php include APPPATH . 'views/super_admin/_pwa_head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; }
body { margin: 0; min-height: 100vh; font-family: 'Poppins', system-ui, sans-serif; color: #0f172a; display: flex; align-items: center; justify-content: center; padding: 24px 16px;
  background: linear-gradient(160deg, rgba(12,74,110,.78), rgba(8,145,178,.55)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover fixed no-repeat; }
.card { width: 100%; max-width: <?php echo $mode === 'verify' ? 400 : 480; ?>px; background: #fff; border-radius: 20px; padding: 32px 28px; box-shadow: 0 24px 60px rgba(2,6,23,.35); }
.logo { text-align: center; margin-bottom: 12px; } .logo img { height: 32px; }
.tag { display: block; width: max-content; margin: 0 auto 14px; background: #ecfeff; color: #0e7490; border-radius: 999px; padding: 4px 12px; font-size: .75rem; font-weight: 700; letter-spacing: .06em; }
h1 { font-size: 1.3rem; font-weight: 800; margin: 0 0 6px; text-align: center; }
.sub { color: #64748b; text-align: center; font-size: .88rem; line-height: 1.6; margin: 0 0 18px; }
.steps { list-style: none; padding: 0; margin: 0 0 16px; counter-reset: s; }
.steps li { counter-increment: s; display: flex; gap: 12px; font-size: .88rem; line-height: 1.5; margin-bottom: 10px; }
.steps li::before { content: counter(s); flex: 0 0 26px; height: 26px; border-radius: 8px; background: #ecfeff; color: #0e7490; font-weight: 700; display: flex; align-items: center; justify-content: center; }
.qr { display: flex; justify-content: center; margin: 4px 0 12px; }
.qr > div { padding: 10px; border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; line-height: 0; }
.secret { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 10px 12px; text-align: center; margin-bottom: 18px; }
.secret small { display: block; color: #64748b; font-size: .76rem; margin-bottom: 4px; }
.mono { font-family: ui-monospace, Menlo, Consolas, monospace; font-weight: 700; letter-spacing: .08em; word-break: break-all; }
label { display: block; font-weight: 600; font-size: .86rem; margin: 0 0 7px; }
input { width: 100%; height: 54px; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 0 14px; font-size: 1.5rem; letter-spacing: .4em; text-align: center; font-family: ui-monospace, Menlo, Consolas, monospace; outline: none; margin-bottom: 14px; }
input.rec { font-size: 1.1rem; letter-spacing: .15em; text-transform: uppercase; }
input:focus { border-color: #0891b2; box-shadow: 0 0 0 4px rgba(8,145,178,.15); }
.btn { width: 100%; height: 50px; border: 0; border-radius: 12px; background: #0891b2; color: #fff; font-weight: 700; font-size: 1rem; font-family: inherit; cursor: pointer; display: flex; align-items: center; justify-content: center; text-decoration: none; }
.btn:hover { background: #0e7490; }
.btn.ghost { background: #fff; color: #334155; border: 1px solid #e2e8f0; height: 42px; font-size: .88rem; font-weight: 600; margin-top: 10px; }
.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 12px; padding: 11px 14px; font-size: .88rem; margin-bottom: 16px; }
.warn { background: #fffbeb; color: #92400e; border: 1px solid #fcd34d; border-radius: 12px; padding: 11px 14px; font-size: .85rem; line-height: 1.55; margin-bottom: 14px; }
.codes { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px; }
.codes span { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 9px; text-align: center; }
.links { text-align: center; margin-top: 16px; font-size: .84rem; }
.links a, .links button { color: #0891b2; font-weight: 600; text-decoration: none; background: none; border: 0; cursor: pointer; font-family: inherit; font-size: inherit; }
.timer { height: 4px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: -6px 0 14px; } .timer i { display: block; height: 100%; background: #0891b2; }
</style>
</head>
<body>
<div class="card">
  <div class="logo"><img src="<?php echo base_url('assets/img/mikoposoft-logo.png'); ?>" alt="Mikoposoft"></div>
  <span class="tag">SUPER ADMIN</span>

<?php if ($mode === 'setup'): ?>
  <h1>Weka authenticator</h1>
  <p class="sub">Hii ni mara yako ya kwanza. Kuanzia sasa utahitaji nenosiri pamoja na code kutoka kwenye simu yako.</p>
  <?php if ($err): ?><div class="err"><?php echo $e($err); ?></div><?php endif; ?>
  <ol class="steps">
    <li><span>Pakua app ya authenticator kwenye simu: <b>Google Authenticator</b>, <b>Microsoft Authenticator</b> au <b>Authy</b>.</span></li>
    <li><span>Kwenye app bonyeza <b>+</b> kisha <b>Scan QR code</b> na uscan picha hii.</span></li>
  </ol>
  <div class="qr"><div id="qr"></div></div>
  <div class="secret"><small>Huwezi kuscan? Weka ufunguo huu kwa mkono (aina: Time based)</small>
    <span class="mono" id="secret"><?php echo $e(trim(chunk_split($secret, 4, ' '))); ?></span></div>
  <ol class="steps" start="3" style="counter-reset: s 2">
    <li><span>Weka code ya tarakimu 6 inayoonekana kwenye app kuthibitisha.</span></li>
  </ol>
  <form method="post" action="<?php echo base_url('welcome/super_2fa'); ?>" autocomplete="off">
    <input type="hidden" name="token" value="<?php echo $e($token); ?>">
    <input name="code" inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7" placeholder="000000" required autofocus autocomplete="one-time-code">
    <button class="btn" type="submit">Thibitisha na uingie</button>
  </form>
  <script src="<?php echo base_url('assets/js/vendor/qrcode-generator-2.0.4.js'); ?>"></script>
  <script>
  (function () {
    var q = qrcode(0, 'M'); q.addData(<?php echo json_encode($uri); ?>); q.make();
    document.getElementById('qr').innerHTML = q.createSvgTag({ cellSize: 5, margin: 2, scalable: false });
  })();
  </script>

<?php elseif ($mode === 'verify'): ?>
  <h1>Weka code ya authenticator</h1>
  <p class="sub">Fungua app ya authenticator kwenye simu yako na uweke code ya <b>Mikoposoft</b> (<?php echo $e($email); ?>).</p>
  <?php if ($err): ?><div class="err"><?php echo $e($err); ?></div><?php endif; ?>
  <form method="post" action="<?php echo base_url('welcome/super_2fa'); ?>" autocomplete="off" id="f">
    <input type="hidden" name="token" value="<?php echo $e($token); ?>">
    <input name="code" id="code" inputmode="numeric" maxlength="7" placeholder="000000" required autofocus autocomplete="one-time-code">
    <div class="timer"><i id="bar"></i></div>
    <button class="btn" type="submit">Ingia</button>
  </form>
  <div class="links">
    <button type="button" id="useRec">Nimepoteza simu: tumia recovery code</button>
    <?php if ($recovery_left < 3): ?><div style="color:#b45309;margin-top:6px">Recovery codes zimebaki <?php echo (int) $recovery_left; ?>.</div><?php endif; ?>
    <div style="margin-top:8px"><a href="<?php echo base_url('welcome/super_logout'); ?>">← Rudi mwanzo</a></div>
  </div>
  <script>
  (function () {
    var bar = document.getElementById('bar');
    function tick() { var s = 30 - (Math.floor(Date.now() / 1000) % 30); bar.style.width = (s / 30 * 100) + '%'; }
    tick(); setInterval(tick, 1000);
    var c = document.getElementById('code');
    c.addEventListener('input', function () { if (!c.classList.contains('rec') && /^\d{6}$/.test(c.value.replace(/\s/g, ''))) document.getElementById('f').submit(); });
    document.getElementById('useRec').addEventListener('click', function () {
      c.classList.add('rec'); c.removeAttribute('inputmode'); c.maxLength = 11; c.placeholder = 'XXXXX-XXXXX'; c.value = ''; c.focus();
      this.parentNode.removeChild(this);
    });
  })();
  </script>

<?php else: ?>
  <h1>Hifadhi recovery codes</h1>
  <p class="sub">Authenticator imewekwa. Ukipoteza simu, utaingia kwa moja ya code hizi. Kila code inatumika mara moja tu.</p>
  <div class="warn"><b>Code hizi zinaonyeshwa mara hii moja tu.</b> Ziandike au zipakue sasa, kisha uzihifadhi mahali salama, si kwenye simu ile ile.</div>
  <div class="codes" id="codes"><?php foreach ($codes as $c): ?><span class="mono"><?php echo $e($c); ?></span><?php endforeach; ?></div>
  <button type="button" class="btn ghost" id="dl">Pakua kama faili (.txt)</button>
  <button type="button" class="btn ghost" id="cp">Nakili</button>
  <a class="btn" style="margin-top:14px" href="<?php echo base_url('super_admin/index'); ?>">Nimezihifadhi, endelea</a>
  <script>
  (function () {
    var txt = 'Mikoposoft super admin recovery codes\n' + <?php echo json_encode((string) $email); ?> + '\n' + new Date().toLocaleString() + '\n\n' + <?php echo json_encode(implode("\n", $codes)); ?> + '\n';
    document.getElementById('dl').onclick = function () {
      var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([txt], { type: 'text/plain' }));
      a.download = 'mikoposoft-recovery-codes.txt'; document.body.appendChild(a); a.click(); a.remove();
    };
    document.getElementById('cp').onclick = function () { var b = this; navigator.clipboard && navigator.clipboard.writeText(txt).then(function () { b.textContent = 'Imenakiliwa ✓'; }); };
  })();
  </script>
<?php endif; ?>
</div>
</body>
</html>
