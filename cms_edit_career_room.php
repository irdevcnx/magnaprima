
<?php

session_start();
include("header.php");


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

.name{
font-size: 24px;
    margin: 5px 5px 2px 5px;
    background: transparent;
    color: #ffffff;
}

</style>

<script type="text/javascript" src="
http://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js">
</script>
<script type="text/javascript" src="
http://ajax.microsoft.com/ajax/jquery.ui/1.8.6/jquery-ui.min.js">
</script>

		<a href="cms_career_iframe.php"><< Back to career list</a><br/>	
		<span class='name'>Edit Career</span>
				<?php 
				echo "<div style='background:none;float:left;width:100%; margin:auto; overflow-y:auto; height:670px;'>";
$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
$link_refresh=$filename.'?'.parse_url($url, PHP_URL_QUERY);

require_once 'dbconn1.php';
//echo '<p class="title">EDIT CAREER</p>';
$_SESSION['error'] = array();
$_SESSION['yes'] =  array();
$_SESSION['no'] =  array();

if($_POST['submit']){

	foreach($_SESSION['arr'] as $k){
		
		$title = 'title_'.$k;
		$title = htmlspecialchars($_POST[$title], ENT_QUOTES);

		$location = 'location_'.$k;
		$location = htmlspecialchars($_POST[$location], ENT_QUOTES);
		
		$requirement = 'requirement_'.$k;
		$requirement = htmlspecialchars($_POST[$requirement], ENT_QUOTES);
		
		$responsibility = 'responsibility_'.$k;
		$responsibility =htmlspecialchars( $_POST[$responsibility], ENT_QUOTES);
		
		$remark = 'remark_'.$k;
		$remark =htmlspecialchars( $_POST[$remark], ENT_QUOTES);
		
		$uploadedfile1 = 'uploadedfile_'.$k;
		
		//$uploadedfile = $_FILES[$uploadedfile1]['name'];
		$uploadedfilename = trim($_FILES[$uploadedfile1]['name']);
		$uploadedfile = sanitizeFilename($uploadedfilename);
		
		$status = 'status_'.$k;
		$status =htmlspecialchars( $_POST[$status], ENT_QUOTES);
		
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
			
			$target_path = "uploads/career/";
			$target_path = $target_path . $file; 
			if($ok == 1){
				echo $uploadedfile_tmp_name;
				if(move_uploaded_file($_FILES[$uploadedfile1]['tmp_name'], $target_path)) {
					
				   $sql_unlink = 'select * from career where career_id = $k';
				   $result_unlink = mysql_query($sql_unlink);
				   $row_unlink = mysql_fetch_array($result_unlink);
				   
				   $myFile = "uploads/career/".$row_unlink['file_name'];
				   unlink($myFile);
				   
				   $result = mysql_query("update career set file_name = '".$file."' where career_id = $k");
				   if($result){
				   		array_push($_SESSION['yes'],'6_'.$k);
				   }else{
				   		unlink($target_path);
				   		array_push($_SESSION['no'],'6_'.$k);
				   }
				   	   
				} else{
				    array_push($_SESSION['error'],'61_'.$k);
				}
			}else{
			    array_push($_SESSION['error'],'62_'.$k);
			}	
		}
		
		//echo '<br/>'.$date;
		//echo '<br/>'.$language;
		//echo '<br/>'.$title;
		//echo '<br/>'.$publisher;
		//echo '<br/>'.$uploadedfile;
		//echo '<br/>=>'.$ok;
		
		if($title == ''){
			array_push($_SESSION['error'],'1_'.$k);
		}else{
			$chk_tit = mysql_query("select * from career where title = '$title' and career_id =$k");
			if(mysql_num_rows($chk_tit)==0){
				$result = mysql_query("UPDATE career SET title = '$title' WHERE career_id =$k");
				
				if($result){
					array_push($_SESSION['yes'], '1_'.$k);
				}else{
					array_push($_SESSION['no'],$k);
				}
			}
		}
		
		if($location==''){
			array_push($_SESSION['error'],'2_'.$k);
		}else{
			$chk_loc = mysql_query("select * from career where location = '$location' and career_id =$k");
			if(mysql_num_rows($chk_loc)==0){
				$result = mysql_query("UPDATE career SET location = '$location' WHERE career_id =$k");
				if($result){
					array_push($_SESSION['yes'],'2_'.$k);
				}else{
					array_push($_SESSION['no'],'2_'.$k);
				}
			}
		}
		
		if($requirement == ''){
			array_push($_SESSION['error'],'3_'.$k);
		}else{
			$chk_req = mysql_query("select * from career where requirement = '$requirement' and career_id =$k");
			if(mysql_num_rows($chk_req)==0){
				$result = mysql_query("UPDATE career SET requirement = '$requirement' WHERE career_id =$k");
				if($result){
					array_push($_SESSION['yes'],'3_'.$k);
				}else{
					array_push($_SESSION['no'],'3_'.$k);
				}
			}
		}
		
		if($responsibility==''){
			array_push($_SESSION['error'],'4_'.$k);
		}else{
			$chk_res = mysql_query("select * from career where responsibility = '$responsibility' and career_id =$k");
			if(mysql_num_rows($chk_res)==0){
				$result = mysql_query("UPDATE career SET responsibility = '$responsibility' WHERE career_id =$k");
				if($result){
					array_push($_SESSION['yes'],'4_'.$k);
				}else{
					array_push($_SESSION['no'],'4_'.$k);
				}
			}
		}
		
		//if($remark==''){
			//array_push($_SESSION['error'],'5_'.$k);
		//}else{
			$chk_rem = mysql_query("select * from career where remark = '$remark' and career_id =$k");
			if(mysql_num_rows($chk_rem)==0){
				$result = mysql_query("UPDATE career SET remark = '$remark' WHERE career_id =$k");
				if($result){
					array_push($_SESSION['yes'],'5_'.$k);
				}else{
					array_push($_SESSION['no'],'5_'.$k);
				}
			}
		//}
		if($status=='0'){
			array_push($_SESSION['error'],'7_'.$k);
		}else{
			$chk_sta = mysql_query("select * from career where status = '$status' and career_id =$k");
			if(mysql_num_rows($chk_sta)==0){
				$result = mysql_query("UPDATE career SET status = '$status' WHERE career_id =$k");
				if($result){
					array_push($_SESSION['yes'],'7_'.$k);
				}else{
					array_push($_SESSION['no'],'7_'.$k);
				}
			}
		}
	}
}

