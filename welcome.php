<?php
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin']!=true){
       header("location:login.php");
       exit;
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

    <title>welcome-<?php echo $_SESSION['username'];  ?> </title>
  </head>
  <body>
 
    <?php require 'partials/_nav.php'  ?>
    <div class="container my-4">

    <div class="alert alert-success" role="alert">
  <h4 class="alert-heading"> welcome-<?php echo $_SESSION['username'];  ?></h4>
  <p>you are logged in as <?php echo $_SESSION['username'];  ?></p>
  <hr>
  <p class="mb-0">Go to Application Form <a href="/login/application.php"> using this link.</a></p>
</div>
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
  </body>
</html>  