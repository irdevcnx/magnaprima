<?php

//include("header.php");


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


<style>
body{
margin:0px;
}
    p, body, td{color: #ffffff;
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
h4{
 font-size: 24px;
    margin: 5px 5px 2px 5px;
    color:white;
    font-weight:normal;
}
</style>
   
	<h4>Career List</h4>
					<?php



require_once 'dbconn1.php';

$targetpage = "cms_career.php"; 	
$limit = 20; 
	
$sql = "SELECT * FROM career order by career_id desc";
$result = mysql_query($sql);

$total_pages = mysql_num_rows($result);

$stages = 3;
$page = mysql_escape_string($_GET['page']);
if($page){
	$start = ($page - 1) * $limit; 
}else{
	$start = 0;	
}

 // Get page data
$query1 = "SELECT * FROM career order by career_id desc LIMIT $start, $limit";
$result = mysql_query($query1);

// Initial page num setup
if ($page == 0){$page = 1;}
$prev = $page - 1;	
$next = $page + 1;							
$lastpage = ceil($total_pages/$limit);		
$LastPagem1 = $lastpage - 1;	

	
	
	$paginate = '';
	if($lastpage > 1)
	{	
	

	
	
		$paginate .= "<div class='paginate'>";
		// Previous
		if ($page > 1){
			$paginate.= "<a href='$targetpage?page=$prev'>previous</a>";
		}else{
			$paginate.= "<span class='disabled'>previous</span>";	}
			

		
		// Pages	
		if ($lastpage < 7 + ($stages * 2))	// Not enough pages to breaking it up
		{	
			for ($counter = 1; $counter <= $lastpage; $counter++)
			{
				if ($counter == $page){
					$paginate.= "<span class='current'>$counter</span>";
				}else{
					$paginate.= "<a href='$targetpage?page=$counter'>$counter</a>";}					
			}
		}
		elseif($lastpage > 5 + ($stages * 2))	// Enough pages to hide a few?
		{
			// Beginning only hide later pages
			if($page < 1 + ($stages * 2))		
			{
				for ($counter = 1; $counter < 4 + ($stages * 2); $counter++)
				{
					if ($counter == $page){
						$paginate.= "<span class='current'>$counter</span>";
					}else{
						$paginate.= "<a href='$targetpage?page=$counter'>$counter</a>";}					
				}
				$paginate.= "...";
				$paginate.= "<a href='$targetpage?page=$LastPagem1'>$LastPagem1</a>";
				$paginate.= "<a href='$targetpage?page=$lastpage'>$lastpage</a>";		
			}
			// Middle hide some front and some back
			elseif($lastpage - ($stages * 2) > $page && $page > ($stages * 2))
			{
				$paginate.= "<a href='$targetpage?page=1'>1</a>";
				$paginate.= "<a href='$targetpage?page=2'>2</a>";
				$paginate.= "...";
				for ($counter = $page - $stages; $counter <= $page + $stages; $counter++)
				{
					if ($counter == $page){
						$paginate.= "<span class='current'>$counter</span>";
					}else{
						$paginate.= "<a href='$targetpage?page=$counter'>$counter</a>";}					
				}
				$paginate.= "...";
				$paginate.= "<a href='$targetpage?page=$LastPagem1'>$LastPagem1</a>";
				$paginate.= "<a href='$targetpage?page=$lastpage'>$lastpage</a>";		
			}
			// End only hide early pages
			else
			{
				$paginate.= "<a href='$targetpage?page=1'>1</a>";
				$paginate.= "<a href='$targetpage?page=2'>2</a>";
				$paginate.= "...";
				for ($counter = $lastpage - (2 + ($stages * 2)); $counter <= $lastpage; $counter++)
				{
					if ($counter == $page){
						$paginate.= "<span class='current'>$counter</span>";
					}else{
						$paginate.= "<a href='$targetpage?page=$counter'>$counter</a>";}					
				}
			}
		}
					
				// Next
		if ($page < $counter - 1){ 
			$paginate.= "<a href='$targetpage?page=$next'>next</a>";
		}else{
			$paginate.= "<span class='disabled'>next</span>";
			}
			
		$paginate.= "</div>";		
	
	
}

echo "<div style='background:none;float:left;width:99%;margin:auto 0.5%;overflow-y: auto;height:675px;'>";
	echo 'Total: '.$total_pages.' Results found!<br/><br/>';
	echo $paginate;

	echo "<table id ='cms_media_table' border='1' style='width:100%; text-align:center;'>";
		echo "<tr>";
			echo "<th style='width: 1%;'><input type='checkbox' class='checkall'/></th>";
			echo "<th style='width: 49%;' colspan='4'></th>";
			/*
			echo "<th>Title</th>";
			echo "<th>Location</th>";
			echo "<th>Requirement</th>";
			echo "<th>Responsibility</th>";
			*/
			echo "<th style='width: 15%;'>Remark</th>";
			echo "<th style='width: 15%;'>File</th>";
			echo "<th style='width: 10%;'>Status</th>";
			echo "<th style='width: 5%;'>Edit</th>";
			echo "<th style='width: 5%;'>Delete</th>";
		echo "</tr>";
	$status_array = array("","Available","Taken");
	$i=1;
	while($row = mysql_fetch_array($result)){
		if( is_odd($i) )
		{
		  $color = 'none';
		}
		else
		{
		  $color = 'none';
		}
		echo "<tr style='background:$color;'>";
			echo "<td style='border-bottom: 1px solid white;'><input type='checkbox' class='check' id='".$row[career_id]."'/></td>";
			echo "<td colspan='4' style='border-bottom: 1px solid white;'>";
				echo "<table>";
					echo "<tr>";
						echo "<td><h3>".$row[title]."</h3></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td>".$row[location]."</td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td><div style='font-weight:900;'>Requirement:</div>".nl2br($row[requirement])."</td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td><div style='font-weight:900;'>Resposibility:</div>".nl2br($row[responsibility])."</td>";
					echo "</tr>";
				echo "</table>";
			echo "</td>";
			/*
			echo "<td>".$row[title]."</td>";
			echo "<td>".$row[location]."</td>";
			echo "<td>".nl2br($row[requirement])."</td>";
			echo "<td>".nl2br($row[responsibility])."</td>";
			*/
			
			
			echo "<td style='border-bottom: 1px solid white;'>".nl2br($row[remark])."</td>";
			
			$org_file_name = end(explode('_',$row[file_name]));
			echo "<td style='border-bottom: 1px solid white;'><a class='file_link' target='_blank' href='uploads/career/".$row[file_name]."'/>".$org_file_name."</a></td>";
			echo "<td style='border-bottom: 1px solid white;'>".$status_array[$row[status]]."</td>";
			
			echo "<td style='border-bottom: 1px solid white;'><a href='#' class='career_edit' id='".$row[career_id]."'>Edit</a></td>";
			echo "<td style='border-bottom: 1px solid white;'><a href='#' class='career_delete' id='".$row[career_id]."'>Delete</a></td>";
		echo "</tr>";
		$i++;
	}
		
		echo "<tr >";
			 echo "<td colspan='8' height='50' style='background:none;border:0px;text-align:left;'>";
			 			echo "<div style='    padding-top: 10px;border:0px solid black;' class='show_hide'>";
				 			//echo "<div style='float:left;height:50px;margin-left:7px;'><div class='rotate'>&#8629;</div></div>";
			 				echo "<div style='float:left;height:50px;'>";
			 					echo "&nbsp;&nbsp;&nbsp;&nbsp;<a href='#' class='career_edit_check' >Edit</a>";
			 						echo "&nbsp;&nbsp;&nbsp;";
			 					echo "<a href='#' class='career_delete_check' >Delete</a>";
			 				echo "<div>";
			 			echo "</div>";
			 		echo "</td>";
			 echo "</tr>";
	echo "</table>";
	
	//echo $paginate;
echo "</div>";
?>
<style>
.file_link{
	text-decoration:none;
}
.file_link:hover{
	text-decoration:underline;
	cursor:pointer;
}
.paginate {
	font-family:Arial, Helvetica, sans-serif;
	padding: 3px;
	margin: 3px;
	font-weight:900;
	margin-left:-5px;
	
}
.paginate a {
	padding:2px 5px 2px 5px;
	margin:2px;
	border:1px solid #999;
	text-decoration:none;
	color: #666;
	background:white;
}
.paginate a:hover, .paginate a:active {
	border: 1px solid #999;
	color: #000;
}
.paginate span.current {
    margin: 2px;
	padding: 2px 5px 2px 5px;
	border: 1px solid #999;
	font-weight: bold;
	background-color: #999;
	color: #FFF;
}
.paginate span.disabled {
	padding:2px 5px 2px 5px;
	margin:2px;
	border:1px solid #BDBDBD;
	color:#BDBDBD;
	background:white;
}
#cms_media_table tr th{
	background:#3B240B;
	color:white;
	text-align:left;
	font-size:12px;
}


