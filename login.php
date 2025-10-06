<?php  
$success = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){

    
    include 'partial/_dbconn.php';
    $email =$_POST["email"];
    
    $password =$_POST["password"];
    $sql ="Select * from user where email ='$email'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    if($num==1){
        while($row=mysqli_fetch_assoc($result)){
            if (password_verify($password, $row['password'])){
                $success = true;
                session_start();
                $_SESSION['loggedin'] = true;
                $_SESSION['email'] = $email;
                header("location: welcome.php");
            }
            else{
                $showError= "Invalid Credentials";
            }
        }
        
    }
   

    
}


?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .error { color: red; font-size: 0.9em; }
    </style>
  </head>
  <body>
    <?php require 'partial/_nav.php'   ?>
    

    <div class="container">
        <h1 class="text-center">Login to our Website</h1>
        <form id="loginForm" action="/php/loginsystem/login.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>" id="email" name="email" aria-describedby="emailHelp">
                <div class="error" id="emailError"></div>

            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password">
                <div class="error" id="passwordError"></div>

            </div>
            <p><a href="emailverify.php">Forget Password?</a></p>
             
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function(){
        $('#loginForm').submit(function(e){
            let isValid = true;
            $('.error').text('');
            let email = $('#email').val().trim();
            if(email == ''){
                $('#emailError').text('Email is required');
                isValid = false;
            } 
            else if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)){
                $('#emailError').text('Invalid email format');
                isValid = false;
            }
            let password = $('#password').val();
            if(password == ''){
                $('#passwordError').text('Password is required');
                isValid = false;
            }
            if(!isValid){
                e.preventDefault();
            }
        });
        });
        $(document).ready(function(){
        var success = <?php echo json_encode($success); ?>;
        var showError = <?php echo json_encode($showError); ?>;
        if(success){
            Swal.fire({
                icon: 'success',
                title: 'Signup Successful!',
                text: 'Your account has been created successfully, Now you can login',
                confirmButtonText: 'OK'
            }).then((result) => {
                if(result.isConfirmed){
                    window.location.href = 'login.php';
                }
            });
        }
        if(showError){
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: showError,
            });
        }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>