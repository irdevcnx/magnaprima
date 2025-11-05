
<?php
session_start();
include("header.php");
include("cms_redirect.php");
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
.error{
	color:red;
	margin-left:10px;
}
.yes{
	color:green;
	margin-left:10px;
}
.no{
	color:red;
	margin-left:10px;
}

.delete_file:hover{
	cursor:pointer;
}

</style>

<script type="text/javascript" src="
http://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js">
</script>
<script type="text/javascript" src="
http://ajax.microsoft.com/ajax/jquery.ui/1.8.6/jquery-ui.min.js">
</script>


<?php 

$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
$link_refresh=$filename.'?'.parse_url($url, PHP_URL_QUERY);

require_once 'dbconn1.php';
echo '<p class="title">EDIT MEDIA</p>';
$_SESSION['error'] = array();
$_SESSION['yes'] =  array();
$_SESSION['no'] =  array();

if($_POST['submit']){

	foreach($_SESSION['arr'] as $k){
		
		$date = 'date_'.$k;
		$date = htmlspecialchars($_POST[$date], ENT_QUOTES);

		$language = 'language_'.$k;
		$language = htmlspecialchars($_POST[$language], ENT_QUOTES);
		
		$title = 'title_'.$k;
		$title = htmlspecialchars($_POST[$title], ENT_QUOTES);
		
		$publisher = 'publisher_'.$k;
		$publisher =htmlspecialchars( $_POST[$publisher], ENT_QUOTES);
		
		$uploadedfile1 = 'uploadedfile_'.$k;
		
		$uploadedfile = $_FILES[$uploadedfile1]['name'];
		
		
		if($uploadedfile!=''){
			$MAX_FILE_SIZE = $_POST['MAX_FILE_SIZE'];
			$uploadedfile_size = $_FILES[$uploadedfile]['size'];
			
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
			$file = $k.'_'.$uploadedfile;
			
			$target_path = "uploads/";
			$target_path = $target_path . $file; 
			if($ok == 1){
				echo $uploadedfile_tmp_name;
				if(move_uploaded_file($_FILES[$uploadedfile1]['tmp_name'], $target_path)) {
					
				   $sql_unlink = 'select * from media_room where media_room_id = $k';
				   $result_unlink = mysql_query($sql_unlink);
				   $row_unlink = mysql_fetch_array($result_unlink);
				   
				   $myFile = "uploads/".$row_unlink['file_name'];
				   unlink($myFile);
				   
				   $result = mysql_query("update media_room set file_name = '".$file."' where media_room_id = $k");
				   if($result){
				   		array_push($_SESSION['yes'],'5_'.$k);
				   }else{
				   		unlink($target_path);
				   		array_push($_SESSION['no'],'5_'.$k);
				   }
				   	   
				} else{
				    array_push($_SESSION['error'],'51_'.$k);
				}
			}else{
			    array_push($_SESSION['error'],'52_'.$k);
			}	
		}
		
		//echo '<br/>'.$date;
		//echo '<br/>'.$language;
		//echo '<br/>'.$title;
		//echo '<br/>'.$publisher;
		//echo '<br/>'.$uploadedfile;
		//echo '<br/>=>'.$ok;
		
		if($date == ''){
			array_push($_SESSION['error'],'1_'.$k);
		}else{
			$chk_d = mysql_query("select * from media_room where date = '$date' and media_room_id =$k");
			if(mysql_num_rows($chk_d)==0){
				$result = mysql_query("UPDATE media_room SET date = '$date' WHERE media_room_id =$k");
				
				if($result){
					array_push($_SESSION['yes'], '1_'.$k);
				}else{
					array_push($_SESSION['no'],$k);
				}
			}
		}
		
		if($language=='0'){
			array_push($_SESSION['error'],'2_'.$k);
		}else{
			$chk_l = mysql_query("select * from media_room where language = '$language' and media_room_id =$k");
			if(mysql_num_rows($chk_l)==0){
				$result = mysql_query("UPDATE media_room SET language = '$language' WHERE media_room_id =$k");
				if($result){
					array_push($_SESSION['yes'],'2_'.$k);
				}else{
					array_push($_SESSION['no'],'2_'.$k);
				}
			}
		}
		
		if($title == ''){
			array_push($_SESSION['error'],'3_'.$k);
		}else{
			$chk_t = mysql_query("select * from media_room where title = '$title' and media_room_id =$k");
			if(mysql_num_rows($chk_t)==0){
				$result = mysql_query("UPDATE media_room SET title = '$title' WHERE media_room_id =$k");
				if($result){
					array_push($_SESSION['yes'],'3_'.$k);
				}else{
					array_push($_SESSION['no'],'3_'.$k);
				}
			}
		}
		
		if($publisher==''){
			array_push($_SESSION['error'],'4_'.$k);
		}else{
			$chk_p = mysql_query("select * from media_room where publisher = '$publisher' and media_room_id =$k");
			if(mysql_num_rows($chk_p)==0){
				$result = mysql_query("UPDATE media_room SET publisher = '$publisher' WHERE media_room_id =$k");
				if($result){
					array_push($_SESSION['yes'],'4_'.$k);
				}else{
					array_push($_SESSION['no'],'4_'.$k);
				}
			}
		}
	}
}

