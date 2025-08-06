<?php
$showAlert=false;
$showError= false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
include 'partials/_dbconnect.php';
$user = $_POST["username"];
$password = $_POST["password"];
$cpassword = $_POST["cpassword"];
// $exists=false;

$existSql="select * from users where username = '$user' ";
$result= mysqli_query($con, $existSql);
$numExistRows = mysqli_num_rows($result);
if($numExistRows > 0){
  $showError = "username already exists";
}
 else{
if (!preg_match("/^[a-zA-Z\s]+$/", $user)) {
    $showError = "Username must contain only letters and white space";
} elseif (strlen($password) < 6 || 
          !preg_match("/[A-Za-z]/", $password) || 
          !preg_match("/[0-9]/", $password) || 
          !preg_match("/[!$@%]/", $password)) {
    $showError = "Password must be at least 6 characters and include letters, numbers, and special characters (!$@%)";
} elseif ($password !== $cpassword) {
    $showError = "Passwords do not match";
} else {
    $sql = "INSERT INTO `users` (`username`, `password`, `date`) VALUES ( '$user', '$password', current_timestamp())";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $showAlert = true;
    } else {
        $showError = "Something went wrong. Please try again.";
    }
}

}
}


?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
      integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

       <link rel="stylesheet" href="style.css">
       <link rel="stylesheet" href="captcha.css">  

    <title>signup</title>
  </head>
  <body onload="generateCaptcha()">
    <?php require 'partials/_nav.php'  ?>
    <?php
    if($showAlert){
      
     echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
     <strong>Success!</strong> your account is created and you can now login
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
     </button>
   </div>' ;
    }

     if($showError){
      
     echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
     <strong>Error!</strong> '.$showError.'
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
     </button>
   </div>' ;
    }
   ?>
    <div class="container my-2">
     <h3 class="text-center" >SIGN UP TO OUR WEBSITE</h3>

<form action="/login/signup.php" method="POST" onsubmit="return validateCaptcha()">

  <div class="form-group ">
    <label for="username" >Username</label>
    <input type="text" class="form-control" id="username" name="username">
</div>
  <div class="form-group">
    <label for="password" >Password</label>
    <input type="password" class="form-control" id="password" name="password">
  </div>
  <div class="form-group ">
     <label for="cpassword" >Confirm Password</label>
    <input type="password" class="form-control" id="cpassword" name="cpassword">
    <small id="emailHelp" class="form-text">Make sure to type the same password</small>
  </div>

  <div class="form-group">
        <input type="text" class="form-control" id="captcha-input" placeholder="Enter captcha" required>
        <div id="captcha-error" class="error-msg"></div>
      </div>

  <div class="form-group captcha-box">
        <div id="captcha"></div>
        <span class="refresh" onclick="generateCaptcha()"> &#x21bb;</span>
      </div>

  <button type="submit" class="btn btn-primary col-md-12">Signup</button>
<p class="mb-0">already have an account go to login page<a href="/login/login.php"> using this link.</a></p>
</div>
</form>
</div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
      integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0Ie9n8wKU7iGFAV0GUJyfF0fs0z6M6Q"
      crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
      integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IoY5n3zVgzTtmI3UksdQRVvoxMfooAo"
      crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
      integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4h7/7WoiqfktJ0oud8GCExl30g8ifWbB6"
      crossorigin="anonymous"></script>
     
    <script src="captcha.js"></script>
 
  </body>
</html>