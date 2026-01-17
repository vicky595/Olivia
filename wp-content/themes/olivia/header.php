<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Olivia Gardens</title>
<!-- Stylesheets -->
<link href="<?=get_template_directory_uri()?>/css/bootstrap.css" rel="stylesheet">
<?php 
	if(get_the_ID() == 765){
?>
		<link href="<?=get_template_directory_uri()?>/css2/style.css" rel="stylesheet">
<?php
	}else{
?>
		<link href="<?=get_template_directory_uri()?>/css/style.css" rel="stylesheet">
<?php
	}
?>
<link rel="shortcut icon" href="<?=get_template_directory_uri()?>/images/favicon.png" type="image/x-icon">
<link rel="icon" href="<?=get_template_directory_uri()?>/images/favicon.png" type="image/x-icon">
<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<link href="<?=get_template_directory_uri()?>/css/responsive.css" rel="stylesheet">
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]--> 

</head>
<body>
  <div class="page-wrapper"> 
    <?php 
    	if($wp_query->post->ID == 765){
        	get_template_part( 'includes/sections/landing/inc/header');
    	}else{
        	get_template_part( 'includes/header');
    	}
    ?>