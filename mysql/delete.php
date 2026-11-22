<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }


    $sql4 = "DELETE FROM Users WHERE firstname='Esha'";

   $conn->query($sql4) == true ? print("DONE") : print("no");


?>
