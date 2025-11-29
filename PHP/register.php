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
    $FName = $_POST["Name"] ;
    $department = $_POST['dep'] ;
    $mobileno = $_POST['MobNo'];

    $sql = "insert into registration(`Name`, `dep`, `MobNo`) VALUES ('".$FName."', '".$department."', '".$mobileno."');";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
      } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
            
     mysqli_close($conn);
?>