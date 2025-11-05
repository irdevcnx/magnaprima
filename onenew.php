<?
include_once("header.php"); 
include_once("ini.inc.php");
?>

	<p class="title">ANNOUNCEMENTS</p>



<table cellpadding="2" cellspacing="2" width="100%">
<tr>
<td align="left">
<?
$id = $_GET['id'];
$type = $_GET['type'];

if ($id!=""){

	$directory = "website_HTML/$type/";
	
	require_once '../s/dbconn.php';
	include '../s/getAllNews.php';
	
	
	$news = getNews("one", checkTypeIdName($type), "", $id);
	//to remove the first 2 level of the array
	foreach($news as $temp )
		$news = $temp;
	foreach($news as $temp)
		$news = $temp;
		
	//echo ">>".count($news);
	
	if (count($news) !=0){
		
		echo "<b>Date</b>: ".$news['Day'] ." ". $news['Month Full'] ." ". $news['Year']."<br><BR>";
	
		if ($news['URL']!=""){
			if (file_exists ( "$directory" .$news['URL'])){		
				include "$directory" . $news['URL']; 
				
			}
			else{
				echo " Announcement <br>";
			}
			
		}else{
			echo $news['Description']; 
		}	
		?>
		
		<br />
		</td></tr></table>
		
		<?
			
		$attachment = $news['Attachment'];
		if(is_array($attachment)) {
		
		?>
		<center>
		<table width="500" class="border" border="0" cellspacing="4" cellpadding="3" bgcolor="#FFFFFF">
		  <tr>
			<td align="left">
			<h4>ATTACHMENT</h4>
		<?
			for($i = 0; $i < count($attachment); $i++) {
				echo "<table width=100%><tr><TD width=10%><A href=\"website_HTML/attachments/".$attachment[$i]['Link'].".".$attachment[$i]['Type']."\" >";
				if(strtolower($attachment[$i]['Type']) == "pdf") {
					echo "<img src='../s/images/pdf_big.gif' border='0'>";
				}
				else if(strtolower($attachment[$i]['Type']) == "doc") {
					echo "<img src='../s/images/doc_big.gif' border='0'>";
				}
				else if(strtolower($attachment[$i]['Type']) == "xls") {
					echo "<img src='../s/images/xls_big.gif' border='0'>";
				}
				else {
					echo "<img src='../s/images/txt_big.gif' border='0'>";
				}
				echo "</A></td><td width=90%> - ".$attachment[$i]['Desc'] . "</td></tr></table>";
			}
		?>
		</td></tr></table>	</center>
		<?
		}
		
	
	}else{
		echo " <br><b>Invalid Announcement</b>";
	}
} 
else{
		echo " <br><b>Invalid Announcement</b></td>
</tr>
</table>";
}
?>
<br />


<p align="center"><a href="javascript:history.back();"  style="color:#003300;font-weight:bold;">Back</a></p>

<?php include_once("footer.php");?>