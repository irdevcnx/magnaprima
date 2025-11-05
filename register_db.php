<?php
$receiver = "enquiry@magnaprima.com.my";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers .= 'From: ir@chartnexus.com' . "\r\n";

$subject = 'Register Property';

$name = $_POST['name'];
$email = $_POST['email'];
$hp = $_POST['hp'];
$loc= $_POST['loc'];
$type = $_POST['type'];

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
		$email_content.= "<td>Mobile No: </td>";
		$email_content.= "<td>".$hp."</td>";
	$email_content.= "</tr>";
	$email_content.= "<tr>";
		$email_content.= "<td>Location: </td>";
		$email_content.= "<td>".$loc."</td>";
	$email_content.= "</tr>";
	$email_content.= "<tr>";
		$email_content.= "<td>Property Type: </td>";
		$email_content.= "<td>";
			$i=1;
			foreach($type as $val){
				$email_content.= $i.'. '.$val.'<br/>';
				$i++;
			}
		$email_content.= "</td>";
	$email_content.= "</tr>";
$email_content.= "</table>";

//echo $email_content;

$successful = @mail( $receiver, $subject, $email_content, $headers );

if($successful){
	echo "1";
}else{
	echo "2";
}
?>