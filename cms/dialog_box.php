
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js" type="text/javascript"></script>
<script src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.1/themes/blitzer/jquery-ui.css" type="text/css" />
<script src="jquery.easy-confirm-dialog.js"></script>
<script type="text/javascript">
$(function() {
	$(".confirm").easyconfirm();
	$("#alert").click(function() {
		alert("You approved the action");
	});
});
</script>
<style type="text/css">
.ui-dialog { font-size: 11px; }
</style>
<a href="#" class="confirm" id="alert">Normal test</a>


