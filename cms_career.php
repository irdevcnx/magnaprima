<?php

include("header.php");


include("cms_redirect.php");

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
.annual-report-bottom{
	width:160px;
	height:200px;
	border:0px solid black;
	float:left;
}
.pre-annual-report_img{
	width:80px;
	height:110px;
	border:2px solid #BDBDBD;
}


</style>
<script type="text/javascript">
		function switchtab(num){
			$(".tabs").removeClass("selected");
			$("#tab"+num).addClass("selected");
			$(".contentclass").hide();
			$("#tab_content"+num).show();
		}
</script>
<style type="text/css">
.nicetab {
	margin: auto;
	color:white;
}

.nicetab th:hover {
	background-color: #4d7499;
	color: white;
}

.nicetab th:ACTIVE {
	background-color: white;
	color: #4d7499;
	cursor: pointer;
}

.contentclass {
	width: 100%;
}

.selected {
	background-color: #4d7499;
	color: white;
}
.tabs{
text-align:center;
color:white;
padding:1%;

}

@media (max-width: 480px) {

#abc {

      height: 250px !important;
}
}
</style>
<div class="container">

			<div class="tile double-horizontal bg-lightBlue">
			<div class="tile-content image">
			<div class="tile-status3" style="height: 45%;top:30%;">
			<a href="cms_career.php"><span class="name">Career Room</span></a>
			<br>
			<img alt="" src="<?=$ir_link?>images/line.png" style="height: 3px; width: 50%;">
				<br>	<br>
			<span class="text">
			<a href='cms_career-room.php' class="home_link" >Add New Career ></a><br/><br/>
			<a href='career.php' target="_blank" class="home_link" >Preview Career Page ></a><br/><br/>
			<a class='logout' onClick='logout("<?php echo $_SESSION["userid"];?>")' style='    letter-spacing: 5px;' >Logout ></a>
			<?php //include("cms_comman.php");?>
			</span>
			</div>
			</div>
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
			</div>
			<div class="home_back">
			  <a href="javascript:history.back();"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	
            </a>
            
           <div class="tile  half">
                  
            </div>	
            </div>
           <div class="tile triple-horizontal bg-lightBlue" style="max-width: 950px;height:700px !important;" id="abc">
			
			<div class="tile-status" >
			<?php if($_SERVER["HTTP_HOST"] == "magnaprima.irchartnexus.com"){?>
				 <iframe name="stockframe" src="http://magnaprima.irchartnexus.com:81/cms_career_iframe.php" style="width:100%; border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-bottom-width: 0px;" scrolling="no"></iframe>
				<?php } else {?>	
				 <iframe name="stockframe" src="<?=$co_link?>cms_career_iframe.php" style="width:100%; border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-bottom-width: 0px;" scrolling="no"></iframe>
				<?php }?>
		 				
							<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
		<script type="text/javascript" src="js/iframeResizer.min.js"></script> 
		<script type="text/javascript">

			iFrameResize({
				log                     : true,                  // Enable console logging
				enablePublicMethods     : true,                  // Enable methods within iframe hosted page
				resizedCallback         : function(messageData){ // Callback fn when resize is received
					$('p#callback').html(
						'<b>Frame ID:</b> '    + messageData.iframe.id +
						' <b>Height:</b> '     + messageData.height +
						' <b>Width:</b> '      + messageData.width + 
						' <b>Event type:</b> ' + messageData.type
					);
				},
				messageCallback         : function(messageData){ // Callback fn when message is received
					$('p#callback').html(
						'<b>Frame ID:</b> '    + messageData.iframe.id +
						' <b>Message:</b> '    + messageData.message
					);
					alert(messageData.message);
				},
				closedCallback         : function(id){ // Callback fn when iFrame is closed
					$('p#callback').html(
						'<b>IFrame (</b>'    + id +
						'<b>) removed from page.</b>'
					);
				}
			});


		</script>
		
			
			
			</div>
			
			
			
			
            
</div>








<?php include("footer.php");?>