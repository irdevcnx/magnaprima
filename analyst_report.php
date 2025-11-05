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
.qtr_table{
	border-collapse:collapse;
}
.qtr_table tr td{
	border:1px solid white;
}
</style>
<?php 

function returnFileSize($fileSize) {
    switch ($fileSize) :
        case ($fileSize < 1024):
            return $fileSize.' <b>Bit</b>';
        case ($fileSize > 1024 && $fileSize < 1048576):
            return round($fileSize/1024, 0).' <b>Kb</b>';
        case ($fileSize > 1048576 && $fileSize < 1073741824):
            return round($fileSize/1048576, 0).' <b>Mb</b>';
        case ($fileSize > 1073741824 && $fileSize < 1099511627776 ):
            return round($fileSize/1073741824, 0).' <b>Gb</b>';
        case ($fileSize > 1099511627776 && $fileSize < 1125899906842624):
            return round($fileSize/1099511627776, 0).' <b>TB</b>';
        case ($fileSize > 1125899906842624):
            return round($fileSize/1125899906842624, 0).' <b>PB</b>';
        default:
            return $fileSize;
    endswitch;
}
function is_odd( $int )
{
  return( $int & 1 );
}


echo '<p class="title">ANALYST REPORTS</p>';

$stack = array(

				array("magna4Q11.pdf","20120223", "4QFYDec2011 Results"),
				
				array("Magna2Q11_Asia Analytica_pre-lim report_290811.pdf","20110829", "2QFYDec2011 Results"),
				array("Magna1Q11_Asia Analytica_250511.pdf","20110525", "1QFYDec2011 Results"),
				array("Recommend buy_initiation report_Insider Asia_270411.pdf","20110427", "Recommend buy initiation report Insider Asia"),
					
				array("Suspending coverage_Standard & Poors_020710.pdf","20100602", "Suspending coverage Standard & Poors"),
				array("Retain Buy_Standard & Poor_010610.pdf","20100601", "Retain Buy Standard & Poor"),
				array("Poor first quarter due to new launch delays_Affin_270510.pdf","20100527","Poor first quarter due to new launch delays Affin"),
				array("The Gem Under The Radar Screen_RHB_080310.pdf","20100308", "The Gem Under The Radar Screen RHB"),
				array("Raise to Buy_4th Q Results_S&P_260210[1].pdf","20100226", "Raise to Buy 4th Q Results S&P"),
				array("Below, new projects lined up_Affin_250210.pdf","20100225", "Below, new projects lined up Affin"),
				array("Adjusting for 1 into 4 share split_ Affin_200110.pdf","20100120", "Adjusting for 1 into 4 share split Affin"),
				
				array("Acquiring another piece of land in Bukit Jalil_Affin_111209.pdf","20091211", "Acquiring another piece of land in Bukit Jalil Affin"),
				array("Acquiring another piece of land in Bukit Jalil_Affin_posted online on 3 March 2010.pdf","20091211", "Acquiring another piece of land in Bukit Jalil Affin posted online"),
				array("3Q09_Results_Standard and Poors_Maintain_Hold_261109.pdf","20091126", "3Q09 Results Standard and Poors Maintain Hold"),
				array("Below, losses in 3QFY09_Affin_251109.pdf","20091125", "Below, losses in 3QFY09 Affin"),
				array("Proposed acquisition of land in Daerah Gombak_Affin_160709.pdf","20090716", "Proposed acquisition of land in Daerah Gombak Affin"),
				array("Ho Hup withdrew resolution to sell land_Affin_090709.pdf","20090709", "Ho Hup withdrew resolution to sell land Affin"),
				array("1Q09_S&P_280509.pdf","20090528", "1Q09 S&P"),
				array("Slow 1QFY09 but should catch up_Affin_250509.pdf","20090525", "Slow 1QFY09 but should catch up Affin"),
				array("Acquiring prime land for development_Affin_240309.pdf","20090324", "Acquiring prime land for development Affin"),
				array("4Q_Above expectations_Affin_200209.pdf","20090220", "4Q Above expectations Affin"),
				
				
				array("3Q08 Results_S&P_211108.pdf","20081121", "3Q08 Results S&P"),
				array("3Q_Below expectations, target price cut_Affin_211108.pdf","20081121", "3Q Below expectations, target price cut Affin"),
				array("2Q08 Results_S&P_250808.pdf","20080825", "2Q08 Results S&P"),
				array("1Q08 Results_S&P_260508.pdf","20080526", "1Q08 Results S&P"),
				array("Results Note - 1QFY08_Affin_230508.pdf","20080523", "Results Note - 1QFY08 Affin"),
				array("MPB Posted Strong Performance in 2007_Standard&Poors_070508.pdf","20080507", "MPB Posted Strong Performance in 2007 Standard&Poors"),
				array("Turnaround continues_Affin_310308.pdf","20080331", "Turnaround continues Affin"),
				
		       );


