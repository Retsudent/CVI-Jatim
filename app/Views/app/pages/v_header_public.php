<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
	<title><?= $title;?></title>
    <meta name="description" content="E-Pasar Kota Pekalongan">
    <meta name="keywords" content="E-Pasar Kota Pekalongan" />
	<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/app/img/favicon.png');?>" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url('assets/app/img/icon/192x192.png');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/app/css/style.css');?>">
    
	<link rel="stylesheet" href="<?php echo base_url('assets/app/css/sweetalert2.min.css');?>">
    <link rel="manifest" href="<?php echo base_url('assets/app/__manifest.json');?>">
	<script src="<?php echo base_url('assets/app/js/jquery-3.6.0.min.js');?>"></script>
	<!--
	<script src="<?php echo base_url('assets/app/js/sweetalert2.all.min.js');?>"></script>
	-->
	<script src="<?= base_url('assets/bo/js/vendor/notifications/sweet_alert.min.js')?>"></script>
	<script src="https://www.google.com/recaptcha/api.js"></script>
</head>

<body class="<?php if(isset($bodybg)){ echo $bodybg;}?>">
<?= session('alert') ?>
    <!-- loader -->
    <div id="loader">
        <img src="<?php echo base_url('assets/app/img/logo-icon.png');?>" alt="icon" class="loading-icon">
    </div>
    <!-- * loader -->