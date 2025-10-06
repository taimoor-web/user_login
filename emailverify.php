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

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?php require 'partial/_nav.php'   ?>
    
    <div class="container">
        <h1 class="text-center">Forget Password</h1>
        <form action="/php/loginsystem/emailverify.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">verify Email</label>
                <input type="text" class="form-control" value="" id="email" name="email" aria-describedby="emailHelp">
            </div>
             
            <button type="submit" class="btn btn-primary">Send</button>
        </form>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>