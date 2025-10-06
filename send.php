<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'miantaimoor341@gmail.com';
$mail->Password   = 'jngjxjhcncnnoply';   
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;
$mail->setFrom('miantaimoor341@gmail.com', 'Register Successfully');
$mail->addAddress('miantaimoor341@gmail.com', 'Isecure');
return $mail;
