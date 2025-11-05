<?php
require 'header.php';

?>
<style>
@media (max-width: 480px) {
#abcde {

      margin: 10% !important;
}
#abc {

      height: 420px !important;
}
#abcd {

      height: 330px !important;
}
#abcdef {

      height: 480px !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 450px !important;
}

#abcd {

      height: 350px !important;
}

#abcdef {

      height: 450px !important;
}
#abcdefg {

      height: 180px !important;
}
}
@media (max-width: 320px) {

#abc {

      height: 500px !important;
}

#abcd {

      height: 400px !important;
}
#abcde {

      margin: 10% !important;
}
#abcdef {

      height: 400px !important;
}
}
.haizz{
height:450px;float:left;width: 320px;
}
@media (max-width: 1200px) {
.haizz{
height:auto;float:left;width: 100%;
   
}
}

</style>
<div class="container">
	<div class="home_back">
<div class="haizz" style="">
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
	</div>
            
           
            
            <div class="tile double-horizontal  bg-lightBlue" id="abc">
			<div class="tile-status1" id="abcde">
			<span class="name">Overview</span>
			<span class="text">
			<p>Magna Prima was incorporated in Malaysia on 5 December 1995 as a private limited company before subsequently being converted to a public limited company, assuming its listing status on Bursa Malaysia and adopting its present name of Magna Prima Berhad on 16 January 1997.</p>
			<p>Magna Prima Berhad is an investment holding company and through its subsidiaries, provides a diverse range of property development, building construction, trading and management services.</p>
			<p>Focussed in the Klang Valley, Magna Prima Berhad is a niche developer of integrated lifestyle themed projects that attract robust take up rates. The Group focuses on purchasing and developing pocket-sized landbanks which are located in high density areas, with easy accessibility and have a significant gross development value.</p>
			
			</span>
			</div>
		</div>
		
		
		    <div class="tile quadro  bg-darkBlue" id="abcd">
			<div class="tile-status1" style="margin: 20% 10%;" id="abcde">
			
			<span class="text">
			<p>Magna Prima's two current signature projects are <a href='the_avare_klcc.php'>The Avare</a> and <a href='the-istana.php'>The Istana, Melbourne.</a></p>
			<p>The Avare, an immaculate 6-star super luxury condominium located near KLCC, was awarded the CNBC Asia Pacific Property Award in the light rise development category. This jewel in Magna Prima's portfolio is spread over 1.06 acres of magnificently landscaped terrain and consists of one 41-storey tower that houses just two units per floor.</p>
			<p>The Istana Melbourne, a 25-storey single tower apartment located in the heart of Melbourne’s Central Business District. <br/>The building’s design, both internal and external, exudes timelessness and elegance which residents will find easy to enjoy.</p>
			
			</span>
			</div>
			</div>
			
			<div class="tile double-vertical">
		<div class="tile-content image">
	
		   <img alt="" src="images/background2.png">
		<div class="tile-status2" style=" height:30%;   top: 36%;">
			<span class="name">Company Background</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			
			</div>
		</div>
		</div>
		
		
		 <div class="tile triple bg-white" id="abcdef" style="    max-width: 960px;">
			<?php include 'property_slide.php';?>
		</div>
		
		    <div class="tile half-vertical  bg-lightBlue" id="abcdefg">
			<div class="tile-status1">
			<span class="name">Corporate Social Responsibility</span>
			<span class="text">
			<a href="csr.php">Discover ></a>
			</span>
			</div>
			</div>
			
			<div class="tile half">
		<div class="tile-content image">
	
		   <img alt="" src="images/background2.png">
		
		</div>
		</div>
		
</div>

<?php require 'footer.php';?>