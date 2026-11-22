<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn == false) {
        echo("Connection failed" . $conn->connect_error);
    }


    $sql4 = "SELECT id, firstname, lastname FROM Users WHERE firstname='Esha'";

    $result = $conn->query($sql4);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo $row["id"]." ".$row["firstname"]." ".$row["lastname"]."<br>";
        }
    }


?>
