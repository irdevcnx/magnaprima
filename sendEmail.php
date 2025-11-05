
<?php
$receiver = "ahmad.kamelia@chartnexus.com";
//$receiver = "ng.odin@chartnexus.com,enquiry@magnaprima.com.my";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers .= 'From: ir@chartnexus.com' . "\r\n";

$subject = 'Boulevard Business Park Registration';

$name = urldecode($_REQUEST['name']);
$email = urldecode($_REQUEST['email']);
$phone = urldecode($_REQUEST['phone']);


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

?>


