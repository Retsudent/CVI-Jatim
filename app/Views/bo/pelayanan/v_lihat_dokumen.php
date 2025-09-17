<head>
	<title><?php echo $title;?></title>
	<link href="<?php echo base_url('assets/bo/css/bootstrap.min.css');?>" rel="stylesheet" type="text/css">
</head>

<object data="<?php echo site_url('pelayanan/filedokumen?id='.$id.'&doc='.$doc);?>" type="application/pdf" width="100%" height="500px">
	<p>Unable to display PDF file. <a href="<?php echo site_url('pelayanan/filedokumen?id='.$id.'&doc='.$doc);?>">Download</a> instead.</p>
</object>