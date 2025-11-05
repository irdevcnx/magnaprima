<?php
//$page = file_get_contents('http://ir.chartnexus.com/magnaprima_uat/background.php');
//echo $page;

//echo "<div style='float:left;border:1px solid black;'>";
	//echo $page;
//echo "</div>";


function processURL($url){ 
    $url=str_replace('&amp;','&',$url); 
    $ch=curl_init(); 
    curl_setopt($ch, CURLOPT_URL, $url); 
    curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1); 
    $xml = curl_exec ($ch); 
    curl_close ($ch); 
    echo $xml; 
} 
$url = 'http://magnaprima.irchartnexus.com/background.php';
echo processURL($url)
?>