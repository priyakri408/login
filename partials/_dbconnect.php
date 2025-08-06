<?php
$server="localhost";
$username="root";
$password="";
$database="user123";

$con = mysqli_connect($server, $username, $password, $database);
if(!$con){
//     echo "connected";
// }
// else{
    die("Error". mysqli_connect_error());
}






?>