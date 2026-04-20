<?php 
ini_set('display_errors',1);
error_reporting(E_ALL);

include("header.php");
include("cms_comman.php");
ini_set(max_execution_time,86400);

?>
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

<?php /*?>
<a href="download.php?filename=122_a.mp4" class="links">Download webinfopedia.com.docx</a>
<?php */?>
<?php



echo '<p class="title">ADD MEDIA</p>';



require_once 'dbconn1.php';

$sql='select * from media_room';
$result = mysql_query($sql);

$date = htmlspecialchars($_POST['date'], ENT_QUOTES);
$language = htmlspecialchars($_POST['language'], ENT_QUOTES);
$title = htmlspecialchars($_POST['title'], ENT_QUOTES);
$publisher = htmlspecialchars($_POST['publisher'], ENT_QUOTES);
$uploadedfile = $_FILES['uploadedfile']['name'];
$MAX_FILE_SIZE = $_POST['MAX_FILE_SIZE'];
$uploadedfile_size = $_FILES['uploadedfile']['size'];
//echo $_FILES['uploadedfile'] ['error'];
include("supporting_filetype.php");

$extension = pathinfo($uploadedfile);
$extension = $extension[extension];
$extension = strtolower($extension);

$allowed_paths = explode(", ", $allowed_ext);
for($i = 0; $i < count($allowed_paths); $i++) {
	if ($allowed_paths[$i] == "$extension") {
		$ok = "1";
		break;
	}else{
		$ok = "2";
	}
}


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
		if($uploadedfile!=''){
			//echo "yes";
	 		//$file_name = explode(".", $uploadedfile);
			//$file = $file_name[0].'_'.$id.'.'.$file_name[1];
			$file = $id.'_'.$uploadedfile;
			
			$target_path = "uploads/";
			$target_path = $target_path . $file; 
			//echo $target_path;
			if($ok == 1){
				if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
				
				   mysql_query("update media_room set file_name = '".$file."' where media_room_id = $id");
				   $error_msg = "Submit successfull&nbsp <a href='cms_media-room-content.php'>Click</a> here to enter media room.";
				   $error_msg_color = "black";
				   
				   $date = '';
				   $language = 0;
				   $title = '';
				   $publisher = '';
				   $_FILES['uploadedfile'] = array();
				   
				} else{
					
					mysql_query("delete from media_room where media_room_id = $id");
				    $error_msg = "There was an error uploading the file, please try again!";
				    $error_msg_color = "red";
				}
			}else{
				mysql_query("delete from media_room where media_room_id = $id");
			    $error_msg = "Invalid file type!";
			    $error_msg_color = "red";
			}
		}else{
			$error_msg = "Submit successfull&nbsp <a href='cms_media-room-content.php'>Click</a> here to enter media room.";
		    $error_msg_color = "black";
		}
	}else{
		$error_msg = "Service is temporary unavailable. Please try again later.";
		$error_msg_color = "red";
	}
	
}else{
	
	if($date == '' && $language == 0 && $title =='' && $publisher=='' && $uploadedfile==''){
		$error_msg = 'Please field in all the fields.';
	}else{
	
		if($date==''){
			 $error_msg = 'Please enter a date.';
			 $error_msg_color = "red";
		}elseif($language == '0'){
			 $error_msg = 'Please select a languages.';
			 $error_msg_color = "red";
		}elseif($title == ''){
			 $error_msg = 'Please enter a title.';
			 $error_msg_color = "red";
		}elseif($publisher == ''){
			 $error_msg = 'Please enter a publisher.';
			 $error_msg_color = "red";
		}elseif($uploadedfile == ''){
			 $error_msg = 'Please select a file.';
			 $error_msg_color = "red";
		}else{
			$error_msg = '';
		}
		
	}
		
	
}

$language_array = array("Select Language:","English","Bahasa Malaysia","Mandarin");

echo '<form enctype="multipart/form-data" action="cms_media-room.php" method="POST">';
	echo "<table border='0' cellpadding='5'>";
		echo "<tr>";
			echo "<td >Date: </td>";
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
			echo "<td><input type='text' name='title' value='".$title."' style='width:350px;'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Publisher: </td>";
			echo "<td><input type='text' name='publisher' value='".$publisher."' style='width:350px;'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Upload file: </td>";
			echo '<input type="hidden" name="MAX FILE SIZE" value="1000000000" />';
			echo "<td><input name='uploadedfile' type='file'/></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td></td>";
			echo "<td><input type='submit' value='Submit'></input></td>";
		echo "</tr>"; 
		echo "<tr>";
			echo "<td colspan='2' style='text-align:center;'><span style='color:$error_msg_color;'>".$error_msg."</span></td>";
		echo "</tr>";       
	echo "</table>";
echo "</form>";
?>
<script>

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
<?php include("footer.php");?>