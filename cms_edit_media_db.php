<?php
session_start();

unset($_SESSION['arr']);
$_SESSION['arr']=$_POST['arr'];

if(count($_SESSION['arr'])>=1){
	echo "1";
}else{
	echo "2";
}
?>