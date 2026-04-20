
<link type="text/css" rel="Stylesheet"
href="http://ajax.microsoft.com/ajax/jquery.ui/1.8.6/themes/
smoothness/jquery-ui.css" />

<style type="text/css">
.ui-datepicker {
    background:#FAFAFA;
    border: 1px solid #555;
    color: #EEE;
}

</style>

<script type="text/javascript" src="
http://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js">
</script>
<script type="text/javascript" src="
http://ajax.microsoft.com/ajax/jquery.ui/1.8.6/jquery-ui.min.js">
</script>

<?php
require_once 'dbconn1.php';

$date = $_POST['date'];
$language = $_POST['language'];
$title = $_POST['title'];
$publisher = $_POST['publisher'];
$uploadedfile = $_FILES['uploadedfile']['name'];

if($date!='' && $language!='0' && $title!='' && $publisher!='' && $uploadedfile!=''){
	
	$sql = "INSERT INTO media_room (
			media_room_id ,
			date,
			language,
			title,
			publisher,
			file_name
			)
			VALUES (
			NULL , '".$date."', '".$language."', '".$title."', '".$publisher."', '".$uploadedfile."'
			)";
	$result = mysql_query($sql);
	
	//echo $sql;
	$id = mysql_insert_id();
	
	if($result){
		//echo "yes";
 		$file_name = explode(".", $uploadedfile);
		$file = $file_name[0].'_'.$id.'.'.$file_name[1];
		
		$target_path = "uploads/";
		$target_path = $target_path . $file; 
		//echo $target_path;
		if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
		
		   mysql_query("update media_room set file_name = '".$file."' where media_room_id = $id");
		   $error_msg = "Submit successfull&nbsp <a href='media-room-content.php'>Click here to enter media room</a>";
		   
		   $date = '';
		   $language = 0;
		   $title = '';
		   $publisher = '';
		   $_FILES['uploadedfile'] = array();
		   
		} else{
			
			mysql_query("delete from media_room where media_room_id = $id");
		    $error_msg = "There was an error uploading the file, please try again!";
		}
	}else{
		$error_msg = "Service is temporary unavailable. Please try again later.";
	}
	
}else{
	
	if($date=='' || $language=='0' || $title=='' || $publisher=='' || $uploadedfile==''){
		$error_msg = 'You must fill in all of the fields.';
	}else{
		$error_msg = '';
	}
}

$language_array = array("Select Language:","English","Bahasa Malaysia","Mandarin");

echo '<form enctype="multipart/form-data" action="media-room.php" method="POST">';
	echo "<table border='0' cellpadding='5'>";
		echo "<tr>";
			echo "<td>Date: </td>";
			echo "<td><input type='text' name='date' id='datepic' value='".$date."'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Language: </td>";
			echo "<td>";
				echo "<select name='language'>";
					for($i=0; $i< count($language_array); $i++){
						if($language == $i){
							$selected = "selected";		
						}else{
							$selected = '';
						}
						echo "<option value='".$i."' $selected>$language_array[$i] </option>";
					}	
				echo "</select>";
			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Title: </td>";
			echo "<td><input type='text' name='title' value='".$title."'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Publisher: </td>";
			echo "<td><input type='text' name='publisher' value='".$publisher."'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Upload file: </td>";
			echo '<input type="hidden" name="MAX_FILE_SIZE" value="100000" />';
			echo "<td><input name='uploadedfile' type='file'/></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td></td>";
			echo "<td><input type='submit' value='Submit'></input></td>";
		echo "</tr>"; 
		echo "<tr>";
			echo "<td colspan='2'>".$error_msg."</td>";
		echo "</tr>";       
	echo "</table>";
echo "</form>";
?>
<div id='result'></div>
<script>
$('#result').load('../header.php', function() {
	  alert('Load was performed.');
});
$(function () {
    $("#datepic").datepicker({
		minDate: '-15Y',
		maxDate: '+10Y',
		changeMonth: true,
		changeYear: true,
		dateFormat:	'yy-mm-dd'
	});
});

</script>
