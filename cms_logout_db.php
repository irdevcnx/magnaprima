<?php
session_start();
if($_POST['userid']){
	$login_id = $_POST['userid'];
	//setcookie("userid", $login_id, time()-3600); 
	unset($_SESSION['userid']);
	echo "1";
}
?>