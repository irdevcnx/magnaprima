<?php
$receiver = "enquiry@magnaprima.com.my, thiruchelvam@magnaprima.com.my";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers .= 'From: ir@chartnexus.com' . "\r\n";

$subject = "LAND PROPOSALS";

$name = $_POST['name1'];
$office_no = $_POST['office_no'];
$mobile_no = $_POST['mobile_no'];
$email = $_POST['email'];
$location = $_POST['location'];
$proposal1 = $_POST['proposal1'];
$proposal2 = $_POST['proposal2'];
$land_size = $_POST['land_size'];
$price = $_POST['price'];
$tenure = $_POST['tenure'];
$lot = $_POST['lot'];
$land1 = $_POST['land1'];
$land2 = $_POST['land2'];
$comment = $_POST['comment'];

$email_content.='Name: '.$name.'<br>Office No: '.$office_no.'<br>Mobile No: '.$mobile_no.'<br>Email: '.$email.'<br>Location of land: '.$location.'<br>Proposal: '.$proposal1.'<br>Other Proposal: '.$proposal2.'<br>Land Size: '.$land_size.'<br>Asking Price: '.$price.'<br>Tenure: '.$tenure.'<br>Lot No: '.$lot.'<br>Category of Land Use: '.$land1.'<br>Other Categoty of Land Use: '.$land2.'<br>Comment: '.$comment;

$successful = @mail( $receiver, $subject, $email_content, $headers );
//@mail( 'chennee@chartnexus.com,vincent@chartnexus.com', $subject, $email_content, $headers );

if($successful){
	echo "1";
}else{
	echo "2";
}
?>
