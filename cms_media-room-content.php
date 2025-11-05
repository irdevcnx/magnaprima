
<?php 
session_start();
$orderby_date = 1;
if($_GET['orderby_date'] != ''){
	$orderby_date = $_GET['orderby_date'];
	$_SESSION['orderby_date'] = $orderby_date;
}
			
include("header.php");
include("cms_redirect.php");

include("cms_comman.php");

$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
$link_refresh=$filename.'?'.parse_url($url, PHP_URL_QUERY);
//echo $link_refresh;


$link_refresh=$link_refresh.',';
$link_refresh = substr($link_refresh, 0, stripos($link_refresh, ",") ); 

//echo $link_refresh;

//$link_refresh=$filename.'?&orderby_date='.$orderby_date.'&,'.parse_url($url, PHP_URL_QUERY);

function is_odd( $int )
{
  return( $int & 1 );
}

//echo 'Title=> '.$_GET['title'];

if($_POST['search_title']!=''){
	//echo '1';
	$text = trim(strtolower($_POST['search_title']));
	$text = htmlspecialchars($text, ENT_QUOTES);
}elseif($_GET['title']!=''){
	//echo '2';
	$text = trim(strtolower($_GET['title']));
	$text = htmlspecialchars($text, ENT_QUOTES);
}else{
	//echo '3';
	$text = '';
	
}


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
}


#cms_media_table tr td{
	color:black;
}
#cms_media_table{
	border:0px solid #BDBDBD;
	border-collapse:collapse;
	
}

#cms_media_table th, #cms_media_table td{
	border:0px solid #BDBDBD;
	padding:5px;
}
.rotate{
-webkit-transform: rotate(-270deg); 
-moz-transform: rotate(-270deg);	
filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=1);
font-weight:900;
float:left;
}
.sort_date{
	color:white;
	text-decoration:none;
}
.sort_date:hover{
	text-decoration:underline;
}
</style>
<?php
echo '<p class="title">MEDIA ROOM</p>';

echo "- <a href='cms_media-room.php'/>Add New Media</a><br/><br/>";

require_once 'dbconn1.php';

$targetpage = "cms_media-room-content.php"; 	

if($_SESSION['orderby_date']!=''){
	
	if($_SESSION['orderby_date'] == 1){
		$order = 'asc';
	}else{
		$order = 'desc';
	}
	$sort_default = 'order by date '.$order;
}else{
	$sort_default = 'order by media_room_id desc';
}


if($text == ''){
	$sql = "SELECT * FROM media_room $sort_default";
	$result = mysql_query($sql);
	$limit = 20;
}else{
	
	
	$sql = "SELECT * FROM media_room where LOWER(title) like '%$text%' $sort_default";
	$result = mysql_query($sql);
	$limit = mysql_num_rows($result);
}
//echo $sql;

$total_pages = mysql_num_rows($result);

$stages = 3;
$page = mysql_escape_string($_GET['page']);
if($page){
	$start = ($page - 1) * $limit; 
}else{
	$start = 0;	
}

if($text == ''){
	 // Get page data
	$query1 = "SELECT * FROM media_room $sort_default LIMIT $start, $limit";
	$result = mysql_query($query1);
}else{
	 // Get page data
	$query1 = "SELECT * FROM media_room where LOWER(title) like '%$text%' $sort_default LIMIT $start, $limit";
	$result = mysql_query($query1);
}

