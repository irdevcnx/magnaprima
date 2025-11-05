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

<div style="width: 100%;overflow-y:auto;height:545px;">
			<span class='text'>
			<?php 
			echo "<br/>";
			require_once 'dbconn1.php';

$sql = "select * from career where status = 1 order by career_id desc";
$result = mysql_query($sql);
$status_array = array("Select Status:","Available","Taken");

if (mysql_num_rows($result)==0){
	
	echo "<p>No career available at this moment. Thank you.</p>";
	
}
else{
while($row = mysql_fetch_array($result)){
echo "<div >";
	if($row['title']!=''){
		
				echo "<span style='font-size: 24px;margin: 10px 0px;'>".$row['title']."</span>";
			echo "<br/>";
			echo "<br/>";
		
	}
	if($row['location']!=''){
		echo "<b>Location</b><br/>";
				echo $row['location'];
			echo "<br/>";
			echo "<br/>";
			
		
	}
	if($row[requirement]!=''){
		
				echo "<b>Requirement</b><br/>";
			
				echo nl2br($row[requirement]);
			echo "<br/>";
			echo "<br/>";
			
		
	}
	
	if($row[responsibility]!=''){
		
				echo "<b>Responsibility</b><br/>";
				
			
				echo nl2br($row[responsibility]);
			echo "<br/>";
			echo "<br/>";
			
	
	}
	if($row[remark]!=''){
		
				echo "<b>Remark</b><br/>";
				
			
				echo nl2br($row[remark]);
			echo "<br/>";
			echo "<br/>";
			
		
	}
	if($row[file_name]!=''){
		echo "<b>File</b><br/>";
		
				$org_file_name = end(explode('_',$row[file_name]));
				echo "<a class='file_link' target='_blank' href='uploads/career/".$row[file_name]."'/>".$org_file_name."</a>";
			echo "<br/>";
			echo "<br/>";
			
		
	}
	
	$status = $row[status];
	if($status!=0){
		//echo "<tr>";
			//echo "<td>Status:&nbsp;".$status_array[$status].'</td>';
		//echo "</tr>";
	}
	echo "<br/>";
	echo "</div>";
echo "<hr/>";
echo "<br/>";

}
}
?>
			</span>
			</div>
			
	
<script type="text/javascript" src="js/iframeResizer.contentWindow.min.js"></script> 			