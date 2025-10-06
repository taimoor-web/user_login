<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .error { color: red; font-size: 0.9em; }
    </style>
  </head>
  <body>
    <?php require 'partial/_nav.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Signup to our Website</h1>
        <form id="signupForm">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
                <div class="error" id="usernameError"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="error" id="emailError"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <div class="error" id="passwordError"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" required>
                <div class="error" id="confirmpasswordError"></div>
            </div>
            <button type="button" id="submit" name="submit" class="btn btn-primary">Signup</button>
        </form>
        <div id="response"></div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- <script>
        $(document).ready(function(){
            $("#submit").click(function(){
                var username = $("#username")
            });
        });
    </script> -->
    <script>

            $(document).ready(function(){
                $('#submit').click(function(e){
                    e.preventDefault(); // page reload na ho
                    let isValid = true;
                    $('.error').text('');

                    let username = $('#username').val().trim();
                    if(username == ''){
                        $('#usernameError').text('Username is required');
                        isValid = false;
                    }
                    else if(!/^[A-Za-z]+$/.test(username)){
                        $('#usernameError').text('Username can only contain letters');
                        isValid = false;
                    }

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
                        $('#passwordError').text('Password required');
                        isValid = false;
                    }
                    else if(password.length < 8){
                        $('#passwordError').text('Password must be at least 8 characters');
                        isValid = false;
                    }

                    let confirmPassword = $('#confirmpassword').val();
                    if(confirmPassword == ''){
                        $('#confirmpasswordError').text('Please confirm your password');
                        isValid = false;
                    } 
                    else if(password != confirmPassword){
                        $('#confirmpasswordError').text('Passwords do not match');
                        isValid = false;
                    }

                    if(!isValid){
                        return;
                    }

                   
                    $.ajax({
                        url: 'signup.php',   
                        type: 'POST',
                        data: $("#signupForm").serialize(),
                        success: function(res){
                            if(res.status === "success"){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Signup Successful',
                                    text: res.message
                                }).then(() => {
                                    window.location.href = 'login.php';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops!',
                                    text: res.message
                                });
                            }
                        },
                        error: function(xhr, status, error){
                            Swal.fire("Error", "Something went wrong: " + error, "error");
                        }
                    });
                });
            });   
    </script>
  </body>
</html>
