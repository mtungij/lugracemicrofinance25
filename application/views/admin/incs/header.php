<!doctype html>
<html lang="en">


<head>
<title>Mikoposoft | Admin panel</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<meta name="description" content="Lucid Bootstrap 4.1.1 Admin Template">
<meta name="author" content="WrapTheme, design by: ThemeMakker.com">

<link rel="icon" href="favicon.ico" type="image/x-icon">

<!-- PWA -->
<link rel="manifest" href="<?php echo base_url(); ?>manifest.json">
<meta name="theme-color" content="#1a73e8">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="loan-pocket">
<link rel="apple-touch-icon" href="<?php echo base_url(); ?>assets/img/logo.png">
<!-- End PWA -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- VENDOR CSS -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/font-awesome/css/font-awesome.min.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/chartist/css/chartist.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/toastr/toastr.min.css">

<!-- MAIN CSS -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/main.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/color_skins.css">


<!-- <p>table style</p> -->

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-datatable/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/sweetalert/sweetalert.css"/>

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-steps/jquery.steps.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/main.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap-multiselect/bootstrap-multiselect.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/parsleyjs/css/parsley.css">

<style>
    .select2-container .select2-selection--single{
    height:36px !important;
}
.select2-container--default .select2-selection--single{
         border: 2px solid #ccc !important; 
     border-radius: 10px !important; 

}

#mobilePaymentFields  {
    margin-top: 5px;
}


body {
        font-family: 'Poppins', sans-serif;
    }
    .card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 0 solid transparent;
    border-radius: .25rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), 0 2px 6px 0 rgb(206 206 238 / 54%);
}
.me-2 {
    margin-right: .5rem!important;
}

button:focus {
    outline: none;
    box-shadow: none;
}

</style>



 <style>
                        .c {
               text-transform: uppercase;
                 }
                
                </style>

<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/select2.min.css">
<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/croper.min.css">

</head>
<body class="theme-cyan">

<!-- PWA Install Banner -->
<div id="pwa-install-banner" style="display:none;position:fixed;bottom:0;left:0;right:0;z-index:9999;background:#1a73e8;color:#fff;padding:12px 20px;align-items:center;justify-content:space-between;box-shadow:0 -2px 8px rgba(0,0,0,0.2);">
    <div style="display:flex;align-items:center;gap:10px;">
        <img src="<?php echo base_url(); ?>assets/img/logo.png" style="width:36px;height:36px;border-radius:8px;object-fit:cover;">
        <div>
            <strong style="font-size:14px;">loan-pocket</strong>
            <div style="font-size:12px;opacity:.85;">Install app for quick access</div>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <button id="pwa-install-btn" style="background:#fff;color:#1a73e8;border:none;padding:6px 16px;border-radius:20px;font-weight:600;cursor:pointer;font-size:13px;">Install</button>
        <button id="pwa-dismiss-btn" style="background:transparent;color:#fff;border:1px solid rgba(255,255,255,0.5);padding:6px 12px;border-radius:20px;cursor:pointer;font-size:13px;">Later</button>
    </div>
</div>

<script>
// Register service worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('<?php echo base_url(); ?>sw.js')
            .catch(function (err) { console.warn('SW registration failed:', err); });
    });
}

// PWA install prompt
var deferredPrompt;
var banner = document.getElementById('pwa-install-banner');

window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    deferredPrompt = e;
    if (!sessionStorage.getItem('pwa-dismissed')) {
        banner.style.display = 'flex';
    }
});

document.getElementById('pwa-install-btn').addEventListener('click', function () {
    banner.style.display = 'none';
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then(function () { deferredPrompt = null; });
    }
});

document.getElementById('pwa-dismiss-btn').addEventListener('click', function () {
    banner.style.display = 'none';
    sessionStorage.setItem('pwa-dismissed', '1');
});
</script>
<script src="<?php echo base_url() ?>assets/js/cdn.min.js"></script>
<script src="<?php echo base_url() ?>assets/js/cdn2.min.js"></script>

<!-- Page Loader -->
<!-- <div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="<?php echo base_url() ?>assets/img/mikopo.png" width="300" height="100" alt="Lucid"></div>
        <p>Please wait...</p>        
    </div>
</div> -->
<!-- Overlay For Sidebars -->