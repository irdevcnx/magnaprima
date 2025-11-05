<?php
require_once 'dbconn1.php';

$arr = $_POST['arr'];
$type = $_POST['type'];

//print_r($arr);

foreach($arr as $k){
	if($type == 2){
		$sql = "delete from media_room where media_room_id = $k";
		$result = mysql_query($sql);
		echo $sql;
	}else{
		//$sql = "update from media_room where media_room_id = $k";
		//$result = mysql_query($sql);
	}
}


?>