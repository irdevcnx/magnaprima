<?php
function sanitizeFilename($f) {
 // a combination of various methods
 // we don't want to convert html entities, or do any url encoding
 // we want to retain the "essence" of the original file name, if possible
 // char replace table found at:
 // http://www.php.net/manual/en/function.strtr.php#98669
 $replace_chars = array(
     'Š'=>'S', 'š'=>'s', 'Ð'=>'Dj','Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A',
     'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E', 'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I',
     'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U',
     'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss','à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a',
     'å'=>'a', 'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i',
     'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o', 'ö'=>'o', 'ø'=>'o', 'ù'=>'u',
     'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y', 'ƒ'=>'f'
 );
 $f = strtr($f, $replace_chars);
 // convert & to "and", @ to "at", and # to "number"
 //$f = preg_replace(array('/[\&]/', '/[\@]/', '/[\#]/'), array('-and-', '-at-', '-number-'), $f);
 $f = preg_replace(array('/[\&]/','/[\#]/'), array('-and-', '-number-'), $f);
 $f = preg_replace('/[^(\x20-\x7F)]*/','', $f); // removes any special chars we missed
 $f = str_replace(' ', '-', $f); // convert space to hyphen 
 $f = str_replace('\'', '', $f); // removes apostrophes
 $f = preg_replace('/[^\w\-\.\%]+/', '', $f); // remove non-word chars (leaving hyphens and periods)
 $f = preg_replace('/[\-]+/', '-', $f); // converts groups of hyphens into one
 return strtolower($f);
}

function curPageURL() {
	$pageURL = 'http';

	if ($_SERVER["HTTPS"] == "on") {
		$pageURL .= "s";
	}

	$pageURL .= "://";

	if ($_SERVER["SERVER_PORT"] != "80") {
		$pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
	} else {
		$pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	}

	return $pageURL;
}

