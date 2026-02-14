<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

function sendNGOEmail($to,$subject,$body){

$mail = new PHPMailer(true);

try{
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'tasawaraliorakzai@gmail.com';
$mail->Password = 'ggbyxkpuqldkteip'; // <-- paste without spaces
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('tasawaraliorakzai@gmail.com','NGO Support System');
$mail->addAddress($to);

$mail->isHTML(false);
$mail->Subject = $subject;
$mail->Body = $body;

$mail->send();

}catch(Exception $e){
echo "Mailer Error: " . $mail->ErrorInfo;
}

}
?>