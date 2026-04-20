<?php 
include("header.php");
?>   
<p class="title">STOCK CHART</p>  
<?php 
echo "<div id='image_holder'>";
	$iwidth=645;
	$iheight=550;
	$companyImage = "5916";
	$companyMarket=2;
	include("../s/icharts.php");
	echo "<img src='images/banner_22.png' width='645' align='left' />";
echo "</div>";

?>
     
    
<?php
include("footer.php");
?>    
