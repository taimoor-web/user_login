<?php  
require __DIR__ ."/partial/_dbconn.php";

// Initialize messages
$success = false;
$errorMsg = '';

// Get token from GET or POST
$token = $_GET["token"] ?? $_POST["token"] ?? null;
if (!$token) {
    $errorMsg = "Invalid request: Token missing";
}

$token_hash = hash("sha256", $token);

$sql= "SELECT * FROM user WHERE reset_token = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result= $stmt->get_result();
$user= $result->fetch_assoc();

if (!$user) {
    $errorMsg = "Your link is expired or invalid";
} elseif (strtotime($user["reset_token_expired"]) <= time()) {
    $errorMsg = "Token has expired";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errorMsg)) {

    $password = $_POST["password"] ?? '';
    $confirmpassword = $_POST["confirmpassword"] ?? '';

    if ($password !== $confirmpassword) {
        $errorMsg = "Passwords do not match";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE user 
                SET password = ?, reset_token = NULL, reset_token_expired = NULL 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $password_hash, $user["id"]);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errorMsg = "Something went wrong. Please try again.";
        }
    }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>
  <body>
    <?php require 'partial/_nav.php'; ?>

    <div class="container">
        <h1 class="text-center">Reset Password</h1>
        <form id="resetForm" action="/php/loginsystem/reset-password.php" method="post">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="confirmpassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function(){

            $('#resetForm').submit(function(e){
                let password = $('#password').val().trim();
                let confirmPassword = $('#confirmpassword').val().trim();
                let isValid = true;

                if(password === ''){
                    Swal.fire('Error','Password is required','error');
                    isValid = false;
                } else if(confirmPassword === ''){
                    Swal.fire('Error','Please confirm your password','error');
                    isValid = false;
                } else if(password !== confirmPassword){
                    Swal.fire('Error','Passwords do not match','error');
                    isValid = false;
                }

                if(!isValid){
                    e.preventDefault();
                }
            });

            var success = <?php echo json_encode($success); ?>;
            var errorMsg = <?php echo json_encode($errorMsg); ?>;

            if(success){
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Your password has been updated successfully.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'login.php';
                });
            }

            if(errorMsg){
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMsg
                });
            }

        });
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
