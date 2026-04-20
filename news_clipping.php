<?php
require 'header.php';
require_once 'dbconn1.php';
function is_odd( $int )
{
	return( $int & 1 );
}
?>

<div class="container">
	<div class="tile double-horizontal bg-lightBlue">
			<div class="tile-content image">
			<img alt="" src="<?=$ir_link?>images/announcement-1.png">
			<div class="tile-status2" style="height: 50%;top:25%;">
			<span class="name">News Clipping</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				<br/>	<br/>
			<span class="text">
			<a href="news_clipping.php" class="home_link" id="link_active">English ></a>
			<br/><br/>
			<a href="news_clipping_malay.php" class="home_link" >Bahasa Malaysia ></a>
			<br/><br/>
			<a href="news_clipping_chinese.php" class="home_link" >Mandarin ></a>
			</span>
			</div>
			</div>

			</div>
			<div class="home_back">
			  <a href="javascript:history.back();"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	
            </a>
            
            <a href="<?=$corp_link?>index.php"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-home.png">
                       <span class="link">Home</span>
                </div>
            </div>	</a>
            </div>
         
			
			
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
	width:630px;border:0px solid #A4A4A4;background:transparent;
}
.box2_img{
	width:202px;
	height:202px;
	border:1px solid #848484;
	float:left;
	margin:5px;
}
.news_clipping_table{
	width:100%;
	border-collapse:collapse;
	display:none;
	float:left;
}
.news_clipping_table tr th, .news_clipping_table tr td{
	border:2px solid white;
}
.news_clipping_table tr th{
 	text-align:left;
 	background:#0B3B0B;
 	color:white;
 	font-weight:500;
 }
 .click_english:hover{
 	cursor:pointer;
 	text-decoration:underline;
 }
  .click_malay:hover{
 	cursor:pointer;
 	text-decoration:underline;
 }
  .click_chinese:hover{
 	cursor:pointer;
 	text-decoration:underline;
 }
 .active{
 	font-weight:900;
 	text-decoration:underline;
 }
 .year_outer{
 	float:left;
 	width:100%;
 	margin-top:10px;
 	margin-bottom:10px;
 	background:#E6E6E6;
 }
</style>
<?php 
$stack_english = array();
$stack_malay = array();
$stack_chinese = array();
?>
<div style='border:0px solid black;width:100%;max-width:950px;'>
	
	

		<?php 
			$sql_date="select *, year(date) as unique_year from media_room where language=1 group by year(date) order by year(date) desc";
			$result_date = mysql_query($sql_date);
			echo "<div class='year_outer'>";
				echo "<div style='float:left;margin:5px;'>Years: </div>";
				while($row_date = mysql_fetch_array($result_date)){
					echo "<div style='float:left;margin:5px;' class='click_english inactive' id = '$row_date[unique_year]'>".$row_date[unique_year]."</div>";
					array_push($stack_english, $row_date[unique_year]);
				}
			echo "</div>";
			foreach($stack_english as $year){
				echo "<table class='news_clipping_table news_clipping_english' id='english_year_$year' border='0' cellpadding='4' style='width:100%;margin-bottom: 10px;'>";
					echo "<tr>";
						echo "<th style='width:7%;'>Date</th>";
						echo "<th style='width:55%;'>Title</th>";
						echo "<th style='width:14%;'>Publication</th>";
						echo "<th style='width:5%;'>Link</th>";
					echo "</tr>";
					$sql_e="select * from media_room where language=1 and year(date)=$year order by date desc";
					$result_e = mysql_query($sql_e);

					$i=0;
					while($row_e = mysql_fetch_array($result_e)){
						
						if( is_odd($i) )
						{
						  $color = '#F2F2F2';
						}
						else
						{
						  $color = '#E6E6E6';
						}
						echo "<tr style='background:$color;'>";
							echo "<td>";
								echo $row_e['date'];
							echo "</td>";
							echo "<td>";
								echo $row_e['title'];
							echo "</td>";
							echo "<td>";
								echo $row_e['publisher'];
							echo "</td>";
							echo "<td>";
								//$link = str_replace("'","\'",$link);
								$link = rawurlencode($row_e["file_name"]);
								echo "<a target='_blank' style='color:#000000;' href='uploads/$link' />View</a>";
							echo "</td>";
						echo "</tr>";
						$i++;
					}
					
				echo "</table>";
			}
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

		english();
	}else if(status == 2){
		$(".tab1").css({"background":"#E6E6E6","color":"black"});
		$(".tab2").css({"background":"#3B240B","color":"white"});
		$(".tab3").css({"background":"#E6E6E6","color":"black"});

		$(".box_content_2").css({"display":"block"});
		$(".box_content_1").css({"display":"none"});
		$(".box_content_3").css({"display":"none"});
		malay();
	}else if(status == 3){
		$(".tab1").css({"background":"#E6E6E6","color":"black"});
		$(".tab2").css({"background":"#E6E6E6","color":"black"});
		$(".tab3").css({"background":"#3B240B","color":"white"});

		$(".box_content_3").css({"display":"block"});
		$(".box_content_1").css({"display":"none"});
		$(".box_content_2").css({"display":"none"});
		chinese();
	}
}

