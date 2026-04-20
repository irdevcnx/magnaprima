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

      height: 520px !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 525px !important;
}

#abcd {

      height: 220px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 570px !important;
}

#abcd {

      height: 200px !important;
}
}
</style>
<div class="container">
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
              <div class="web">
		<div class="tile half bg-blue">
		</div>
		</div >
		<div class="ipad">
		<div class="tile half bg-blue">
		</div>
		</div >
            <div class="tile half">
		<div class="tile-content image">
		<div class="tile-status3" style='' >
			<span class="name">One Siera</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			</div>
		<img src="images/property/One Sierra_22x80_090829_v2.jpg" />
		</div>
		</div>
		
		<div class="tile triple  bg-blue" id="abc">
			<div class="tile-status1">
			<span class="name">Selayang's Premier Location Away from the Hustle & Bustle</span>
			<span class="text">
			<p>Standing majestically against the backdrop of the Lagong Hills Forest
			Reserve, the RM198 million One Sierra offers a limited number of charming
			homes in a low density enclave that is nod to the needs of modern living.</p>
			<p >Meticulously designed for optimum functionality, One Sierra is being
			developed based on a detailed site planning roadmap to ensure that all
			your needs within and beyond the community are met.</p>
			<p >From exceptional planning to fuss free designs, landscaped streets and
			spacious roads to clubhouse facilities and 24 hour security, the developers
			have left no stone unturned in our pursuit to create an idyllic paradise that
			can be your home.</p>
			<p >Discover a new reality in the suburb of Selayang.</p>
			<p >That's our promise at One Sierra.</p>
			</span>
			</div>
		</div>
		<div class="tile double" id="abcd">
		<div class="tile-content image">
		<div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
			<span class="name">Location Map</span>
		</div>
		 <img src="images/property/1 sierra map.jpg" />
		
		</div>
		</div>
		
		
		<div class="tile">
		<div class="tile-content image">
		
		<section class="autoplay">
		<div >
		    <img src="images/thumbnail/property/one sierra/0 Lot Garden Villa_36x80_091029.jpg" alt="" />
		           
		</div>
		<div >
		        <img src="images/thumbnail/property/one sierra/GARDEN.jpg"  alt="" />
		</div>
		<div >
		   <img src="images/thumbnail/property/one sierra/One Sierra_22x75_091029_v1.png"  alt="" />
		</div>
		<div >
	     <img src="images/thumbnail/property/one sierra/pro3072338.png"  alt="" />
		</div>
		<div >
		     <img src="images/thumbnail/property/one sierra/One Sierra_22x80_090829_v2.jpg" alt="" />
		</div>
		<div>
		  <img src="images/thumbnail/property/one sierra/pro744311.jpg"  alt="" />
		</div>
		
		</section>
		</div>
		</div>
		
		  <div class="web">
		<div class="tile bg-darkBlue">
		</div>
		</div >
		<div class="ipad">
		<div class="tile bg-darkBlue">
		</div>
		</div >
		
		
		
</div>

<?php include 'footer.php';?>