function title() {

	$url = curPageURL();
	$pos = strrpos($url,'/');
	$sub_url = substr($url, $pos);
	
	$sub_pos = strrpos($sub_url,'php');
	
	$end = ($sub_pos - 2);
	$title_url = substr($sub_url, 1, $end);
	
	if($sub_pos == 0){
		$title_url = "index";
	}
	
	echo "Magna Prima Berhad - ".$title_url;
	
	/* $cur_url = curPageURL();


	if(strchr($cur_url,"index.php")=="index.php" || strchr($cur_url,".php")==""){
		echo 'MAGNA PRIMA BERHAD - Home';
	}

	else if(strpos($cur_url,"background.php")!=0){
		echo "MAGNA PRIMA BERHAD - Company  Background";
	}
	
	else if(strpos($cur_url,"corporate-structure.php")!=0){
		echo "MAGNA PRIMA BERHAD - Corporate Structure";
	}
	
	else if(strpos($cur_url,"bod.php")!=0){
		echo "MAGNA PRIMA BERHAD - Board Of Directors";
	}
	
	else if(strpos($cur_url,"achievements.php")!=0){
		echo "MAGNA PRIMA BERHAD - Achievements";
	}
	
	else if(strpos($cur_url,"property.php")!=0){
		echo "MAGNA PRIMA BERHAD - Properties";
	}
	
	else if(strpos($cur_url,"about_us.php")!=0){
		echo "MAGNA PRIMA BERHAD - About Us";
	}
	
	else if(strpos($cur_url,"construction_the_avare.php")!=0){
		echo "MAGNA PRIMA BERHAD - The Avare";
	}
	
	else if(strpos($cur_url,"construction_magna_ville.php")!=0){
		echo "MAGNA PRIMA BERHAD - Magna Ville";
	}
	
	else if(strpos($cur_url,"construction_prima_u1.php")!=0){
		echo "MAGNA PRIMA BERHAD - Prima U1";
	}
	
	
	else if(strpos($cur_url,"construction_boulevard_business_park.php")!=0){
		echo "MAGNA PRIMA BERHAD - Boulevard Business Park";
	}
	
	else if(strpos($cur_url,"construction_metro_prima.php")!=0){
		echo "MAGNA PRIMA BERHAD - Metro Prima";
	}
	
	else if(strpos($cur_url,"construction_one_sierra.php")!=0){
		echo "MAGNA PRIMA BERHAD - One Sierra";
	}
	
	else if(strpos($cur_url,"construction_alam_d16.php")!=0){
		echo "MAGNA PRIMA BERHAD - Alam D'16";
	}
	
	else if(strpos($cur_url,"construction_seri_jalil.php")!=0){
		echo "MAGNA PRIMA BERHAD - Seri Jalil Homes";
	}
	
	else if(strpos($cur_url,"leisure_developement.php")!=0){
		echo "MAGNA PRIMA BERHAD - Leisure Development";
	}
	
	else if(strpos($cur_url,"infrastructure_dev.php")!=0){
		echo "MAGNA PRIMA BERHAD - Commonwealth Games Village";
	}
	
	else if(strpos($cur_url,"quarrying_work.php")!=0){
		echo "MAGNA PRIMA BERHAD - Quarrying Works";
	}
	
	else if(strpos($cur_url,"earth_work.php")!=0){
		echo "MAGNA PRIMA BERHAD - Earth Works";
	}
	
	else if(strpos($cur_url,"dredging_work.php")!=0){
		echo "MAGNA PRIMA BERHAD - Dredging Works";
	}
	
	else if(strpos($cur_url,"dam_construction.php")!=0){
		echo "MAGNA PRIMA BERHAD - Dam Construction";
	}
	
	else if(strpos($cur_url,"property_management.php")!=0){
		echo "MAGNA PRIMA BERHAD - Property Management";
	}
	else if(strpos($cur_url,"trading.php")!=0){
		echo "MAGNA PRIMA BERHAD - Trading";
	}
	
	else if(strpos($cur_url,"news_clipping.php")!=0){
		echo "MAGNA PRIMA BERHAD - News Clippings";
	}
	
	else if(strpos($cur_url,"press_kit.php")!=0){
		echo "MAGNA PRIMA BERHAD - Press Contact";
	}
	
	else if(strpos($cur_url,"career.php")!=0){
		echo "MAGNA PRIMA BERHAD - Career";
	}
	
	else if(strpos($cur_url,"location_map.php")!=0){
		echo "MAGNA PRIMA BERHAD - Location Map";
	}
	
	else if(strpos($cur_url,"feedback.php")!=0){
		echo "MAGNA PRIMA BERHAD - Feedback";
	}
	
	else if(strpos($cur_url,"the-istana.php")!=0){
		echo "MAGNA PRIMA BERHAD - The Istana";
	}
	
	else if(strpos($cur_url,"land.php")!=0){
		echo "MAGNA PRIMA BERHAD - Land Proposals";
	}
	
	else if(strpos($cur_url,"termsofuse.php")!=0){
		echo "MAGNA PRIMA BERHAD - Terms of use";
	}
	
	else if(strpos($cur_url,"boulevard_business_park.php")!=0){
		echo "MAGNA PRIMA BERHAD - Boulevard Business Park";
	}
	
	else if(strpos($cur_url,"one_sierra.php")!=0){
		echo "MAGNA PRIMA BERHAD - One Sierra";
	}
	
	else if(strpos($cur_url,"seri_jalil.php")!=0){
		echo "MAGNA PRIMA BERHAD - Seri Jalil";
	}
	
	else if(strpos($cur_url,"alam_d16.php")!=0){
		echo "MAGNA PRIMA BERHAD - Alam D'16";
	}
	
	else if(strpos($cur_url,"metro_prima.php")!=0){
		echo "MAGNA PRIMA BERHAD - Metro Prima";
	}
	
	else if(strpos($cur_url,"the_avare_klcc.php")!=0){
		echo "MAGNA PRIMA BERHAD - The Avare";
	}
	
	else if(strpos($cur_url,"magna_ville.php")!=0){
		echo "MAGNA PRIMA BERHAD - Magna Ville";
	}
	
	else if(strpos($cur_url,"prima_u1.php")!=0){
		echo "MAGNA PRIMA BERHAD - Prima U1";
	}
	
	else if(strpos($cur_url,"pt12.php")!=0){
		echo "MAGNA PRIMA BERHAD - Magna Eco City";
	}
	
	else if(strpos($cur_url,"mentari.php")!=0){
		echo "MAGNA PRIMA BERHAD - Desa Mentari";
	}
		
	else{
		echo $cur_url;
	} */
}
?>