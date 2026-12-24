<?php 
session_start();
require 'wordobe.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Maulik Solanki | HTML CSS Developer</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta charset="UTF-8">
        <link rel="stylesheet" href="login.css">
         
    </head>
<body>
   
    <div class="page-content-intro">
        
        
       
        <div class="form" class="form">
        <form action="" method="POST">
            
        Hello This is Home Page 

        <a href="login.php">Logout</a>

        </form>
       
        
       
    </div>
   
</body>
</html>