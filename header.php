<?php include 'ini.inc.php';
include 'link.php';
include 'function.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo title();?></title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="robots" content="NOODP, NOYDIR">
<meta name="description" content="">
<meta property="og:type" content="website">
<meta property="og:url" content="">
<meta property="og:title" content="">
<meta property="og:description" content="">
<meta property="og:image" content="">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
<link href="css/metro-bootstrap.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
    <link href="css/metro-bootstrap-responsive.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="./slick/slick.css">
<link rel="stylesheet" type="text/css" href="css/menu.css">
  <link rel="stylesheet" type="text/css" href="./slick/slick-theme.css">

  <style type="text/css">
  	* {
      box-sizing: border-box;
    }
    .slider {
        width: 75%;
     	margin:auto;
    }

    .slick-slide {
      margin: 0px 20px;
    }

    .slick-slide img {
      width: 100%;
    }

    .slick-prev:before,
    .slick-next:before {
        color: black;
    }
    
    .fancybox-skin {
	position: relative;
	background: grey;
	font-family: 'RobotoLight', Arial, Helvetica, sans-serif;
	font-size: 17px;
	/*font-weight: bold;*/
	color:white;
	line-height: 20px;
	text-align: justify;
	text-shadow: none;
	-webkit-border-radius: 4px;
	-moz-border-radius: 4px;
	border-radius: 4px;
}
    
  </style>

</head>
<script type="text/javascript">



function funtah(no) {
for (var i=0; i <20; i++){
		if (no==i){
	$(".viewmore_"+no).slideToggle();
 
  
	}
		else{
		$(".viewmore_"+i).hide();
		}
	
}
}
</script>
<body class="metro">
<div id='cssmenu'>
		<ul>
		   <li class='has-sub'><a href='<?=$co_link?>index.php' id="index"><span>Home</span></a></li>
		   <li class='has-sub'><a class="show_hide_1" onclick="javascript:funtah('1');" ><span>About Us</span></a>
		      <ul class="viewmore_1" style="display: none;">
		       <li><a href="<?=$co_link?>company_background.php">Company Background</a></li>
		         <li><a href="<?=$co_link?>corporate-structure.php">Corporate Structure</a></li>
				  <li><a href="<?=$co_link?>bod.php">Board of Directors</a></li>
				    <li><a href="<?=$co_link?>achievements.php">Achievements</a></li>
				      <li><a href="<?=$co_link?>csr.php">CSR</a></li>
																						
		      </ul> 
		   </li>
		   <li class='has-sub'><a class="show_hide_7" onclick="javascript:funtah('7');" ><span>Corporate Governance</span></a>
		      <ul class="viewmore_7" style="display: none;">
		       <li><a href="<?=$co_link?>doc/Board Charter.pdf" target="_blank">Board Charter</a></li>
		         <li><a href="<?=$co_link?>doc/The Term of Reference of the Audit Committee.pdf" target="_blank">The Term of Reference of the Audit Committee</a></li>
				  <li><a href="<?=$co_link?>doc/The Terms of Reference of the Nomination Committee.pdf" target="_blank">The Terms of Reference of the Nomination Committee</a></li>
				   
																						
		      </ul> 
		   </li>
		   <li class='has-sub'><a class="show_hide_2" onclick="javascript:funtah('2');"  ><span>Investor Relations</span></a>
		      <ul class="viewmore_2" style="display: none;">
		    	  <li><a href="<?=$ir_link?>ir_home.php" >IR Home</a></li>
		         <li><a href="<?=$ir_link?>corp_governance.php" >Corporate Governance</a></li>
				 <li><a href="<?=$ir_link?>annual-report.php" >Financial Information</a></li>
				  <li><a href="<?=$ir_link?>interactivechart.php" >Information/Tools</a></li>
				   <li><a href="<?=$ir_link?>announcement.php" >Announcements</a></li>	
				 <li><a href="<?=$ir_link?>email.php" >Information Request</a></li>															
		      </ul> 
		   </li>
		   <li class='has-sub'><a href="<?=$co_link?>property.php"><span>Property</span></a></li>
		   <li class='has-sub'><a class="show_hide_3" onclick="javascript:funtah('3');" ><span>Construction</span></a>
		      <ul class="viewmore_3" style="display: none;">
		         <li><a href="<?=$co_link?>about_us.php">About Us</a></li>
				 <li><a href="<?=$co_link?>construction_the_avare.php">Residential & Commercial Developement</a></li>
				  <li><a href="<?=$co_link?>leisure_developement.php">Civil Engineering</a></li>															
		      </ul> 
		   </li>
		  <li class='has-sub'><a class="show_hide_4" onclick="javascript:funtah('4');"  ><span>Other Services</span></a>
		      <ul class="viewmore_4" style="display: none;">
		         <li><a href="<?=$co_link?>property_management.php">Property Management</a></li>
				 <li><a href="<?=$co_link?>trading.php">Trading</a></li>
				 												
		      </ul> 
		   </li>
		    <li class='has-sub'><a class="show_hide_5" onclick="javascript:funtah('5');"  ><span>Media Room</span></a>
		       <ul class="viewmore_5" style="display: none;">
		         <!-- <li><a href="<?=$co_link?>news_clipping.php">News Clippings</a></li> -->
				 <li><a href="<?=$co_link?>press_kit.php">Press Kit</a></li>
				 												
		      </ul> 
		   </li>
		   <li class='has-sub'><a href="<?=$co_link?>career.php"><span>Career</span></a></li>
		   <li class='has-sub'><a class="show_hide_6" onclick="javascript:funtah('6');" ><span>Contact Us</span></a>
		       <ul class="viewmore_6" style="display: none;">
		         <li><a href="<?=$co_link?>map.php">Location Map</a></li>
				 <li><a href="<?=$co_link?>feedback.php">Feedback</a></li>
				 	<li><a href="<?=$co_link?>land.php">Land Proposals</a></li>											
		      </ul> 
		   </li>
		</ul>
</div>			


<?php require 'left_menu.php';?>


