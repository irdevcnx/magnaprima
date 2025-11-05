
<script language="javascript" src="js/jquery-1.4.4.min.js"></script>


<?php
require_once 'dbconn1.php';

$sql = "SELECT * FROM media_room order by media_room_id desc";
$result = mysql_query($sql);

echo "<table border='1' style='text-align:center;' cellpadding='3'>";
	echo "<tr>";
		echo "<th><input type='checkbox' class='checkall'/></th>";
		echo "<th>Date</th>";
		echo "<th>Title</th>";
		echo "<th>Publication</th>";
		echo "<th>Edit</th>";
		echo "<th>Delete</th>";
	echo "</tr>";
while($row = mysql_fetch_array($result)){
	echo "<tr>";
		echo "<td><input type='checkbox' class='check' id='".$row[media_room_id]."'/></td>";
		echo "<td>".$row[date]."</td>";
		echo "<td>".$row[title]."</td>";
		echo "<td>".$row[publisher]."</td>";
		echo "<td><a href='#' class='media_edit' id='".$row[media_room_id]."'>Edit</a></td>";
		echo "<td><a href='#' class='media_delete' id='".$row[media_room_id]."'>Delete</a></td>";
	echo "</tr>";
}
	echo "<tr><td colspan='6'><a href='#' class='media_edit_check' >Edit</a>&nbsp;<a href='#' class='media_delete_check' >Delete</a></td></tr>";
echo "</table>";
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
	edit_delete(arr, type);
	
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
	edit_delete(arr, type);
});


$(".media_delete").click(function() {
	var type = 2;
	var id = $(this).attr("id");
	arr.push(id);
	edit_delete(arr, type);
});

function edit_delete(arr, type){
	$.post('edit_delete_db.php', {arr : arr, type : type}, function(data) {
		window.location.replace("media-room-content.php");
	});
}



</script>