<?php

include("header.php");
//include("cms_comman.php");
$url="http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path = $_SERVER['PHP_SELF'];
$filename = basename($path);
//echo $filename;
?>
<div class="container">
	<div class="tile triple  bg-darkBlue" id="abc">
			<div class="tile-status1">
			<span class="name">WELCOME TO CMS!</span>
			<span class="text">
			<?php


echo "<table>";
	echo "<tr>";
		echo "<td>";
			echo "Login ID:";
		echo "</td>";
	echo "</tr>";
	echo "<tr>";
		echo "<td>";
			echo "<input type='text' id='login_id'></input/>";
		echo "</td>";
	echo "</tr>";
	echo "<tr>";
		echo "<td>";
			echo "Password:";
		echo "</td>";
	echo "</tr>";
	echo "<tr>";
		echo "<td>";
			echo "<input type='password' id='login_password'></input/>";
		echo "</td>";
	echo "</tr>";
	echo "<tr>";
		echo "<td>";
			echo "<input type='submit' value='Submit' id='login_submit'></input/>";
		echo "</td>";
	echo "</tr>";
	
echo "</table>";


?>
			</span>
			</div>
		</div>
		
	
            
            <div class="home_back">
            <a href="javascript:history.back();"><div class="tile half bg-darkBlue" style=" width: 470px;">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                </div>
               <div class="tile-status1" >
                    <span class="link" style="    margin-top: 90px;margin-left: 45%;">Back</span>
                    
                </div>
            </div>	</a> 
            <a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half bg-blue" style="    width: 470px;">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                </div>
                
             
                <div class="tile-status1" >
                    <span class="link" style="    margin-top: 90px !important;margin-left: 45% !important;">Home</span>
                    
                </div>
            </div>	</a>
            </div>
		
		
           
		
		<div class="web">
		<div class="tile ">
		</div>
		</div >
		<div class="ipad">
		<div class="tile">
		</div>
		</div >
		
	
    		
		

</div>




<script>
$("#login_submit").click(function() {
	var login_id = $.trim($("#login_id").val());
	var login_password = $.trim($("#login_password").val());

	if(login_id != '' && login_password!=''){
		$.post('cms_login_check.php', {login_id : login_id, login_password : login_password}, function(data) {
			if(data == 1){
				//alert("Login Successful");
				window.location.replace("cms_career.php");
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

<?php include("footer.php");

?>