<?php
session_start();
require 'wordobe.php';

if (!isset($_SESSION['email']) || $_SESSION['email'] != 'w1112w@g.in') {
    header('Location: login.php');
    exit();
}


if (isset($_GET['id'])) {
    $id = $_GET['id']; 
    
    
    $sql = "DELETE FROM forums WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php"); 
        exit();
    } else {
        echo $conn->error;
    }
}
?>
