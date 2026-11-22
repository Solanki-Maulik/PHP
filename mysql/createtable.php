<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }



    $sql2="CREATE TABLE Users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(30) NOT NULL,
        lastname VARCHAR(30) NOT NULL
        
    )";

    if($conn->query($sql2) === true){
        echo "Table created successfully";
    }
    else{
        echo "Error creating table: " . $conn->error;
    }
?>