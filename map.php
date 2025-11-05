<?php
include("header.php");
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

.metro .tile .brand, .metro .tile .tile-status1 {
    position: absolute;
    /* bottom: 0; */
    /* left: 0; */
    /* right: 0; */
    /* min-height: 29px; */
    margin: 1% 25%;
    width: 50%;
}
@media only screen and (min-width: 1110px) {
.metro .tile .brand, .metro .tile .tile-status1 {
    position: absolute;
    /* bottom: 0; */
    /* left: 0; */
    /* right: 0; */
    /* min-height: 29px; */
    margin: 1% 35%;
    width: 30%;
}
}
@media (max-width: 360px) {

#abc {

      height: 620px !important;
}

#abcd {

      height: 250px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 620px !important;
}

#abcd {

      height: 280px !important;
}
}
</style>
<div class="container">

			<div class="tile half-vertical bg-lightBlue">
			<div class="tile-content image">
			<img alt="" src=" http://magnaprima.irchartnexus.com/images/banner/Property.jpg">
			<div class="tile-status2" style="height:50%;top:25%;">
			<span class="name">Location Map</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			
			</div>
			</div>

			</div>
			
			<div class="home_back">
			  <a href="javascript:history.back();"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	
            </a>
            
           <a href="<?=$corp_link?>index.php"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-home.png">
                       <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
            <div class="tile half-vertical bg-lightBlue" id="abcd">
			<div style="text-align: left;margin-left:10px;color:white;">
<!-- 			<span class="name">REGISTERED</span> -->
			<p>&nbsp</p>
			<p>For any inquiry, please contact:</p>
			<p>Ms. Yuen Yoke Ping - Company Secretary</p>
			<p>Email: enquiry@magnaprima.com.my</p>
			<p>Tel/Fax: (03) 5022 5555 / (03) 5022 5556</p>
		
			<p>Postal Address:  Lot 4.01, Level 4, <br/>IDCC Corporate Tower, 
			<br/>Jalan Pahat L 15/L, Seksyen 15, 
			<br/>40200 Shah Alam,
			<br/>Selangor Darul Ehsan.
			</p>
		
		
			
			<br/></br/>
			
			
		</div>
           </div> 
         <div class="tile triple bg-darkBlue">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.107567371401!2d101.52332179975815!3d3.0659112045041517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xa84853ffed310fe7!2sIDCC+Shah+Alam!5e0!3m2!1sen!2s!4v1482110838490" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
            </div>	   
            
            
            



<?php
include("footer.php");
?>


