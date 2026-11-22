<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }

    else{
        echo "Connected successfully";
    }

?>