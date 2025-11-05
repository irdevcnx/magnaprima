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

	 <div class="tile half">
		<div class="tile-content image">
		<div class="tile-status3" style='' >
			<span class="name">The Avare</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			</div>
		<img src="images/property/the Avare.jpg" style='width:100%;'/>
		</div>
		</div>
		
		  <div class="web">
		<div class="tile half bg-lightBlue">
		</div>
		</div >
		<div class="ipad">
		<div class="tile half bg-lightBlue">
		</div>
		</div >
		<div class="home_back">
	<a href="javascript:history.back();"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	</a> 
		<a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                    <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
           
		
		<div class="tile triple  bg-blue" id="abc">
			<div class="tile-status1">
			<span class="name">One distinguished Icon. One distinguished location</span>
			<span class="text">
			<p >Redefining luxurious living, Magna Prima is proud to present
				The Avare - a 6-star , award winning super luxury condominium
				that is located in Kuala Lumpur's city centre.
			</p>
			<p >Superior by design and build, this 41 storey , 78-unit architectural
				masterpiece was intended to defy expectations and offer a
				private haven for urban dwellers that is like no other. Spread
				over 1.06-acres of prime real estate, the butteryflyshaped building
				utilizes low E glass for its façade and incorporates high ceilings
				with frameless glass to offer discerning owners a 360° panoramic
				view of the iconic Petronas Twin Towers and the surrounding
				lush greenery.
			</p>
			<p >From imported designer bath fittings to state-of-the-art security
				systems and advanced glass curtains, no detail was overlooked
				when ensuring that The Avare, with its GDV of RM 321 milllion
				surpassed expectations. This stunning success of a building offers
				units ranging from 3,800 sq. ft. to 7,696 sq. ft. in size.
			</p>
			</span>
			</div>
		</div>
		<div class="tile double" id="abcd">
		<div class="tile-content image">
		<div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
			<span class="name">Location Map</span>
		</div>
		   <img src="images/property/2.2_Avare-map.jpg"/>
		
		</div>
		</div>
		
		
		<div class="tile">
		<div class="tile-content image">
		
		<section class="autoplay">
		<div >
		 <img src="images/thumbnail/property/the avare/01-103a.jpg" alt="" />
		           
		</div>
		<div >
		    <img src="images/thumbnail/property/the avare/CD000794-068076.jpg" alt="" />
		</div>
		<div >
		  <img src="images/thumbnail/property/the avare/Kitchen.jpg" alt="" />
		</div>
		<div >
	   <img src="images/thumbnail/property/the avare/the Avare.jpg" alt="" />
		</div>
		
		
		</section>
		</div>
		</div>
		
		
		
		
</div>

<?php include 'footer.php';?>


