<?php
$entered_login_id = $_POST['login_id'];
$entered_login_password = $_POST['login_password'];

$login_password = "123456";
$login_id = "chikyip";

if(($entered_login_id == $login_id) && ($entered_login_password == $login_password)){
	echo "1";
}else{
	echo "2";
}
?>