<?php 

session_start();

if (!empty($_SESSION['error_msg'])) {
    $error_msg = $_SESSION['error_msg'];
    echo "This is the error message:= " . $error_msg;
}

?>