<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }

    $sql3 = "INSERT INTO Users (firstname,lastname) VALUES ('Esha','Solanki')";

    if($conn->query($sql3) === false){
         echo "Error inserting data: " . $conn->error;
    }
    
    else{
        echo "Data inserted successfully";
    }
       
?>