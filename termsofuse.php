<?php 
include("header.php");
?> 
<style>
.slick-slide img {
           width: 114.75%;
    margin-left: -20px;
}
@media (max-width: 1025px) {

#abc {

      height: 1800px !important;
}
}
@media (max-width: 640px) {

#abc {

      height: 1950px !important;
}
}
@media (max-width: 600px) {

#abc {

      height: 2050px !important;
}
}
@media (max-width: 480px) {

#abc {

      height: 2580px !important;
}
}
@media (max-width: 400px) {

#abc {

      height: 2780px !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 3000px !important;
}

#abcd {

      height: 3200px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 3350px !important;
}

#abcd {

      height: 220px !important;
}
}
</style>
</style>
<div class="container">

		<div class="home_back">
		
		<a href="javascript:history.back();"><div class="tile  half" style="width:470px;">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	</a> 
		<a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half" style="width:470px;">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                    <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
		 <div class="tile double bg-darkBlue" id="abc" style="height:1450px;max-width:950px;">
        <div class="tile-status" style="padding:5%;">
					<span class="name">Terms of Use</span>
					<span class="text">
						<?php
					$termsofuse = file_get_contents('http://ir.irchartnexus.com/s/termsofuse.php');
					echo $termsofuse;
					 ?></span>
					</div>
		</div>
		
		
</div>

<?php include 'footer.php';?>

<div style="display: none; max-width: 1100px; padding: 30px;"
				id="press001">
				<div id="ctl00_PlaceHolderMain_ctl01__ControlWrapper_RichHtmlField"
					style="display: inline">
					<span class="ms-rteCustom-ContentTitle">TERMS OF USE</span>
				</div>
				<p></p>
				<div id="ctl00_PlaceHolderMain_ctl02__ControlWrapper_RichHtmlField"
					style="display: inline">
				
					<br/><br/>
				
				
				</div>
			</div>
