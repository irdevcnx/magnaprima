<style>
.content{
	float:left;
	width:100%;
	border:1px solid black;
	margin:2px;
}
.content2{
	display:none;
}
#showall{
	width:100%;
	float:left;
	border:1px solid black;
	margin:2px;
}
#showall:hover{
	cursor:pointer;
}
</style>
<?php
echo "<div style='width:200px;text-align:center;'>";
	echo "<div class='content'>1</div>";
	echo "<div id='showall' class='no'>+</div>";
	echo "<div class='content content2'>2</div>";
echo "</div>";
?>
<script language="javascript" src="Script/jquery-1.4.4.min.js"></script>
<script>
$("#showall").click(function() {
	if($(this).hasClass('no')==true){
		$(this).removeClass().addClass('yes').empty().append("-");
		$(".content2").css({"display":"block"});
	}else{
		$(this).removeClass().addClass('no').empty().append("+");
		$(".content2").css({"display":"none"});
	}
});
</script>