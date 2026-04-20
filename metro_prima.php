<?php 
include("header.php");

echo "<p class='title'>METRO PRIMA</p>";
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

/* jQuery lightBox plugin - Gallery style */
#gallery {
	border:0px solid black;
	margin-left:-25px;
}
#gallery ul { list-style: none; }
#gallery ul li { display: inline;}
#gallery ul img {
	width:202px;
	height:202px;
	border:1px solid #848484;
}
#gallery ul a:hover img {
	
	color: #fff;
}
#gallery ul a:hover { }
#gallery ul li a{ text-decoration:none;}

#gallery_map{ margin-left:-40px; }
#gallery_map ul { list-style: none; }
#gallery_map ul li { display: inline;}
.subtitle{
	border:0px solid black;
	float:left;
	width:30.5%;
	text-align:center;
	padding:5px;
	padding-bottom:10px;
	font-family: "Lucida Grande", "Lucida Sans Unicode", sans-serif;
	font-size: 11px;
	font-weight:normal;
}
</style>
<div style='border:0px solid black;float:left;width:670px;'>
	<div class='box3 tab1' onClick = 'view_box_content(1)'>Overview</div>
	<div class='box3 tab2' onClick = 'view_box_content(2)'>Gallery</div>
	<div class='box3 tab3' onClick = 'view_box_content(3)'>Location Map</div>
	
	<div class='box_content_1 box_c' >
		<div style='border:0px solid black; width:100%; float:left;padding:15px;padding-top:30px;'>
			<img src="images/property/3_Aerial-view_metro-prima-projects.jpg" style='width:96%;'/>
		</div>
		<div style='width:100%;float:left;padding:15px;'>
			<img src="images/property/Metro Prima logo.jpg" style='width:30%;'/>
		</div>
		<div style='border:0px solid black; width:96%; float:left;padding:15px;'>
			<p >The vibrant township of Metro
				Prima is spread over 89 acres
				and is home to more than
				4,500 units of commercial and
				low medium cost apartments.
				The project's GDV is tagged at
				RM 508 million.</p>
		</div>
		<?php include("register_link.php");?>
	</div>
	<div class='box_content_2 box_c'>
	<div id="gallery">
	    <ul>
	        <li>
	            <a href="images/property/Casa Magna.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Casa Magna.jpg" width="72" height="72" alt="" />	
	            	
	            </a>
	 
	        </li>
	        <li>
	            <a href="images/property/Casa Prima.JPG" title="">
	                <img src="images/thumbnail/property/metro prima/Casa Prima.png" width="72" height="72" alt="" />
	            	
	            </a>
	          
	        </li>
	        <li>
	            <a href="images/property/Mutiara Magna.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Mutiara Magna.jpg" width="72" height="72" alt="" />
	           		
	            </a>
	          
	        </li>
	        
	        <li>
	         	<div class='subtitle'>Casa Magna</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Casa Prima</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Mutiara Magna</div>
	        </li>
	         
	        <li>
	            <a href="images/property/Pelangi Magna 2.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Pelangi Magna 2.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	        
	        <li>
	            <a href="images/property/Plaza1.JPG" title="">
	                <img src="images/thumbnail/property/metro prima/Plaza1.JPG" width="72" height="72" alt="" />
	            </a>
	        </li>
	         <li>
	            <a href="images/property/Pusat Niaga Metro Prima.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Pusat Niaga Metro Prima.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	        <li>
	         	<div class='subtitle'>Pelangi Magna</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Plaza Prima</div>
	        </li>
	        <li>
	         	<div class='subtitle'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pusat Niaga Metro Prima</div>
	        </li>
	        
	        
	        <li>
	            <a href="images/property/Pusat Niaga Permata Magna.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Pusat Niaga Permata Magna.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	        <li>
	            <a href="images/property/Sinar Magna2.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Sinar Magna2.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	        
	         <li>
	            <a href="images/property/Suria Magna 3.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Suria Magna 3.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	        <li>
	         	<div class='subtitle'>Pusat Niaga Permata Magna</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Sinar Magna</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Suria Magna</div>
	        </li>
	         <li>
	            <a href="images/property/Vista_apartment_816 units copy.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Vista_apartment_816 units copy.jpg" width="72" height="72" alt="" />
	            </a>
	        </li>
	         <li>
	            <a href="images/property/Aerial-view_metro-prima-projects.jpg" title="">
	                <img src="images/thumbnail/property/metro prima/Aerial-view_metro-prima-projects.png" width="72" height="72" alt="" />
	            </a>
	        </li>
	        <li >
	        	<div style='width:202px;'></div>
	        </li>
	        <li>
	         	<div class='subtitle'>Vista Apartment</div>
	        </li>
	        <li>
	         	<div class='subtitle'>Aerial View Metro Prima</div>
	        </li>
	        <li>
	         	<div class='subtitle'></div>
	        </li>
	    </ul>
	</div>
	<?php /*?>
		<div class='box2_img'>
			<img src="images/property/Casa Magna.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Casa Prima.JPG" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Mutiara Magna.jpg" style='width:100%;height:100%;'/>
		</div>
		
		<div class='box2_img'>
			<img src="images/property/Pelangi Magna 2.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Plaza1.JPG" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Pusat Niaga Metro Prima.jpg" style='width:100%;height:100%;'/>
		</div>
		
		<div class='box2_img'>
			<img src="images/property/Pusat Niaga Permata Magna.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Sinar Magna2.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Suria Magna 3.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Vista_apartment_816 units copy.jpg" style='width:100%;height:100%;'/>
		</div>
		<div class='box2_img'>
			<img src="images/property/Aerial-view_metro-prima-projects.jpg" style='width:100%;height:100%;'/>
		</div>
	<?php */?>	
	</div>
	<div class='box_content_3 box_c' >
		<div id="gallery_map">
		    <ul>
		        <li>
		            <a href="images/property/Aerial-view_metro-prima-projects.jpg" title="">
		                <img src="images/property/Aerial-view_metro-prima-projects.jpg" style='width:94%;margin:20px;' alt="" />
		            </a>
		        </li>
		    </ul>
		</div>
		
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