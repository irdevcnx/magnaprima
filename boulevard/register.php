
<?php
//$receiver = "ahmad.kamelia@chartnexus.com";
$receiver = "ng.odin@chartnexus.com,enquiry@magnaprima.com.my";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers .= 'From: ir@chartnexus.com' . "\r\n";

$subject = 'Boulevard Business Park Registration';

$name = urlencode($_POST['name']);
$email = urlencode($_POST['email']);
$phone = urlencode($_POST['phone']);


//$email_content.='Name: '.$name.'<br>Email: '.$email.'<br>HP: '.$hp.'<br>location: '.$loc;
$email_content.= "<table border='0' cellpadding='3'>";
	$email_content.= "<tr>";
		$email_content.= "<td>Name: </td>";
		$email_content.= "<td>".$name."</td>";
	$email_content.= "</tr>";
	$email_content.= "<tr>";
		$email_content.= "<td>Email: </td>";
		$email_content.= "<td>".$email."</td>";
	$email_content.= "</tr>";
	$email_content.= "<tr>";
		$email_content.= "<td>Phone Number: </td>";
		$email_content.= "<td>".$phone."</td>";
	$email_content.= "</tr>";
$email_content.= "</table>";

//echo $email_content;

$successful = @mail( $receiver, $subject, $email_content, $headers );
if($_SERVER["HTTP_HOST"] == "magnaprima.irchartnexus.com" || $_SERVER["HTTP_HOST"] == "www.magnaprima.com.my" ){
file_get_contents("http://magnaprima.irchartnexus.com:81/boulevard/sendEmail.php?name=".$name."&email=".$email."&phone=".$phone."");

}

if($successful){
	//echo "1";
	echo "<script type='text/javascript'>window.location.replace('index.php?msg=1');</script>";
	//echo "2";
}else {
	echo "<script type='text/javascript'>window.location.replace('index.php?msg=2');</script>";
}

?>


