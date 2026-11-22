<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }


    $sql4 = "UPDATE Users SET firstname='Esha' WHERE id=2";

    if($conn->query($sql4) === true){
        echo "Record updated successfully";
    }
    
    else{
        echo "Error updating record: " . $conn->error;
    }

    


?>
