<?php

require_once 'dbconn1.php';

$arr = $_POST['arr'];
$type = $_POST['type'];

//print_r($arr);

foreach($arr as $k){
	if($type == 2){
		
		$sql_get_file = "select * from media_room where media_room_id = $k";
		$result_get_file = mysql_query($sql_get_file);
		//echo $sql_get_file;
		if(mysql_num_rows($result_get_file)>=1){

			
			$row_get_file = mysql_fetch_array($result_get_file);
			$myFile = "uploads/".$row_get_file['file_name'];
			unlink($myFile);
			
			$sql = "delete from media_room where media_room_id = $k";
			$result = mysql_query($sql);
			if($result){
				echo "1";
			}
		}elseif($type == 1){
			
		}
		
		
		
	}else{
		//$sql = "update from media_room where media_room_id = $k";
		//$result = mysql_query($sql);
	}
}


?>