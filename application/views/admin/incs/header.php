<!doctype html>
<html lang="en">


<head>
<title>Mikoposoft | Admin panel</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<meta name="description" content="Lucid Bootstrap 4.1.1 Admin Template">
<meta name="author" content="WrapTheme, design by: ThemeMakker.com">

<link rel="icon" href="<?php echo base_url(); ?>assets/img/pwa/icon-32.png" type="image/png">

<!-- PWA -->
<link rel="manifest" href="<?php echo base_url(); ?>manifest.json">
<meta name="theme-color" content="#0891b2">
<meta name="application-name" content="Mikoposoft">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Mikoposoft">
<link rel="apple-touch-icon" href="<?php echo base_url(); ?>assets/img/pwa/icon-180.png">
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

<!-- Modern theme (cyan, light/dark) -->
<script>
(function(){try{var t=localStorage.getItem('evamo-theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();
window.EVAMO_SW_URL = '<?php echo base_url(); ?>sw.js';
</script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/modern-theme.css?v=9">
<script src="<?php echo base_url(); ?>assets/js/modern-theme.js?v=4"></script>
</head>
<body class="theme-cyan">


<script src="<?php echo base_url() ?>assets/js/cdn2.min.js"></script>

<!-- Page Loader -->
<!-- <div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="<?php echo base_url() ?>assets/img/mikopo.png" width="300" height="100" alt="Lucid"></div>
        <p>Please wait...</p>        
    </div>
</div> -->
<!-- Overlay For Sidebars -->