<?php 
include("header.php");

echo '<p class="title">MAGNA VILLE</p>';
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
	width:308px;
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
		<div style='border:0px solid black; width:100%; float:left;padding:15px;padding-top:30px;'>
			<img src="images/property/Entrance_Statement_Poster_1.jpg" style='width:96%;'/>
		</div>
		<div style='width:100%;float:left;padding:15px;'>
			<img src="images/property/MagnaVille logo.jpg" style='width:30%;'/>
		</div>
		<div style='border:0px solid black; width:96%; float:left;padding:15px;'>
			<p class="title">Be a Part of a Vibrant Community</p>
			<p >Spread over 23,1 acres, Magna Ville comprises three blocks of 22-storey condomuniums, with built-up inits ranging from 915 sg ft. to 1,259 sq. ft. each. The residence comes equipped with indoor and outdoor sports and recreational facillities.</p>
			<p >With a GDV of RM209 million, Magna Ville with its residential blocks and clubhouse facilities paves the way for a new lifestyle in the neighborhood.</p>
			
		</div>
		<?php include("register_link.php");?>
	</div>
	<div class='box_content_2 box_c'>
		<div id="gallery">
		    <ul>
		        <li>
		            <a href="images/property/Bedroom.jpg" title="">
		                <img src="images/thumbnail/property/magna ville/Bedroom.jpg" alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/CD000794-084318.jpg" title="">
		                <img src="images/thumbnail/property/magna ville/CD000794-084318.jpg" alt="" />
		            </a>
		        </li>
		        <li >
		            <a href="images/property/CD000794-084372.jpg" title="" >
		                <img src="images/thumbnail/property/magna ville/CD000794-084372.jpg" alt="" />
		            </a>
		        </li>
		      <li>
		            <a href="images/property/Club House_hires.jpg" title="">
		                <img src="images/thumbnail/property/magna ville/Club House_hires.png" alt="" />
		            </a>
		        </li>
		        <li >
		            <a href="images/property/Entrance_Statement_Poster_1.jpg" title="" >
		                <img src="images/thumbnail/property/magna ville/Entrance_Statement_Poster_1.png" alt="" />
		            </a>
		        </li>
		        <li>
		            <a href="images/property/Dining & Kitchen.jpg" title="">
		                <img src="images/thumbnail/property/magna ville/Dining & Kitchen.jpg"  alt="" />
		            </a>
		        </li>
		        
		    </ul>
		</div>
	<?php /*?>
		<div class='box2_img'>
			<img src="images/property/Bedroom.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/CD000794-084318.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/CD000794-084372.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Club House_hires.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Entrance_Statement_Poster_1.jpg" style='width:100%;height:100%;'/>
		</div>
		<div style='float:left;width:308px;margin:5px;'>
			<img src="images/property/Dining & Kitchen.jpg" style='border:1px solid #848484;width:100%;'/>
		</div>
	<?php */?>
	</div>
	<div class='box_content_3 box_c' >
		<div id="gallery_map">
		    <ul>
		        <li>
		            <a href="images/property/Magna Ville location map.jpg" title="">
		                <img src="images/property/Magna Ville location map.jpg" style='width:60%;margin:20px;margin-left:20%;' alt="" />
		            </a>
		        </li>
		    </ul>
		</div>
		<?php /*?>
		<img src="images/property/Magna Ville location map.jpg" style='width:68%;margin:20px;'/>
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