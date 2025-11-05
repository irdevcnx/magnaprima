<?php
function is_odd1( $int )
{
  return( $int & 1 );
}
$_SESSION[i]='1';
function listContent($monthEvent, $count = 1, $w=750,$h=450)
{
	
	if($monthEvent != "") {
		
		foreach($monthEvent as $temp) {
			$id 		= $temp['ID'];
			$title 		= $temp['Title']; 	
			$url 		= $temp['URL']; 	
			$attachment = $temp['Attachment'];
			$day 		= $temp['Day']; 	
			$monthNum 	= $temp['Month Num'];
			$monthFull 	= $temp['Month Full']; 
			$year 		= $temp['Year']; 
			$type 		= $temp['Type'];
			$description= $temp['Description'];
			$datestart= $temp['DateStart'];
			$typename 	= checkTypeNameId($type);
			
			if( is_odd1($_SESSION[i]) )
			{
			  $color = '#F2F2F2';
			}
			else
			{
			  $color = '#E6E6E6';
			}
			
?>
<table border='0' style='background:<? echo $color;?>'class="events<?=($count%2==0)?"even":"odd"?>_m" width="100%" border="0" cellspacing="3" cellpadding="3">
                <tr >
                    <td width="5" valign="top"><img src="images/orange_arrow.gif" border="0"></td>
                    <td align="left">
                    <? 
						//Announcement
						if ($type == 1 ){ 
							//if($url != "") {?>
							<b><? echo "<font size=1>$_SESSION[i] $day $monthFull $year  </font>"; ?></b><br />

                           
							<?
							
								echo "<A title=\"$typename News on $day $monthFull $year\" href=\"onenew.php?id=$id&type=$typename\" >$title</A>"; 
					//		}
							/*
							else {
								$str_time="j F Y";
								
								echo "<b>".date($str_time,strtotime($datestart)) ."</b><br>";
								echo "<A title=\"$typename News on $day $monthFull $year\" href=\"onenew.php?id=$id&type=$typename\" rel=\"gb_pageset[search_sites]\">$title</A>"; 
							}
							*/
						}
                        // Events
                        else if ($type == 4 ){
                        	//added by CN
                        	//if ($notion) {
								$str_time="d F Y";
                        	//}
							//else{
							//	$str_time="j F Y g:i a";
							//}
								
							echo "<b>".date($str_time,strtotime($datestart)) ."</b><br>".  $title . "<br>";
							echo $description;
							
						}
					?>
                    </td>
                    <td width="40"align="right" valign="top">
<?php
					if(is_array($attachment)) {
						for($i = 0; $i < count($attachment); $i++) {
							echo "<nobr><A href=\"website_HTML/attachments/".$attachment[$i]['Link'].".".$attachment[$i]['Type']."\" ";
							if($attachment[$i]['Desc'] != "")
								echo $attachment[$i]['Desc'];
							echo ">";
							if(strtolower($attachment[$i]['Type']) == "pdf") {
								echo "<img src='../s/images/pdf.gif' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "doc") {
								echo "<img src='../s/images/doc.png' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "xls") {
								echo "<img src='../s/images/xls.png' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "txt") {
								echo "<img src='../s/images/txt.png' border='0'>";
							}								
							else {
								echo "<img src='../s/images/web.png' border='0'>";
							}
							echo "</A> </nobr>";
						}
					}
?>                    </td>
                </tr>
            </table>
<?php 

			$attachment = "";
			if($count == 1){
	  			$count++;
			}
			elseif($count == 2) {
				$count = 1;
			}
			$_SESSION[i]++;
		}
	}
	else {
		echo 'There is no events in this month';
	}
	
	return $count;
}

function tabContent($monthEvent, $count = 1, $w=750,$h=450)
{
	if($monthEvent != "") {
		
		if($_SESSION['num'] == 1){
			$num = 2;
		}else{
			$num = 1;
		}
		
		$_SESSION['num'] = $num;
		foreach($monthEvent as $temp) {
			$id 		= $temp['ID'];
			$title 		= $temp['Title']; 	
			$url 		= $temp['URL']; 	
			$attachment = $temp['Attachment'];
			$day 		= $temp['Day']; 	
			$monthNum 	= $temp['Month Num'];
			$monthFull 	= $temp['Month Full']; 
			$year 		= $temp['Year']; 
			$type 		= $temp['Type'];
			$description= $temp['Description'];
			$datestart= $temp['DateStart'];
			$typename 	= checkTypeNameId($type);
			
		  	if( $num&1 )
			{
			  $color = '#F2F2F2';
			}
			else
			{
			  $color = '#E6E6E6';
			}
		
		
?>
<table style="background:<?php echo $color;?>" class="events<?=($count%2==0)?"even":"odd"?>_m" width="100%" border="0" cellspacing="3" cellpadding="3">
                <tr >
                    <td width="10" valign="top"><img src="images/orange_arrow.gif" border="0"></td>
                    <td align="left">
                    <? 
						//Announcement
						if ($type == 1 ){ 
							//if($url != "") {?>
							<b><? echo $day.' '.$monthFull.' '.$year; ?></b><br>
							
							<?
							
								echo "<A title=\"$typename News on $day $monthFull $year\" href=\"onenew.php?id=$id&type=$typename\" >$title</A>"; 
					//		}
							/*
							else {
								$str_time="j F Y";
								
								echo "<b>".date($str_time,strtotime($datestart)) ."</b><br>";
								echo "<A title=\"$typename News on $day $monthFull $year\" href=\"onenew.php?id=$id&type=$typename\" rel=\"gb_pageset[search_sites]\">$title</A>"; 
							}
							*/
						}
                        // Events
                        else if ($type == 4 ){
                        	//added by CN
                        	
                        	//if ($notion){
                        		$str_time="d F Y";
                        	//}
							//else{
							//	$str_time="j F Y g:i a";
							//}	
							echo "<b>".date($str_time,strtotime($datestart)) ."</b><br>".  $title . "<br>";
							echo $description;
							
						}
					?>
                    </td>
                    <td width="40"align="right" valign="top">
<?php
					if(is_array($attachment)) {
						for($i = 0; $i < count($attachment); $i++) {
							echo "<nobr><A href=\"website_HTML/attachments/".$attachment[$i]['Link'].".".$attachment[$i]['Type']."\" ";
							if($attachment[$i]['Desc'] != "")
								echo $attachment[$i]['Desc'];
							echo ">";
							if(strtolower($attachment[$i]['Type']) == "pdf") {
								echo "<img src='../s/images/pdf.gif' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "doc") {
								echo "<img src='../s/images/doc.png' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "xls") {
								echo "<img src='../s/images/xls.png' border='0'>";
							}
							else if(strtolower($attachment[$i]['Type']) == "txt") {
								echo "<img src='../s/images/txt.png' border='0'>";
							}								
							else {
								echo "<img src='../s/images/web.png' border='0'>";
							}
							echo "</A> </nobr>";
						}
					}
?>                    </td>
                </tr>
            </table>
<?php 
			$attachment = "";
			if($count == 1){
	  			$count++;
			}
			elseif($count == 2) {
				$count = 1;
			}
			$num++;
		}
	}
	else {
		echo 'There is no events in this month';
	}
	
	return $count;
}

?>