#cms_media_table tr td{
	color:white;
	text-align:left;
}
#cms_media_table h3{
	font-size:20px;
	    font-weight: normal;
}
#cms_media_table{
	border:0px solid #BDBDBD;
	border-collapse:collapse;
	text-align:left;
}

#cms_media_table th, #cms_media_table td{
	border:0px solid #BDBDBD;
	
}
.rotate{
-webkit-transform: rotate(-270deg); 
-moz-transform: rotate(-270deg);	
filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=1);
font-weight:900;
float:left;
}

.show_hide{
display:none;
}

</style>


<script>


var arr = [];
$(".checkall").click(function() {

	var status;
	
	if($(this).is(":checked")){
		status = 'true';
		$(".show_hide").show();
	}else{
		status = 'false';
		$(".show_hide").hide();
	}
	
	$('.check').each(function(index) {
		var id = $(this).attr("id");
		if(status == 'true'){
			$(this).attr('checked', true);
			
		}else{
			$(this).removeAttr("checked");
			
		}
	});
		
});

$(".career_edit_check").click(function() {
	var type = 1;
	$('.check').each(function(index) {
		if($(this).is(":checked")){
			
			var id = $(this).attr("id");
			arr.push(id);
			
		}
	});
	edit_career(arr);
	
});

