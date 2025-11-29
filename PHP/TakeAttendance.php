<?php
//server connection database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "attendencemgt";
    
    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $date = $_POST["date"] ;
    $roll = $_POST['roll'] ;
    

    $sql = "insert into takeattendance(`date`, `roll`) VALUES ('".$date."', '".$roll."');";


    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
      } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
            
     mysqli_close($conn);
?>