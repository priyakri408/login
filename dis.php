<?php
include 'partials/_dbconnect.php';
$disp="SELECT * FROM APPLICATION";
$result = mysqli_query($con, $disp);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>display data</title>
</head>
<style>
    h1{
        text-align:center;
    }
    table{
        text-align:center;
       margin:auto;
        
    }
    tr{
        height:50px; 
               
    }
    .head{
        background-color:#BDBDBD;;
    }
    img{
        border-radius:10px;
         object-fit: cover;
    }
    </style>
<body>

    <h1>Display Data</h1>
    <div class="container">
 <table border='1' width="100%"> 
    <thead class="head">
            <tr>
                <th>FULL NAME</th>
                <th>EMAIL</th>
                <th>DATE OF BIRTH</th>
                <th>PHONE NUMBER</th>
                <th>RESUME</th>
            </tr>
</thead>

<?php
while($row= mysqli_fetch_array($result)){
             echo "<tr>";
             echo "<td>" . $row['fullname'] . "</td>";
             echo "<td>" . $row['email'] . "</td>";
             echo "<td>" . $row['dob'] . "</td>";
             echo "<td>" . $row['phone'] . "</td>";
            echo "<td><img height=100px width=100px src='http://localhost/login/".$row['resume']."'></td>";
            echo "</tr>";
}
?>
</div>
</body>
</html>


   
   




