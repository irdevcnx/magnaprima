<?php 
include("header.php");
?> 
<style>
.slick-slide img {
       width: 115%;
    margin-left: -20px;
}
@media (max-width: 480px) {

#abc {

      height: 480px !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 490px !important;
}

#abcd {

      height: 230px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 520px !important;
}

#abcd {

      height: 220px !important;
}
}
</style>
<div class="container">
		<div class="tile half">
		<div class="tile-content image">
		<div class="tile-status2" style='top:21%;' >
			<span class="name">Bourlevard Business Park</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			</div>
		
		<img src="images/property/Bourlevard Business Park @ Jln Kuching.jpg"/>
		</div>
		</div>
		
		  <div class="web">
		<div class="tile half">
		</div>
		</div >
		<div class="ipad">
		<div class="tile half">
		</div>
		</div >
		<div class="home_back">
		<a href="javascript:history.back();"><div class="tile  half bg-darkBlue">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	</a> 
		<a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half bg-blue">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                    <span class="link">Home</span>
                </div>
            </div>	</a>
	</div>
		
		<div class="tile triple  bg-darkBlue" id="abc">
			<div class="tile-status1">
			<span class="name">The epitome of urban lifestyle</span>
			<span class="text">
			<p >A chic archetype of modern existence, Boulevard Business Park
			presents a flawlessly planned 3-in-1 integrated development that
			offers a host of stylish shop offices, service apartments and a
			concept retail mall with two levels of basement parking.</p>
			<p>Construction on the 10.23 acres of freehold land is expected to
			commence in 2011 and be completed in stages by 2014. The
			projected GDV for this development is tagged at RM 635 million.</p>
			<p>Connected to the city centre and the Klang Valley via a series of
			highways, this hybrid urban lifestyle development is hailed as
			heralding a new era of modern living in the mature neighborhood of
			Jalan Kuching.</p>
			<p>Click <a href='pdf/bruchures/BBP-E-Brochure July 2012.pdf' target='_blank'>here</a> to download the brochure for Boulevard Business Park.</p>
					
			</span>
			</div>
		</div>
		  <div class="web">
		<div class="tile bg-blue">
		</div>
		</div >
		<div class="ipad">
		<div class="tile bg-blue">
		</div>
		</div >
		<div class="tile">
		<div class="tile-content image">
		
		<section class="autoplay">
		<div >
		  <img src="images/thumbnail/property/boulevard business park/Boulevard Business Park_shopping mall.png" alt="" />
		           
		</div>
		<div >
		      <img src="images/thumbnail/property/boulevard business park/Boulevard Biz Park_Shop Offices.png" alt="" />
		</div>
		<div >
		   <img src="images/thumbnail/property/boulevard business park/BBP @Internal courtyard -CD5.png" alt="" />
		</div>
		<div >
	   <img src="images/thumbnail/property/boulevard business park/Bourlevard Business Park @ Jln Kuching.jpg" alt="" />
		</div>
		<div >
		    <img src="images/thumbnail/property/boulevard business park/Boulevard Business Park_serviced apartments.png" alt="" />
		</div>
		
		</section>
		</div>
		</div>
		<div class="tile triple-horizontal" id="abcd">
		<div class="tile-content image">
		<div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
			<span class="name">Location Map</span>
		</div>
			 <img src="images/property/1_Boulevard-Business-Park-map.jpg"  alt="" />
		</div>
		</div>
		
		
		
</div>

<?php include 'footer.php';?>