$(".career_delete_check").click(function() {
	
	var type = 2;
	$('.check').each(function(index) {
		if($(this).is(":checked")){
			var id = $(this).attr("id");
			arr.push(id);
		}
	});
	edit_delete(arr, type);
	
});
$('.check').click(function() {
	   if($('.check').is(':checked')) { 
		   $(".show_hide").show(); 
		   }
	   else{
		   $(".show_hide").hide(); 
	   }
	});

$(".career_edit").click(function() {
	var type = 1;
	var id = $(this).attr("id");
	arr.push(id);
	edit_career(arr);
	//alert("career_edit");
});


$(".career_delete").click(function() {
	var type = 2;
	var id = $(this).attr("id");
	arr.push(id);
	edit_delete(arr, type);
	

	
});
function edit_career(arr){
	arr = '"'+arr+'"';
	$.post('cms_edit_career_db.php', {arr : arr}, function(data) {
		if(data == 1){
			//alert("1");
			window.location.replace("cms_edit_career_room.php");
		}else{
			alert("Service is temporary unavailable.  Please try again later!");
		}
	});
}


function edit_delete(arr, type){
	arr = '"'+arr+'"';
	$.post('cms_edit_delete_db1.php', {arr : arr, type : type}, function(data) {
		//alert("delete");
		var length = arr.length;
		if(data == 1){
			alert("Successful Delete");
			window.location.replace("<?php echo $link_refresh;?>");
		}else{
			
			//alert(arr.length);
			if(length >= "2"){
				alert("Successful Delete");
				window.location.replace("<?php echo $link_refresh;?>");
			}
		}
	});
}

</script>

<script type="text/javascript" src="js/iframeResizer.contentWindow.min.js"></script> 	