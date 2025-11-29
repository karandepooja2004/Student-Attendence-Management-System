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

    $query = "SELECT * FROM `addstudent`;";
    $result = $conn->query($query);

    echo "<table border=1>";
    echo "<tr><th>Name</th><th>Roll No</th><th>Branch</th><th>Semester</th><th>Year</th></tr><br>";
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc())
        {
            echo "<tr><td>".$row['name']."</td><td>".$row['rollno']."</td><td>".$row['branch']."</td><td>".$row['sem']."</td><td>".$row['year']."</td></tr><br>";
        // echo $row['name']."<br>";
        // echo $row['rollno']."<br>";
        // echo $row['branch']."<br>";
        // echo $row['sem']."<br>";
        // echo $row['year']."<br>";
        } 
    }  
    else{
        echo "0 Result";
    }
    echo "</table>";
     mysqli_close($conn);

?>