<?php 
session_start();
?>
<style>
.logout:hover{
	cursor:pointer;
	text-decoration:underline;
}
</style>
<?php

$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
//echo $filename;
echo "<br/>";
echo "<div style='border:0px solid black; text-align:right;'>";
if($filename == 'cms_login.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."CMS LOGIN";
}elseif($filename == 'cms_link.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > ". "MENU";
}elseif($filename == 'cms_media-room-content.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "MEDIA ROOM";
}elseif($filename == 'cms_edit_media_room.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "<a href='cms_media-room-content.php' />MEDIA ROOM</a>"." > ". "EDIT MEDIA";
}elseif($filename == 'cms_media-room.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "<a href='cms_media-room-content.php' />MEDIA ROOM</a>"." > ". "ADD MEDIA";
}elseif($filename == 'cms_career.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "CAREER";
}elseif($filename == 'cms_edit_career_room.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "<a href='cms_career.php' />CAREER</a>"." > ". "EDIT CAREER";
}elseif($filename == 'cms_career-room.php'){
	echo "<a href='cms_login.php' />CMS</a>"." > "."<a href='cms_login.php' />LOGIN</a>"." > "."<a href='cms_link.php' />MENU</a>"." > ". "<a href='cms_career.php' />CAREER</a>"." > ". "ADD CAREER";
}

echo "</div>";

echo "<div style='border:0px solid black;'>";
if($_SESSION['userid']!='' && $_SESSION['userid']!='0'){
	?>
	<p class="title">Welcome <?php echo $_SESSION['userid'];?>,&nbsp;&nbsp;&nbsp;<span class='logout' onClick='logout("<?php echo $_SESSION["userid"];?>")'>Logout</span></p>
	<?php
}
echo "</div>";
?>

<script>
	function logout(userid){
		//alert(userid);
		$.post('cms_logout_db.php', {userid : userid}, function(data) {
			//alert(userid);
			if(data == 1){
				window.location.replace("cms_login.php");
			}else if(data == 2){
				alert("Unable to logout.Please try again later.");
			}	
		});
	}

</script>