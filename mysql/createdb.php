<?php

    $servername = "localhost";
    $username = "root";
    $password = "";


    $conn = new mysqli($servername, $username, $password);


    $sql1="CREATE DATABASE formdata";

    if($conn->query($sql1) === true){
        echo "Database created successfully";
    }
    else{
        echo "Error creating database: " . $conn->error;
    }
?>