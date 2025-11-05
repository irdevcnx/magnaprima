<?php 
	include("header.php");
?>
<div class="container">
	
		
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status3">
			<span class="name">Career</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			
			</div>
                    <img src="http://www.magnaprima.com.my/images/banner/career_revised_1.jpg" />
                    </div>
            </div>	
            
              <div class="tile half bg-lightBlue">
		<div class="tile-status1" style="margin:20%;">
			<span class="name">
			Email
			</span>
			<span class="text">
			  <p><a href='mailto:careers@magnaprima.com.my'>careers@magnaprima.com.my</a></p>
			
			</span>
			</div>
		</div>
		
		  <div class="tile half bg-blue">
		<div class="tile-status1" style="margin:20%;">
			<span class="name">
			Form
			</span>
			<span class="text">
				<p><img src='images/ar_pdf.png' style="width: 15px;"/><a href='pdf/applicaform.pdf' target='_blank'>Application Forms</a></p>
			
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
		
		 <div class="tile triple-horizontal bg-lightBlue" style="max-width: 950px;height:550px;" id="abc">
			
			<div class="tile-status">
			<span class="name" style="    text-align: center;">Available Position(s)</span>
			<?php if($_SERVER["HTTP_HOST"] == "magnaprima.irchartnexus.com"){?>
				 <iframe name="stockframe" src="http://magnaprima.irchartnexus.com:81/career_iframe.php" style="width:100%; border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-bottom-width: 0px;" scrolling="no"></iframe>
				<?php } else {?>	
				 <iframe name="stockframe" src="<?=$co_link?>career_iframe.php" style="width:100%; border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-bottom-width: 0px;" scrolling="no"></iframe>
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
			</div></div>
		
	
    		
		

</div>

<?php 
	include("footer.php");
?>

