<?php 
include("header.php");

echo '<p class="title">PRIMA U1</p>';
?> 
<style>
.box3 {
	background-color:#E6E6E6;
	padding: 5px;
	padding-left: 20px;
	padding-right: 20px;
	border-radius: 5px;
	float:left;
	border:1px solid #A4A4A4;
	margin-right:2px;
}
.box3:hover{
	cursor:pointer;
}
.box_c{
	display:none;
	width:99%;float:left;border:1px solid #A4A4A4;background:white;
	text-align:left;
}
.box2_img{
	width:202px;
	height:202px;
	border:1px solid #848484;
	float:left;
	margin:5px;
}

#gallery_map{ margin-left:-40px; }
#gallery_map ul { list-style: none; }
#gallery_map ul li { display: inline;}

</style>
<div style='border:0px solid black;float:left;width:670px;'>
	<div class='box3 tab1' onClick = 'view_box_content(1)'>Overview</div>
	<div class='box3 tab2' onClick = 'view_box_content(2)'>Gallery</div>
	<div class='box3 tab3' onClick = 'view_box_content(3)'>Location Map</div>
	
	<div class='box_content_1 box_c' >
		<div style='border:0px solid black; width:39%; float:left;padding:15px;padding-top:30px;'>
			
			<img src="images/property/Prima U1 Shah Alam.jpg" style='width:100%;'/>
		</div>
		<div style='border:0px solid black; width:45%; float:left;padding:15px;'>
			<div style='width:100%;float:left;padding:15px;'>
				<img src="images/property/U1 Shah Alam [Converted].jpg" style='width:40%;'/>
			</div>
			<p class="title">Building Good Ideas</p>
			<p >Prima U1 Shah Alam is a 3-in1 contemporary, chic and convenient residential and commercial development in Selangor's capital city.</p>
			<p >Spread over 4.78 acres in Section U1, its soaring twin 16-floor
				apartment towers is situated next to a 15-floor office tower that
				houses 53 first-of-its-kind SOHO suites that come with club and
				office facilities and has the biggest sky garden in the city offering
				sweeping views of Shah Alam's abundant greenery.
			</p>
			<p >The estimated GDV for Shah Alam's only contemporary urban
				subcenter is tagged at RM 140 million.
			</p>
			
		</div>
		<?php include("register_link.php");?>
	</div>
	
	<div class='box_content_2 box_c'>
		<div id="gallery">
		    <ul>
		        <li>
		            <a href="images/property/02a_orig.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/02a_orig.png"  alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/Dining Area.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/Dining Area.jpg" alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/Prima U1 Office Tower.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/Prima U1 Office Tower.png" alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/Prima U1 Shah Alam.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/Prima U1 Shah Alam.jpg"  alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/U1 Room 2.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/U1 Room 2.jpg" alt="" />
		            </a>
		        </li>
		         <li>
		            <a href="images/property/U1 Room 3.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/U1 Room 3.jpg" alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/U1 Room.jpg" title="">
		                <img src="images/thumbnail/property/prima_u1/U1 Room.jpg" alt="" />
		            </a>
		        </li>
		        
		    </ul>
		</div>
	<?php /*?>
		<div class='box2_img'>
			<img src="images/property/02a_orig.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Dining Area.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Prima U1 Office Tower.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Prima U1 Shah Alam.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/U1 Room 2.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/U1 Room 3.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/U1 Room.jpg" style='width:100%;height:100%;'/>
		</div>
	<?php */?>	
	</div>
	<div class='box_content_3 box_c' >
		<div id="gallery_map">
		    <ul>
		        <li>
		            <a href="images/property/prima_u1_map.png" title="">
		                <img src="images/property/prima_u1_map.png" style='width:94%;margin:20px;' alt="" />
		            </a>
		        </li>
		    </ul>
		</div>
		<?php /*?>
		<img src="images/property/prima_u1_map.png" style='width:94%;margin:20px;'/>
		<?php */?>
	</div>
</div>
<?php
include("footer.php");
?>      
<script>
view_box_content(1);
function view_box_content(status){
	if(status == 1){
		$(".tab1").css({"background":"#3B240B","color":"white"});
		$(".tab2").css({"background":"#E6E6E6","color":"black"});
		$(".tab3").css({"background":"#E6E6E6","color":"black"});

		$(".box_content_1").css({"display":"block"});
		$(".box_content_2").css({"display":"none"});
		$(".box_content_3").css({"display":"none"});
		
	}else if(status == 2){
		$(".tab1").css({"background":"#E6E6E6","color":"black"});
		$(".tab2").css({"background":"#3B240B","color":"white"});
		$(".tab3").css({"background":"#E6E6E6","color":"black"});

		$(".box_content_2").css({"display":"block"});
		$(".box_content_1").css({"display":"none"});
		$(".box_content_3").css({"display":"none"});
		
	}else if(status == 3){
		$(".tab1").css({"background":"#E6E6E6","color":"black"});
		$(".tab2").css({"background":"#E6E6E6","color":"black"});
		$(".tab3").css({"background":"#3B240B","color":"white"});

		$(".box_content_3").css({"display":"block"});
		$(".box_content_1").css({"display":"none"});
		$(".box_content_2").css({"display":"none"});
	}
}

</script>