if(count($_SESSION['error'])>=1){
	//echo "<pre>";
	//print_r($_SESSION['error']);
}

$language_array = array("Select Language:","English","Bahasa Malaysia","Mandarin");

echo '<form enctype="multipart/form-data" action="'.$link_refresh.'" method="POST">';

foreach($_SESSION['arr'] as $k){
	$sql = "select * from media_room where media_room_id = $k";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
	$date = $row['date'];
	$language = $row['language'];
	$title = $row['title'];
	$publisher = $row['publisher'];
	$file_name = $row['file_name'];
	$org_file_name = end(explode('_',$file_name));
	
	echo "<table border='0' cellpadding='5' style='border-bottom:1px solid #A4A4A4; width:650px; background:#F2F2F2;'>";
		echo "<tr>";
			echo "<td width='100'>Date: </td>";
			echo "<td><input type='text' name='date_".$k."' class='datepic' value='".$date."'></input>";
				if(in_array('1_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please select a date.";
					echo "</span>";
				}else{
					if(in_array('1_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('1_'.$k, $_SESSION['no'])){
							echo "<span class='no'>";
								echo "Edit unsuccessful. Please try again later.";
							echo "</span>";
						}
					}
				}
			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Language: </td>";
			echo "<td>";
				echo "<select name='language_".$k."' style='width:153px;'>";
					for($i=0; $i< count($language_array); $i++){
						if($language == $i){
							$selected = "selected";		
						}else{
							$selected = '';
						}
						echo "<option value='".$i."' $selected>$language_array[$i] </option>";
					}	
				echo "</select>";
				
				if(in_array('2_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please select a languages.";
					echo "</span>";
				}else{
					if(in_array('2_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('2_'.$k, $_SESSION['no'])){
							echo "<span class='no'>";
								echo "Edit unsuccessful. Please try again later.";
							echo "</span>";
						}
					}
				}
				
			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Title: </td>";
			echo "<td><input type='text' name='title_".$k."' value='".$title."' style='width:350px;'></input>";
				
				if(in_array('3_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a title.";
					echo "</span>";
				}else{
					if(in_array('3_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('3_'.$k, $_SESSION['no'])){
							echo "<span class='no'>";
								echo "Edit unsuccessful. Please try again later.";
							echo "</span>";
						}
					}
				}

			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Publisher: </td>";
			echo "<td><input type='text' name='publisher_".$k."' value='".$publisher."' style='width:350px;'></input>";
				if(in_array('4_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a publisher.";
					echo "</span>";
				}else{
					if(in_array('4_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('4_'.$k, $_SESSION['no'])){
							echo "<span class='no'>";
								echo "Edit unsuccessful. Please try again later.";
							echo "</span>";
						}
					}
				}
			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Upload file: </td>";
			echo '<input type="hidden" name="MAX FILE SIZE" value="1000000000" />';
			echo "<td>";
			if($file_name!=''){
				echo "<a target='_blank' href='uploads/$file_name'/>".$org_file_name."</a> <span class='delete_file' style='color:red;' onClick='delete_file($k)'>[X]</span><br/>";
			}
			echo "<input name='uploadedfile_".$k."' type='file'/>";
				if(in_array('51_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. File size to large.";
					echo "</span>";
				}elseif(in_array('52_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Invalid file type!";
					echo "</span>";
				}elseif(in_array('5_'.$k, $_SESSION['yes'])){
					echo "<span class='yes'>";
						echo "Edit Successful.";
					echo "</span>";
				}elseif(in_array('5_'.$k, $_SESSION['no'])){
					echo "<span class='yes'>";
						echo "Edit unsuccessful. Please try again later.";
					echo "</span>";
				}
			echo "</td>";
		echo "</tr>";
	echo "</table><br/>";
}

echo "<table>";
	echo "<tr>";
			echo "<td></td>";
			echo "<td><input type='submit' name = 'submit' value='Edit'></input></td>";
	echo "</tr>"; 
	echo "<tr>";
		echo "<td colspan='2' style='text-align:center;'><span style='color:$error_msg_color;'>".$error_msg."</span></td>";
	echo "</tr>";  
echo "</table>";
echo "</form>";

include("footer.php");


unset($_SESSION['error']);
unset($_SESSION['yes']);
unset($_SESSION['no']);

?>

<script>

$(function () {
    $(".datepic").datepicker({
		minDate: '-15Y',
		maxDate: '+10Y',
		changeMonth: true,
		changeYear: true,
		dateFormat:	'yy-mm-dd'
	});
});

function delete_file (id){
	
	$.post('cms_delete_file_media.php', {id : id}, function(data) {
		//alert(data);
		if(data == 1){
			alert("Sucessful Deleted");
			window.location.replace("<?php echo $link_refresh;?>");
		}else{
			alert("Service is temporary unavailable.  Please try again later!");
		}
	});
	
}

</script>