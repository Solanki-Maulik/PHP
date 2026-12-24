<?php 
session_start();
require 'wordobe.php';

if (isset($_POST['sub'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $pwd = $conn->real_escape_string($_POST['pwd']);

  
    $sql = "SELECT * FROM forums WHERE email='$email' AND passwords='$pwd'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['passwords'] = $user['passwords'];
        
        
        if (($user['email'] == 'w1112w@g.in') || ($user['passwords'] == 'in1112')) {
            header("Location: dashboard.php");
        } else {
            header("Location: thishome.php");
        }
        exit();
    } 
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
        <div class="form">
            <form action="" method="POST">
                <h4>Login Form</h4>
            
                <label for="email">Email: </label>
                <input type="email" id="email" name="email" required><br><br>
                
                <label for="pwd">Password: </label>
                <input type="password" id="pwd" name="pwd" required><br><br>
                
                <input type="submit" id="sub-btn" value="Submit" name="sub"><br><br>

                Not register ? <a href="registration.php">Register</a>
            </form>
        </div>
    </div>
</body>
</html>