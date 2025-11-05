<?php
$receiver = "enquiry@magnaprima.com.my";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers .= 'From: ir@chartnexus.com' . "\r\n";

$name = $_POST['name'];
$email = $_POST['email'];
$hp = $_POST['hp'];
$tel= $_POST['tel'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_content.='Name: '.$name.'<br>Email: '.$email.'<br>HP: '.$hp.'<br>Tel: '.$tel.'<br>Subject:'.$subject.'<br>Message: '.$message;

$successful = @mail( $receiver, $subject, $email_content, $headers );

if($successful){
	echo "1";
}else{
	echo "2";
}
?>