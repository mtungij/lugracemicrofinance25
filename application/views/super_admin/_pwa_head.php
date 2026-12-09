<?php
// Super admin as its own installable app (manifest-super.json: opens welcome/super).
// Included inside <head> of the super admin pages.
?>
<link rel="manifest" href="<?php echo base_url('manifest-super.json'); ?>">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Mikoposoft SA">
<link rel="apple-touch-icon" href="<?php echo base_url('assets/img/pwa/icon-180.png'); ?>">
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () { navigator.serviceWorker.register(<?php echo json_encode(base_url('sw.js')); ?>).catch(function () {}); });
}
</script>