if(count($_SESSION['error'])>=1){
	//echo "<pre>";
	//print_r($_SESSION['error']);
}

$status_array = array("Select Status:","Available","Taken");

echo '<form enctype="multipart/form-data" action="'.$link_refresh.'" method="POST">';

//echo "<pre>"; 
//print_r($_SESSION['arr']);
//echo count($_SESSION['arr']);

foreach($_SESSION['arr'] as $k){
	$sql = "select * from career where career_id = $k";
	//echo $sql;
	
	$result = mysql_query($sql);
	//echo "<br/>".mysql_num_rows($result);
	$row = mysql_fetch_array($result);
	$title = $row['title'];
	$location = $row['location'];
	$requirement = $row['requirement'];
	$responsibility = $row['responsibility'];
	$remark = $row['remark'];
	$file_name = $row['file_name'];
	$org_file_name = end(explode('_',$file_name));
	$status = $row['status'];
	
	echo "<table border='0' cellpadding='5' style='width:100%;'>";
		echo "<tr>";
			echo "<td width='100'>Title: </td>";
			echo "<td><input type='text' name='title_".$k."' value='".$title."' style='width:100%;'></input>";
				if(in_array('1_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a title.";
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
			echo "<td>Location: </td>";
			echo "<td><input type='text' name='location_".$k."' value='".$location."' style='width:100%;'></input>";
				
				if(in_array('2_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a location.";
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
			echo "<td>Requirement: </td>";
			echo "<td><textarea name='requirement_".$k."' style='width:100%;height:150px;'>".$requirement."</textarea>";
				if(in_array('3_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a requirement.";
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
			echo "<td>Responsibility: </td>";
			echo "<td><textarea name='responsibility_".$k."' style='width:100%;height:150px;'>".$responsibility."</textarea>";
				if(in_array('4_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a responsibility.";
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
			echo "<td>Remark: </td>";
			echo "<td><textarea name='remark_".$k."' style='width:100%;height: 150px;'>".$remark."</textarea>";
				if(in_array('5_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please enter a remark.";
					echo "</span>";
				}else{
					if(in_array('5_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('5_'.$k, $_SESSION['no'])){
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
				echo "<a target='_blank' href='uploads/career/$file_name'/>".$org_file_name."</a> <span class='delete_file' style='color:red;' onClick='delete_file($k)'>[X]</span><br/>";
				
			}
				echo "<input name='uploadedfile_".$k."' type='file' style='width:100%'/>";
				if(in_array('61_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. File size to large.";
					echo "</span>";
				}elseif(in_array('62_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Invalid file type!";
					echo "</span>";
				}elseif(in_array('6_'.$k, $_SESSION['yes'])){
					echo "<span class='yes'>";
						echo "Edit Successful.";
					echo "</span>";
				}elseif(in_array('6_'.$k, $_SESSION['no'])){
					echo "<span class='yes'>";
						echo "Edit unsuccessful. Please try again later.";
					echo "</span>";
				}
			echo "</td>";
		echo "</tr>";
		echo "<tr>";
			echo "<td>Status: </td>";
			echo "<td>";
				echo "<select name='status_".$k."' style='width:100%;'>";
					for($i=0; $i< count($status_array); $i++){
						if($status == $i){
							$selected = "selected";		
						}else{
							$selected = '';
						}
						echo "<option value='".$i."' $selected>$status_array[$i] </option>";
					}	
				echo "</select>";
				
				if(in_array('7_'.$k, $_SESSION['error'])){
					echo "<span class='error'>";
						echo "Unable to edit. Please select a languages.";
					echo "</span>";
				}else{
					if(in_array('7_'.$k, $_SESSION['yes'])){
						echo "<span class='yes'>";
							echo "Edit Successful.";
						echo "</span>";
					}else{
						if(in_array('7_'.$k, $_SESSION['no'])){
							echo "<span class='no'>";
								echo "Edit unsuccessful. Please try again later.";
							echo "</span>";
						}
					}
				}
				
			echo "</td>";
		echo "</tr>";
	echo "</table>";
}

echo "<table>";
	echo "<tr>";
			echo "<td style='width:100px;'></td>";
			echo "<td style='    padding: 5px;'><input type='submit' name = 'submit' value='Edit'></input></td>";
	echo "</tr>"; 
	echo "<tr>";
		echo "<td colspan='2' style='text-align:center;'><span style='color:$error_msg_color;'>".$error_msg."</span></td>";
	echo "</tr>";  
echo "</table>";
echo "</form>";




unset($_SESSION['error']);
unset($_SESSION['yes']);
unset($_SESSION['no']);

?>
</div>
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
	
	$.post('cms_delete_file.php', {id : id}, function(data) {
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
			



			
<script type="text/javascript" src="js/iframeResizer.contentWindow.min.js"></script> 	








