<?php 

require 'wordobe.php';


 $sql = "SELECT * FROM forums";

    $result = $conn->query($sql);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo $row["id"]." ".$row["firstname"]." ".$row["email"]."<br>";
        }
    }


?>