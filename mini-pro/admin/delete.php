<?php
session_start();
require '../db.php';

if (!isset($_SESSION['knowns']) || $_SESSION['knowns'] != 'super'){
    header('Location: ../login.php');
    exit();
}


if (isset($_GET['id'])) {
    $id = $_GET['id']; 
    
    
    $sql = "DELETE FROM forums WHERE id = $id";
    
    if (mysqli_query($conn, $sql) === TRUE) {
        header("Location: dashboard.php"); 
        exit();
    } else {
        echo mysqli_error($conn);
    }
}
?>
