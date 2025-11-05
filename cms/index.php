


<META HTTP-EQUIV="Refresh" CONTENT="0;URL=../cms_login.php"> 
<?php /*?>
<script language="javascript" src="js/jquery-1.4.4.min.js"></script>
<link href="css/style.css" rel="stylesheet" type="text/css">

<?php
echo "<div class='login_holder'>";
	echo "<div class='login_title'>Welcome to CMS!</div>";	
	echo "<div class='login_content'>";
		echo "<div class='login_content_title'>Login ID:</div>";
		echo "<div class='login_content_input'><input type='text' id='login_id'></input/></div>";
		echo "<div class='login_content_title'>Password:</div>";
		echo "<div class='login_content_input'><input type='text' id='login_password'></input/></div>";
		echo "<div class='login_content_input'><input type='submit' value='Submit' id='login_submit'></input/></div>";
	echo "</div>";
echo "</div>";
?>

<script>
$("#login_submit").click(function() {
	var login_id = $.trim($("#login_id").val());
	var login_password = $.trim($("#login_password").val());

	if(login_id != '' && login_password!=''){
		$.post('login_check.php', {login_id : login_id, login_password : login_password}, function(data) {
			if(data == 1){
				alert("Login Successful");
				window.location.replace("media-room.php");
			}else if(data == 2){
				alert("Wrong Login ID or Password");
			}	
		});
	}else{
		if(login_id == ''){
			alert("Login ID is required.");
			$("#login_id").focus();
			return false;
		}
		if(login_password == ''){
			alert("Login Password is required.");
			$("#login_password").focus();
			return false;
		}
	}
});
</script>

<?php */?>