<?php
require_once 'dbconn1.php';

$arr = stripslashes($_POST['arr']);

$to_be_replace = array('"', "/");
$arr = str_replace($to_be_replace, "", $arr); 

$arr = explode(",", $arr);

$type = $_POST['type'];

//print_r($arr);

foreach($arr as $k){
	if($type == 2){
		
		$sql_get_file = "select * from career where career_id = $k";
		$result_get_file = mysql_query($sql_get_file);
		//echo $sql_get_file;
		if(mysql_num_rows($result_get_file)>=1){

			
			
			
			$sql = "delete from career where career_id = $k";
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