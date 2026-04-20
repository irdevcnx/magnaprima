<?php
session_start();

$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
//echo $filename;
if(($_SESSION['userid']=='' && $_SESSION['userid']==0)){
	echo "<script> location.replace('cms_login.php');</script>";
	exit;
}else{
	//echo $filename;
	if($filename == 'cms_login.php'){
		$URL="http://localhost/magnaprima/cms_link.php";
		header ("Location: $URL");
		exit; 
		
	}
	
}
?>