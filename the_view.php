<?php 
include("header.php");
?> 
<style>
.slick-slide img {
           width: 114.75%;
    margin-left: -20px;
}
@media (max-width: 480px) {

#abc {

      height: 550px !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 580px !important;
}

#abcd {

      height: 240px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 670px !important;
}

#abcd {

      height: 220px !important;
}
}
</style>
<div class="container">

	 <div class="tile half" style="background-color:#3D2316;">
		<div class="tile-content image">
		<div class="tile-status3" style='' >
			<span class="name">The View</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			</div>
		<img src="images/property/front1.jpg" style='width:100%;'/>
		</div>
		</div>
		
		  <div class="web" style="background-color:#568EA5;">
		<div class="tile half bg-lightBlue">
		</div>
		</div >
		<div class="ipad">
		<div class="tile half bg-lightBlue">
		</div>
		</div >
		<div class="home_back">
	<a href="javascript:history.back();"><div class="tile  half" style="background-color:#3D2316;">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	</a> 
		<a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half" style="background-color:#3D2316;">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                    <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
           
		
		<div class="tile triple" id="abc" style="background-color:#568EA5;">
			<div class="tile-status1">
			<span class="name">ARISE TO A NEW REALM OF SERENITY</br>Step into an abode of bliss</span>
			<span class="text">
			
			<p >Welcome to The View Residences - your pathway to beautiful homes that embrace you with
				a sense of tranquility. Where each practical layout complements your mid-sized family's
				lifestyle and accommodates gatherings of friends and family with comfort. Every inch of
				The View Residences homes feature stylish yet practical designs, and offer a range of
				recreational pursuits that merge well with the amenities offered to all residents.
			</p>
			<p >With built-up areas ranging from 980 sq ft to 1,280 sq ft, each unit promotes quality family
				bonding through spacious floor plans and practical floor heights that open up living spaces
				to allow more natural ventilation into your elegant home. Experience the hallmarks of blissful
				living at The View Residences.
			</p>
			</span>
			</div>
		</div>
		<div class="tile double" id="abcd" style="height:410px !important;">
		<div class="tile-content image">
		<div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
			<span class="name">Location Map</span>
		</div>
		   <img src="images/property/theview_maps_new.jpg"/>
		
		</div>
		</div>
		
		
		<div class="tile" style="height:410px !important;">
		<div class="tile-content image">
		
		<section class="autoplay">
		<div >
		 <img src="images/thumbnail/property/theview/display2.jpg" alt="" style="height: 410px; width: 310px;" />           
		</div>
		<div >
		  <img src="images/thumbnail/property/theview/display3.jpg" alt="" style="height: 410px; width: 310px;"/>
		</div>
		<div >
	   <img src="images/thumbnail/property/theview/display4.jpg" alt="" style="height: 410px; width: 310px;" />
		</div>
		<div >
	   <img src="images/thumbnail/property/theview/display5.jpg" alt="" style="height: 410px; width: 310px;"/>
		</div>
		<div >
	   <img src="images/thumbnail/property/theview/display6.jpg" alt="" style="height: 410px; width: 310px;"/>
		</div>
		
		
		</section>
		</div>
		</div>
		
		
		
		
</div>

<?php include 'footer.php';?>


