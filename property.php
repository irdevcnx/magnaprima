<?php 
	include("header.php");
?>
<style>
@media (max-width: 1100px) {
#abcd{
	display:none;
}
}
@media (max-width: 480px) {

#abc {

      height: 420px !important;
}


}
@media (max-width: 360px) {

#abc {

      height: 430px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 450px !important;
}
}
</style>
<div class="container">
	
		<div class="tile half bg-blue">
		<div class="tile-content image">
		<img alt="" src="images/banner/Property.jpg">
		
		<div class="tile-status3" >
			<span class="name">Property</span>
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
            </div>	</a> 
            
            <a href="index.php"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-home.png">
                       <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
	 <a href="the-istana.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">The Istana</span>
					</div>
                    <img src="images/tn-project-theistana.jpg" />
                    </div>
            </div>	
            </a>
            
      <a href="one_sierra.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">One Sierra</span>
					</div>
                    <img src="images/tn-project-onesierra.jpg" />
                    </div>
            </div>	
            </a>
            
       <a href="the_avare_klcc.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">The Avare</span>
					</div>
                    <img src="images/tn-project-theavare.jpg" />
                    </div>
            </div>	
            </a>
     
          
            
       <a href="alam_d16.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">Alam D'16</span>
					</div>
                    <img src="images/tn-project-alamd16.jpg" />
                    </div>
            </div>	
            </a>
            
      <a href="boulevard_business_park.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">Boulevard Business Park</span>
					</div>
                    <img src="images/tn-project-boulevard.jpg" />
                    </div>
            </div>	
            </a>
            
          
         <a href="mentari.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                   <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">Mentari</span>
					</div>
                    <img src="images/tn-project-mentari.jpg" />
                    </div>
            </div>	
            </a>
            
            
              <a href="pt12.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                   <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">Magna Eco-City</span>
					</div>
                    <img src="images/tn-project-pt12.jpg" />
                    </div>
            </div>	
            </a>
            
            <a href="seri_jalil.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">Seri Jalil</span>
					</div>
                    <img src="images/tn-project-seri-jalil.jpg" />
                    </div>
            </div>	
            </a>
            
      	<a href="the_view.php">
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status" style="background-color: rgba(0, 0, 0, 0.25);">
					<span class="name">The View</span>
					</div>
                    <img src="images/tn-project-The-View.jpg" />
                    </div>
            </div>	
            </a>
           
        <div class="tile triple bg-darkBlue" id="abc" style="    height: 470px;">
        <div class="tile-status" style="padding:5%;">
					<span class="name">Register Interest</span>
					<span class="text"><?php include 'register.php';?></span>
					</div>
		</div>
            
            
</div>

<?php 
	include("footer.php");
?>

