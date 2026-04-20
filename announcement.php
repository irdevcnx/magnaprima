

<?php 
include("header.php");

?>

    
    <?php 
    //anouncement start
    	$showDownLoad=true;
		//Need to get the correct year
		include_once("../s/announcement_getYear.php");
		
		
		include '../s/getAllNews.php'; 
		$allnews = getFilteredNews($type_id, $cat, $dateStart, $dateEnd);
		include 'displayTabContent.php';
		
		?>
			<p class="title">ANNOUNCEMENTS</p>

		<?php include_once("../s/announcement_navi.php");?>
		<style>
		.toggler {
			margin:0px 0 25px 0;
		}
		.toggler-c{
			margin-left:-6px;
			width:92.5%;
		}
		</style> 
		<?php 
		$xheight=400;
		$xwidth=100;
		
		// requires $allnews
		// requiers $x-width
		// requiers $x-height
		
		require_once '../s/dbconn.php';
		
		if ($xheight==""){
			$xheight=400;	
		}
		if ($xwidth==""){
			$xwidth=500;
		}
		$percent = 'true';
		
		$xheightin = $xheight -100;
		$xwidthin = $xwidth - 20;

		if ($submit!=""){
			
			include "../s/announcement_display_list.php";
			echo "</div>";
		}else{
			
			include "announcement_display_tabs.php";
		}
	//anouncement end
	?>
   
<?php 
include("footer.php");
?>  