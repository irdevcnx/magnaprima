

<?php

include("header.php");


//include("cms_redirect.php");

//include("cms_comman.php");

$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
$link_refresh=$filename.'?'.parse_url($url, PHP_URL_QUERY);

function is_odd( $int )
{
  return( $int & 1 );
}
?>



<style>
    p, body{color: #ffffff;
    font-family: 'Open Sans', sans-serif;
  font-size: 12px;
    }
    
    a{
    cursor: pointer !important;
    color: white;
    text-decoration: none;
    font-size: 12px;
    }
    
    a:hover{
        color: #93bb49 !important;
    }
    ::-webkit-scrollbar {
  width: 6px;
	background-color: #F5F5F5;
}
 
    /* Track */
::-webkit-scrollbar-track {
  -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	background-color: #F5F5F5;
}
 
/* Handle */
::-webkit-scrollbar-thumb {
    background-color: #4d7499;
}

</style>

<?php
//echo '<p class="title">ADD CAREER</p>';



require_once 'dbconn_write.php';

$sql='select * from career';
$result = mysql_query($sql);

$title = htmlspecialchars($_POST['title'], ENT_QUOTES);
$location = htmlspecialchars($_POST['location'], ENT_QUOTES);
$requirement = htmlspecialchars($_POST['requirement'], ENT_QUOTES);
$responsibility = htmlspecialchars($_POST['responsibility'], ENT_QUOTES);
$remark = htmlspecialchars($_POST['remark'], ENT_QUOTES);
$status = htmlspecialchars($_POST['status'], ENT_QUOTES);

//$uploadedfile = $_FILES['uploadedfile']['name'];
$uploadedfilename = trim($_FILES['uploadedfile']['name']);
$uploadedfile = sanitizeFilename($uploadedfilename);
$MAX_FILE_SIZE = $_POST['MAX_FILE_SIZE'];
$uploadedfile_size = $_FILES['uploadedfile']['size'];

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

if($title!='' && $location!='' && $requirement!='' && $responsibility!='' && $status!='0' ){
	
	$sql = "INSERT INTO career (
			career_id,
			title ,
			location,
			requirement,
			responsibility,
			remark,
			file_name,
			status
			)
			VALUES (
			NULL , '".$title."', '".$location."', '".$requirement."', '".$responsibility."','".$remark."', '".$uploadedfile."', '".$status."'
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
			
			$target_path = "uploads/career/";
			$target_path = $target_path . $file; 
			//echo $target_path;
			if($ok == 1){
				if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
				
				   mysql_query("update career set file_name = '".$file."' where career_id = $id");
				   $error_msg = "Career added. Career page will open in new tab, kindly enable your popup blocker.";
					$locationchange = "career.php";
				   $error_msg_color = "black";
				   
				   $title = '';
				   $location = '';
				   $requirement = '';
				   $responsibility = '';
				   $remark = '';
				   $status ='0';
				   $_FILES['uploadedfile'] = array();
				   
				} else{
					
					mysql_query("delete from career where career_id = $id");
				    $error_msg = "There was an error uploading the file, please try again!";
				    $error_msg_color = "red";
				}
			}else{
				mysql_query("delete from career where career_id = $id");
			    $error_msg = "Invalid file type!";
			    $error_msg_color = "red";
			}
		}else{
			$error_msg = "Career added. Career page will open in new tab, kindly enable your popup blocker.";
			$locationchange = "career.php";
		    $error_msg_color = "white";
		}
	}else{
		$error_msg = "Service is temporary unavailable. Please try again later.";
		$error_msg_color = "red";
	}
	
}else{
	if($title=='' && $location=='' && $requirement=='' && $responsibility=='' && $status=='0'){
		$error_msg = 'Please field in all the fields.';
	}else{
	
		if($title==''){
			 $error_msg = 'Please enter a title.';
			 $error_msg_color = "red";
		}elseif($location == ''){
			 $error_msg = 'Please enter a location.';
			 $error_msg_color = "red";
		}elseif($requirement == ''){
			 $error_msg = 'Please enter a requirement.';
			 $error_msg_color = "red";
		}elseif($responsibility == ''){
			 $error_msg = 'Please enter a responsibility.';
			 $error_msg_color = "red";	 
		}elseif($status == '0'){
			 $error_msg = 'Please select a status.';
			 $error_msg_color = "red";	 
		}else{
			$error_msg = '';
		}
		
	}
		
}

$status_array = array("Select Status:","Available","Taken");

echo '<form enctype="multipart/form-data" action="cms_career-room_iframe.php" method="POST">';
	echo "<table border='0' cellpadding='5' width='100%'>";
		echo "<tr>";
			echo "<td width='100px'>Title: </td>";
			echo "<td><input type='text' name='title' value='".$title."' style='width: 100%;'></input></td>";
		echo "</tr>";
		
		echo "<tr>";
			echo "<td>Location: </td>";
			echo "<td><input type='text' name='location' value='".$location."' style='width: 100%;'></input></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Requirement: </td>";
			echo "<td><textarea name='requirement' style='width: 100%;height:150px;'>".$requirement."</textarea></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Responsibility: </td>";
			echo "<td><textarea name='responsibility' style='width: 100%;height:150px;'>".$responsibility."</textarea></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Remark: </td>";
			echo "<td><textarea name='remark' style='width: 100%;height:150px;'>".$remark."</textarea></td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Upload file: </td>";
			echo '<input type="hidden" name="MAX FILE SIZE" value="1000000000" />';
			echo "<td><input name='uploadedfile' type='file'/></td>";
		echo "</tr>";
		
		echo "<tr>";
			echo "<td>Status: </td>";
			echo "<td>";
				echo "<select name='status' style='width: 100%;'>";
					for($i=0; $i< count($status_array); $i++){
						if($status == $i){
							$selected = "selected";		
						}else{
							$selected = '';
						}
						echo "<option value='".$i."' $selected>$status_array[$i] </option>";
					}	
				echo "</select>";
			echo "</td>";
		echo "</tr>";
		
		echo "<tr>";
			echo "<td></td>";
			echo "<td><input type='submit' value='Submit' name='submit'></input></td>";
		echo "</tr>";
		if(isset($_POST['submit'])){
		echo "<script type='text/javascript'>alert('$error_msg');";
		if ($locationchange == ""){
			echo "";
		}else{
			echo "window.open('$locationchange', '_blank');";
		}
		echo "</script>";
		}
	echo "</table>";
echo "</form>";
?>

<script type="text/javascript" src="js/iframeResizer.contentWindow.min.js"></script> 		