<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$err = $this->session->flashdata('mass');
$email = $this->session->flashdata('login_email');
?><!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Super Admin · Mikoposoft</title>
<link rel="icon" type="image/png" href="<?php echo base_url('assets/img/pwa/icon-32.png'); ?>">
<?php include APPPATH . 'views/super_admin/_pwa_head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; }
body { margin: 0; min-height: 100vh; font-family: 'Poppins', system-ui, sans-serif; color: #0f172a; display: flex; align-items: center; justify-content: center; padding: 24px 16px;
  background: linear-gradient(160deg, rgba(12,74,110,.78), rgba(8,145,178,.55)), url('<?php echo base_url('assets/img/login-bg.jpg'); ?>') center / cover fixed no-repeat; }
.card { width: 100%; max-width: 400px; background: #fff; border-radius: 20px; padding: 34px 30px; box-shadow: 0 24px 60px rgba(2,6,23,.35); }
.logo { text-align: center; margin-bottom: 14px; } .logo img { height: 34px; }
.tag { display: block; width: max-content; margin: 0 auto 18px; background: #ecfeff; color: #0e7490; border-radius: 999px; padding: 4px 12px; font-size: .75rem; font-weight: 700; letter-spacing: .06em; }
h1 { font-size: 1.35rem; font-weight: 800; margin: 0 0 20px; text-align: center; }
label { display: block; font-weight: 600; font-size: .86rem; margin: 0 0 7px; }
input { width: 100%; height: 50px; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 0 14px; font-size: 1rem; font-family: inherit; outline: none; margin-bottom: 16px; }
input:focus { border-color: #0891b2; box-shadow: 0 0 0 4px rgba(8,145,178,.15); }
button { width: 100%; height: 50px; border: 0; border-radius: 12px; background: #0891b2; color: #fff; font-weight: 700; font-size: 1rem; font-family: inherit; cursor: pointer; }
button:hover { background: #0e7490; }
.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 12px; padding: 11px 14px; font-size: .88rem; margin-bottom: 16px; }
</style>
</head>
<body>
<form class="card" method="post" action="<?php echo base_url('welcome/super_signin'); ?>">
  <div class="logo"><img src="<?php echo base_url('assets/img/mikoposoft-logo.png'); ?>" alt="Mikoposoft"></div>
  <span class="tag">SUPER ADMIN</span>
  <h1>Ingia kusimamia makampuni</h1>
  <?php if ($err): ?><div class="err"><?php echo $e($err); ?></div><?php endif; ?>
  <label for="email">Email</label>
  <input id="email" type="email" name="email" value="<?php echo $e($email); ?>" required autofocus>
  <label for="password">Nenosiri</label>
  <input id="password" type="password" name="password" required>
  <button type="submit">Ingia</button>
</form>
</body>
</html>
