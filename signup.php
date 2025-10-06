<?php
header('Content-Type: application/json');
$response = ["status" => "error", "message" => "Unknown error occurred"];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    include 'partial/_dbconn.php';
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmpassword = $_POST["confirmpassword"];

    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'miantaimoor341@gmail.com';
        $mail->Password   = 'jngjxjhcncnnoply';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('miantaimoor341@gmail.com', 'Register Successfully');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Successfully Register';
        $mail->Body    = "Name = $username<br/> Email: $email<br/> Welcome! Your account has been created successfully.";

        $mail->send();
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Mailer Error: {$mail->ErrorInfo}"]);
        exit;
    }

    $existSql ="SELECT * FROM `user` WHERE email = '$email'";
    $result = mysqli_query($conn, $existSql);
    if(mysqli_num_rows($result) > 0){
        echo json_encode(["status" => "error", "message" => "Email already exists"]);
        exit;
    }

    if($password !== $confirmpassword){
        echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql ="INSERT INTO `user` (`username`, `email`, `password`, `date`) 
           VALUES ('$username', '$email', '$password_hash', current_timestamp())";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo json_encode(["status" => "success", "message" => "Account created successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
    }
    exit;
}
