<?php

if($_SERVER['HTTP_HOST'] == 'localhost'){

	$dblink = mysql_connect('localhost', 'root', 'ckgenting');
	mysql_select_db("magnaprima_cms",$dblink);
	
}else{
	$link = mysql_connect('localhost', 'magnaprima', '5Bn9qP99');
	if (!$link) {
	    die('Not connected : ' . mysql_error());
	}
	
	// make foo the current db
	$db_selected = mysql_select_db('magnaprima_cms', $link);
	if (!$db_selected) {
	    die ('Can\'t use foo : ' . mysql_error());
	}
}

?>