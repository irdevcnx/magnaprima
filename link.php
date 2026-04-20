<?php
if($_SERVER["HTTP_HOST"] == "localhost")
{
	$ir_link = "http://localhost";
	$co_link = "http://localhost";
}
else if(preg_match("/^.*irchartnexus\.com.*$/",$_SERVER["HTTP_HOST"]))
{
	$host = explode(".", $_SERVER["HTTP_HOST"]);
	if(count($host) == 3)
	{
		//for DEV & UAT
		include($_SERVER["DOCUMENT_ROOT"]."/../html/s/ircnx.php");
	}
	else
	{
		include($_SERVER["DOCUMENT_ROOT"]."/../../irchart/public_html/s/ircnx.php");
	}

}
else
{
	$ir_link = "http://ir.chartnexus.com";
	$co_link = "http://www.magnaprima.com.my";
}

$ir_link .= "/magnaprima/";
$co_link .= "/";

$mobile_browser = false;
if(strstr(strtolower($_SERVER['HTTP_USER_AGENT']), 'mobile') || strstr(strtolower($_SERVER['HTTP_USER_AGENT']), 'android')) {
  $mobile_browser = true;
} 
?>