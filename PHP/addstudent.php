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
    $name = $_POST["name"] ;
    $rollno = $_POST['rollno'] ;
    $branch = $_POST['branch'];
    $sem = $_POST['sem'] ;
    $year = $_POST['year'];

    $sql = "insert into addstudent(`name`, `rollno`, `branch`, `sem`, `year`) VALUES ('".$name."', '".$rollno."', '".$branch."', '".$sem."', '".$year."');";


    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
      } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
            
     mysqli_close($conn);
?>