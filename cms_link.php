
<?php 
include("header.php");
include("cms_redirect.php");


?>
<div class="container">
	<div class="tile triple  bg-darkBlue" id="abc">
			<div class="tile-status3" style="height: 45%;top:30%;">
			<?php //include("cms_comman.php");?>
			<?php if($_SESSION['userid']!='' && $_SESSION['userid']!='0'){?>
			<span class="name">Hi <?php echo $_SESSION['userid']; ?></span>
			<?php }?>
			<span class="text">
			
			
			<?php

	?>
	<a href='cms_career.php'/>&#8226;Career</a><br/><br/>
			&#8226;<a class='logout' onClick='logout("<?php echo $_SESSION["userid"];?>")'>Logout</a>
	<?php 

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

<?php 
	include("footer.php");
?>


