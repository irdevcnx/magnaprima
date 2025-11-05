<?
// requires $allnews
// requiers $x-width
// requiers $x-height

function is_odd( $int )
{
  return( $int & 1 );
}

require_once '../s/dbconn.php';

//if ($xheight==""){
	//$xheight=400;	
//}
$xwidth = '96';
if ($xwidth==""){
	$xwidth=500;
}
$xheight = 100;
//$xheightin = $xheight -100;
$xwidthin = $xwidth - 20;


$nn= array('12','11','10','09','08','07','06','05','04','03','02','01');
$nn_date= array('Dec','Nov','Oct','Sep','Aug','Jul','Jun','May','Apr','Mar','Feb','Jan');
/*
if (count($allnews["yearArray"]==1){
	$oneyear=0;
}
*/

if ($year!=""){
?>
<div style="margin-top:-15px; width:96.5% ; background-color:#3B240B; padding:5px;color:white;">
            Below are the Announcements Releases of <?=$year?>. 
</div>
	<br/><div id="tabView1"  >
        <? for ($i=0; $i<12; $i++){
				
				if (count($allnews[$year][$nn[$i]]) > 0){	
				?>
				
				<div class="dhtmlgoodies_aTab" id="dhtmlgoodies_aTab" style='width:655px;margin-left:-7px;'>
				<?php 	//echo "<br>:$year $i:" .count($allnews[$year][$nn[$i]]);
				
				tabContent($allnews[$year][$nn[$i]]);	
				//echo "1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>1<br/>";
				?>  
				</div>
			<? 
				$nn_list[]=$i;
				}
        }
    
        ?>
        </div>
        <script type="text/javascript">	
       	<? 
       		$xheight = 100;
			$unit = "+'%'";
		?>
        
		initTabs('tabView1',Array(<?
		foreach ($nn_list as $i => $value) {
			echo "'".$nn_date[$nn_list[$i]]	."'";
			
			if ($i!=count($nn_list)-1){
				echo ",";
			}
		}
		?>),0,<?=$xwidth?>+"%",<?=$xheight?><?=$unit?>);
	
    </script>
    <?
    }else{
		 ?>
         <div class="squaresmall" style="width:98%; background:#EEEEEE;"> - There are no announcements for this year - </div>
         <?
	}
	?><br />
<br /><br />

