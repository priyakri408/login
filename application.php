<?php
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin']!=true){
       header("location:login.php");
       exit;
}
include 'partials/_dbconnect.php';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];

   
    if (isset($_FILES['resume'])) {
        $file_name = $_FILES['resume']['name'];
        $file_tmp = $_FILES['resume']['tmp_name'];
        $folder ="uploads/".$file_name;
        move_uploaded_file($file_tmp, $folder);
      
    }

   
   $sql= "insert into `application`( `fullname`, `email`, `dob`, `phone`, `address`, `qualification`, `experience`, `skills`, `resume`, `submitted_at`) values( '$name','$email', '$dob', '$phone', '$address', '$qualification', '$experience' , '$skills', '$folder',current_timestamp())";
   $result= mysqli_query($con,$sql);
    
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
     <strong>Success!</strong> Application submitted successfully!
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
     </button>
   </div>' ;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="app.css">
</head>
<body>
   
    
     <h2>CANDIDATE REGISTRATION PORTAL</h2>
    <form action="application.php" method="POST" enctype="multipart/form-data">
        <label>Full Name:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="dob" required><br><br>

        <label>Phone Number:</label><br>
        <input type="text" name="phone" required><br><br>

        <label>Address:</label><br>
        <textarea name="address" required></textarea><br><br>

        <label>Highest Qualification:</label><br>
        <input type="text" name="qualification" required><br><br>

        <label>Experience (in years):</label><br>
        <input type="number" name="experience"><br><br>

        <label>Skills:</label><br>
        <input type="text" name="skills"><br><br>

        <label>Upload resume:</label><br>
        <input type="file" name="resume" required><br><br>

        <label>
            <input type="checkbox" required> I declare that the above information is true.
        </label><br><br>

        <button type="submit">Submit Application</button>
       

       
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
