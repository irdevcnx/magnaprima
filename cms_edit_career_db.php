<?php
session_start();

unset($_SESSION['arr']);

$arr = $_POST['arr'];

//$to_be_replace = array('"', "/");
$arr = preg_replace("/\"/","",$arr);
$arr = stripslashes($arr);
$pieces = explode(",", $arr);

$_SESSION['arr']=$pieces;

if(count($_SESSION['arr'])>=1){
	echo "1";
}else{
	echo "2";
}
?>