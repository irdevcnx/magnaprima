<?php
session_start();

$entered_login_id = htmlspecialchars($_POST['login_id']);
$entered_login_password = htmlspecialchars($_POST['login_password']);

$login_password = "password";
$login_id = "magnaprima";

if(($entered_login_id == $login_id) && ($entered_login_password == $login_password)){
	
	echo "1";
	$_SESSION['userid'] = $login_id;
	//setcookie("userid", $login_id, time()+3600); 
}else{
	echo "2";
}
?>