<?php
require_once 'dbconn1.php';
$id = $_POST[id];

$sql_get_file = "select * from media_room where media_room_id = $id";
$result_get_file = mysql_query($sql_get_file);

if(mysql_num_rows($result_get_file)>=1){	
	
	
	
	$row_get_file = mysql_fetch_array($result_get_file);
	$myFile = "uploads/".$row_get_file['file_name'];
	unlink($myFile);
	
	$result = mysql_query("update media_room set file_name = '' where media_room_id = $id");
	//echo "update career set file_name = '' where career_id = $id";
	echo "1";
}else{
	echo "2";
}
?>