//echo $query1;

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
		
		if($_SESSION['orderby_date']!=''){
			$orderbydate = ',&orderby_date='.$_SESSION['orderby_date'];
		}else{
			$orderbydate = '';
		}
		
		if ($page > 1){
			$paginate.= "<a href='$targetpage?page=$prev$orderbydate'>previous</a>";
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
					$paginate.= "<a href='$targetpage?page=$counter$orderbydate'>$counter</a>";}					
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
						$paginate.= "<a href='$targetpage?page=$counter$orderbydate'>$counter</a>";}					
				}
				$paginate.= "...";
				$paginate.= "<a href='$targetpage?page=$LastPagem1$orderbydate'>$LastPagem1</a>";
				$paginate.= "<a href='$targetpage?page=$lastpage$orderbydate'>$lastpage</a>";		
			}
			// Middle hide some front and some back
			elseif($lastpage - ($stages * 2) > $page && $page > ($stages * 2))
			{
				$paginate.= "<a href='$targetpage?page=1$orderbydate'>1</a>";
				$paginate.= "<a href='$targetpage?page=2$orderbydate'>2</a>";
				$paginate.= "...";
				for ($counter = $page - $stages; $counter <= $page + $stages; $counter++)
				{
					if ($counter == $page){
						$paginate.= "<span class='current'>$counter</span>";
					}else{
						$paginate.= "<a href='$targetpage?page=$counter$orderbydate'>$counter</a>";}					
				}
				$paginate.= "...";
				$paginate.= "<a href='$targetpage?page=$LastPagem1$orderbydate'>$LastPagem1</a>";
				$paginate.= "<a href='$targetpage?page=$lastpage$orderbydate'>$lastpage</a>";		
			}
			// End only hide early pages
			else
			{
				$paginate.= "<a href='$targetpage?page=1$orderbydate'>1</a>";
				$paginate.= "<a href='$targetpage?page=2$orderbydate'>2</a>";
				$paginate.= "...";
				for ($counter = $lastpage - (2 + ($stages * 2)); $counter <= $lastpage; $counter++)
				{
					if ($counter == $page){
						$paginate.= "<span class='current'>$counter</span>";
					}else{
						$paginate.= "<a href='$targetpage?page=$counter$orderbydate'>$counter</a>";}					
				}
			}
		}
					
				// Next
		if ($page < $counter - 1){ 
			$paginate.= "<a href='$targetpage?page=$next$orderbydate'>next</a>";
		}else{
			$paginate.= "<span class='disabled'>next</span>";
			}
			
		$paginate.= "</div>";		
	
	
}

echo "<div style='padding:5px;background:none;float:left;'>";
	echo "<table>";
		echo "<table border='0' width='100%;'>";
			echo "<tr>";
				echo "<td>";
					echo 'Total: '.$total_pages.' Results found!';
				echo "</td>";	
				echo "<td>";
						echo "<form action='cms_media-room-content.php' method='POST'>";
							echo "<table align='right' style='background:none;' cellpadding='2'>";
								echo "<tr>";
									echo "<td>";
										echo "Search by title: ";
									echo "</td>";
									echo "<td>";
										echo "<input type='text' name='search_title' class='search' value='".$text."' style=''/>";
									echo "</td>";
									
									echo "<td style='display:none;'>";
										echo '<input id="defaultActionButton" type="image" src="images/email_submit.png" onsubmit="submit-form();" style="width:60px;">';
									echo "</td>";
									
								echo "</tr>";
							echo "</table>";
						echo "</form>";
				echo "</td>";	
			echo "<tr>";
		echo "<table>";
	echo "</table>";
	
	echo $paginate;

	echo "<table id ='cms_media_table' border='1' style='width:650px;text-align:center;margin-top:10px;margin-bottom:10px;'>";
		echo "<tr>";
			echo "<th><input type='checkbox' class='checkall'/></th>";
			//echo $_SESSION['orderby_date'];
			if($_SESSION['orderby_date'] == 1){
				$orderby_date = 2;
			}else{
				$orderby_date = 1;
			}
			if($text !=''){
				$search_title = '&title='.$text;
			}else{
				$search_title = '';
			}
			echo "<th width='70'><a class='sort_date' href='$link_refresh,$search_title&orderby_date=$orderby_date'>Date</th>";
			echo "<th>Title</th>";
			echo "<th>Publication</th>";
			echo "<th>Language</th>";
			echo "<th>File</th>";
			echo "<th>Edit</th>";
			echo "<th>Delete</th>";
		echo "</tr>";
	$language_array = array("","English","Bahasa Malaysia","Mandarin");
	$i=1;
	while($row = mysql_fetch_array($result)){
		if( is_odd($i) )
		{
		  $color = '#F2F2F2';
		}
		else
		{
		  $color = '#E6E6E6';
		}
		echo "<tr style='background:$color;'>";
			echo "<td><input type='checkbox' class='check' id='".$row[media_room_id]."'/></td>";
			echo "<td>".$row[date]."</td>";
			echo "<td>".$row[title]."</td>";
			echo "<td>".$row[publisher]."</td>";
			
			echo "<td>".$language_array[$row[language]]."</td>";
			$org_file_name = end(explode('_',$row[file_name]));
			
			$org_file_name = wordwrap($org_file_name, 25, "\n", true);
			echo "<td><a class='file_link' target='_blank' href='uploads/".$row[file_name]."'/>".$org_file_name."</a></td>";
			
			
			echo "<td><a href='#' class='media_edit' id='".$row[media_room_id]."'>Edit</a></td>";
			echo "<td><a href='#' class='media_delete' id='".$row[media_room_id]."'>Delete</a></td>";
		echo "</tr>";
		$i++;
	}
		
		echo "<tr >";
			 echo "<td colspan='8' height='50' style='background:none;border:0px;text-align:left;'>";
			 			echo "<div style='height:50px;border:0px solid black;'>";
				 			echo "<div style='float:left;height:50px;margin-left:7px;'><div class='rotate'>&#8629;</div></div>";
			 				echo "<div style='float:left;height:50px;'>";
			 					echo "&nbsp;&nbsp;&nbsp;&nbsp;<a href='#' class='media_edit_check' >Edit</a>";
			 						echo "&nbsp;&nbsp;&nbsp;";
			 					echo "<a href='#' class='media_delete_check' >Delete</a>";
			 				echo "<div>";
			 			echo "</div>";
			 		echo "</td>";
			 echo "</tr>";
	echo "</table>";
	
	//echo $paginate;
