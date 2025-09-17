<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
	<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?php echo base_url('assets/app/css/style.css');?>">
    
	<link rel="stylesheet" href="<?php echo base_url('assets/app/css/sweetalert2.min.css');?>">
    <link rel="manifest" href="<?php echo base_url('assets/app/__manifest.json');?>">
	<script src="<?php echo base_url('assets/app/js/jquery-3.6.0.min.js');?>"></script>
	<script src="<?php echo base_url('assets/app/js/sweetalert2.all.min.js');?>"></script>
</head>

<body class="<?php if(isset($bodybg)){ echo $bodybg;}?>">
<?= session('alert') ?>