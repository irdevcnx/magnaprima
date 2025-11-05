
<?php

//if($_POST[activate]==1){
	
	include_once 'dbconn1.php';
	$sql="select * from media_room order by date desc limit 4";
	$result = mysql_query($sql);
	while($row = mysql_fetch_array($result)){
		$date_pro = date("d F Y", strtotime($row['date'])); 
		$filename = $row['file_name'];
	    echo "<p><a href='http://magnaprima.irchartnexus.com/uploads/"."$filename' target='_blank' class='news_title'>".$row['title']."</a><br /><span class='news_date'>".$date_pro."</span></p>";
	}
	?>
	<p><br />
	<?php 
	echo '<a href="http://magnaprima.irchartnexus.com/news_clipping.php" class="more">MORE&nbsp;&raquo;</a>';
	?>
	</p>
	<?php ?>

<?php //}?>