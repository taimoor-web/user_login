<?php  
$server="localhost";
$username ="root";
$password ="";
$database ="users";

$conn = mysqli_connect($server, $username, $password, $database);

if(!$conn){
//     echo "Successfully Connected";
// }
// else{
    die("Connection failed: " . $conn->connect_error);
}
?>