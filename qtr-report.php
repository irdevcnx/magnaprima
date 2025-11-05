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

$qtr_report = array(
			   "qr_20120331.pdf",

			   "qr_20111231.pdf",
			   "qr_20110930.pdf",
			   "qr_20110630.pdf",
			   "qr_20110331.pdf",

 			   "qr_20101231.pdf",
			   "qr_20100930.pdf",
			   "qr_20100630.pdf",
			   "qr_20100331.pdf",

			   "qr_20091231.pdf",
			   "qr_20090930.pdf",
               "qr_20090630.pdf",
			   "qr_20090331.pdf",

			   "qr_20081231.pdf",
			   "qr_20080930.pdf",
			   "qr_20080630.pdf",
			   "qr_20080331.pdf",

			   "qr_20071231.pdf",
			   "qr_20070930.pdf",
			   "qr_20070630.pdf",
			   "qr_20070331.pdf",

 			   
); 
$year1 = '2011';
echo '<p class="title">QUARTERY REPORTS</p>';
//echo "<div style='width:100%;margin-bottom:10px;' class='content_title'>Quartery Reports</div>";
for($i=0; $i<count($qtr_report); $i++){
	
	if( is_odd($i) )
	{
	  $color = '#F2F2F2';
	}
	else
	{
	  $color = '#E6E6E6';
	}
	
	$pieces1 = explode("_", $qtr_report[$i]);
	$pdf_link = $qtr_report[$i];
	
	$pieces2 = explode(".", $pieces1[1]);
	$date1 =  $pieces2[0];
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
				echo "<td width='420'>Financial Period</td>";
				echo "<td width='220' colspan='2'>Download</td>";
			echo "</tr>";
			
			echo "<tr style='background:$color'>";
				echo "<td>Quarterly report for the financial period ended ".$DateOfRequest."</td>";
				$filename = 'pdf/'.$qtr_report[$i];
				$bytes = filesize($filename);
				echo "<td>";
					
						echo "<img src='images/ar_pdf.png' width='20' height='22'></img>";
						echo "<td>";
							echo "<a href='$filename' target='_blank'>Financial Statement (".returnFileSize($bytes).")</a>";
						echo "</td>";
					
				echo "</td>";
			echo "</tr>";
	}else{
		
		
		if($year1 != $year){
			echo "</table>";
		}else{
			echo "<tr style='background:$color'>";
				echo "<td>Quarterly report for the financial period ended ".$DateOfRequest."</td>";
				$filename = 'pdf/'.$qtr_report[$i];
				$bytes = filesize($filename);
				echo "<td>";
					
						echo "<img src='images/ar_pdf.png' width='20' height='22'></img>";
						echo "<td>";
							echo "<a href='$filename' target='_blank'>Financial Statement (".returnFileSize($bytes).")</a>";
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