/*
echo "<br/><table id='analyst_report' cellpadding='7'>";
	echo "<tr>";
		echo "<th>Date</th>";
		echo "<th>Report</th>";
	echo "</tr>";
	for($i = 0; $i<=count($stack); $i++){
		
		$color = '';
		if( $i&1 )
		{
		  $color = '#FAFAFA';
		}
		else
		{
		  $color = '#F2F2F2';
		}
		
		$date1 =  $stack[$i][1];
		$year = substr($date1, 0, 4);
		$mth = substr($date1, 4, -2);
		$day = substr($date1, 6, 7);
		$date2 = $year.'-'.$mth.'-'.$day;
		
		$DateOfRequest = date("d F Y", strtotime($date2));  
		if($year!=''){
		$filename =	'pdf/analyst_report/'.$stack[$i][0];
		
		echo "<tr style='background:$color;'>";
			echo "<td width='200'>".$DateOfRequest."</td>";
			echo "<td><a href='$filename' target='_blank'>".$stack[$i][2]."</a></td>";
		echo "</tr>";
		}
	}
echo "</table><br/>";
*/
$year1 = '2012';

for($i=0; $i<count($stack); $i++){

	if( is_odd($i) )
	{
	  $color = '#E6E6E6';
	}
	else
	{
	  $color = '#F2F2F2';
	}
	
	$date1 =  $stack[$i][1];
	$year = substr($date1, 0, 4);
	$mth = substr($date1, 4, -2);
	$day = substr($date1, 6, 7);
	$date2 = $year.'-'.$mth.'-'.$day;
	
	$DateOfRequest = date("d F Y", strtotime($date2));  
	
	if($year1 != $year || $i == 0){
		
		echo "<table border='0' style='margin-bottom:2px;' >";
			echo "<tr>";
				echo "<td colspan='2' style='font-weight:900;'><br/>".$year."</td>";
			echo "</tr>";
		echo "</table>";
		
		echo "<table border='0' style='margin-bottom:10px;width:645px;' class='qtr_table' cellpadding='5' >";
			echo "<tr style='text-align:center; background:#0B3B0B;color:white;font-weight:500;'>";
				echo "<td width='520'>Report</td>";
				echo "<td width='100' colspan='2'>Download</td>";
			echo "</tr>";
			
			echo "<tr style='background:$color'>";
				echo "<td>".$stack[$i][2]."</td>";
				$filename =	'pdf/analyst_report/'.$stack[$i][0];
				$bytes = filesize($filename);
				echo "<td>";
					
						echo "<img src='images/ar_pdf.png' width='20' height='22'></img>";
						echo "<td width='100'>";
							echo "<a href='$filename' target='_blank'>Report (".returnFileSize($bytes).")</a>";
						echo "</td>";
					
				echo "</td>";
			echo "</tr>";
	}else{
		
		
		if($year1 != $year){
			echo "</table>";
		}else{
			echo "<tr style='background:$color'>";
				echo "<td>".$stack[$i][2]."</td>";
				$filename =	'pdf/analyst_report/'.$stack[$i][0];
				$bytes = filesize($filename);
				echo "<td>";
					
						echo "<img src='images/ar_pdf.png' width='20' height='22'></img>";
						echo "<td width='100'>";
							echo "<a href='$filename' target='_blank'>Report (".returnFileSize($bytes).")</a>";
						echo "</td>";
					
				echo "</td>";
			echo "</tr>";
		}
	}
	$year1 = $year;
	
}
echo "</table>";


include("footer.php");

?>