english();
function english(){
	$(".click_english").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	$(".news_clipping_english").each(function(){
		var year = $(".news_clipping_english:first").attr("id");
	    if(year!=''){
	    	$("#"+year).css({"display":"block"});
	    	$(".click_english:first").addClass('active');
	    }
	});
	$(".click_english:first").trigger('click');
}



$(".click_english").click(function() {	

	$(".click_english").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	
	$(this).removeClass('inactive').addClass('active');
	
	$(".news_clipping_english").each(function(){
		var year = $(this).attr("id");
		
		var active_year = $(".click_english.active").attr("id");
		var year_1 = 'english_year_'+active_year;

	   	if(year == year_1){
	    	$("#"+year).css({"display":"block"});
	    }else{
	    	$("#"+year).css({"display":"none"});
	    }
	});
});

malay();
function malay(){
	$(".click_malay").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	$(".news_clipping_malay").each(function(){
		var year = $(".news_clipping_malay:first").attr("id");
	    if(year!=''){
	    	$("#"+year).css({"display":"block"});
	    	$(".click_malay:first").addClass('active');
	    }
	});
	$(".click_malay:first").trigger('click');
}

$(".click_malay").click(function() {	
	
	$(".click_malay").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	
	$(this).removeClass('inactive').addClass('active');
	
	$(".news_clipping_malay").each(function(){
		var year = $(this).attr("id");
		
		var active_year = $(".click_malay.active").attr("id");
		var year_1 = 'malay_year_'+active_year;
		//alert(year +" = "+ year_1);
	   	if(year == year_1){
	    	$("#"+year).css({"display":"block"});
	    }else{
	    	$("#"+year).css({"display":"none"});
	    }
	});
});



chinese();
function chinese(){
	$(".click_chinese").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	$(".news_clipping_chinese").each(function(){
		var year = $(".news_clipping_chinese:first").attr("id");
	    if(year!=''){
	    	$("#"+year).css({"display":"block"});
	    	$(".click_chinese:first").addClass('active');
	    }
	});
	$(".click_chinese:first").trigger('click');
}


$(".click_chinese").click(function() {	

	$(".click_chinese").each(function(){
		$(this).removeClass('active').addClass('inactive');
	});
	
	$(this).removeClass('inactive').addClass('active');
	
	$(".news_clipping_chinese").each(function(){
		var year = $(this).attr("id");
		
		var active_year = $(".click_chinese.active").attr("id");
		var year_1 = 'chinese_year_'+active_year;

	   	if(year == year_1){
	    	$("#"+year).css({"display":"block"});
	    }else{
	    	$("#"+year).css({"display":"none"});
	    }
	});
});

</script>
<br/><br/><br/>
			</div>
		
</div>



<?php include 'footer.php';?>