echo "</div>";
?>

<script>


var arr = [];
$(".checkall").click(function() {

	var status;
	
	if($(this).is(":checked")){
		status = 'true';
	}else{
		status = 'false';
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

$(".media_edit_check").click(function() {
	var type = 1;
	$('.check').each(function(index) {
		if($(this).is(":checked")){
			var id = $(this).attr("id");
			arr.push(id);
		}
	});
	edit_media(arr);
	
});

$(".media_delete_check").click(function() {
	
	var type = 2;
	$('.check').each(function(index) {
		if($(this).is(":checked")){
			var id = $(this).attr("id");
			arr.push(id);
		}
	});
	edit_delete(arr, type);
	
});

$(".media_edit").click(function() {
	var type = 1;
	var id = $(this).attr("id");
	arr.push(id);
	edit_media(arr);

	
});


$(".media_delete").click(function() {
	var type = 2;
	var id = $(this).attr("id");
	arr.push(id);
	edit_delete(arr, type);


	
});
function edit_media(arr){
	
	$.post('cms_edit_media_db.php', {arr : arr}, function(data) {
		if(data == 1){
			//alert("1");
			window.location.replace("cms_edit_media_room.php");
		}else{
			alert("Service is temporary unavailable.  Please try again later!");
		}
	});
}


function edit_delete(arr, type){
	
	$.post('cms_edit_delete_db2.php', {arr : arr, type : type}, function(data) {
		var length = arr.length;
		//alert(data);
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
//all jQuery events are executed within the document ready function
$(document).ready(function() {

   $(".search").bind("keydown", function(event) {
      // track enter key
      var keycode = (event.keyCode ? event.keyCode : (event.which ? event.which : event.charCode));
      if (keycode == 13) { // keycode for enter key
         // force the 'Enter Key' to implicitly click the Update button
         document.getElementById('defaultActionButton').click();
         return false;
      } else  {
         return true;
      }
   }); // end of function

}); // end of document ready

</script>


<?php include("footer.php");?>