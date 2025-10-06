<?php
 require __DIR__ . "/partial/_dbconn.php";

$email = isset($_POST['email']) ? $_POST['email'] : '';
$token= bin2hex(random_bytes(16));
$token_hash= hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 60*30);


$sql= "UPDATE user SET reset_token=?, reset_token_expired =?
        WHERE email= ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("sss", $token_hash, $expiry, $email);
$stmt->execute();

if($conn->affected_rows){
    $mail = require __DIR__ . "/send.php";

        $mail->Subject = 'Password Reset';
        $mail->Body = "Click <a href='http://localhost/php/loginsystem/reset-password.php?token=$token'>Here</a> to reset your password.";
        try{
        $mail->send();
        } catch (Exception $e){
        echo "Message could not send. Mailer error: {$mail->ErrorInfo}";

        }
}
echo "Message send please check your inbox";
