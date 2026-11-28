<?php
session_start();
require 'wordobe.php';

if (!isset($_SESSION['email']) || $_SESSION['email'] != 'w1112w@g.in') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $fn = $conn->real_escape_string($_POST['firstname']);
    $ln = $conn->real_escape_string($_POST['lastname']);
    $em = $conn->real_escape_string($_POST['email']);
    $pwds = $conn->real_escape_string($_POST['passwords']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $conn->query("UPDATE forums SET firstname='$fn', lastname='$ln', email='$em', passwords='$pwds', phone='$phone' WHERE id=$id");
    header("Location: dashboard.php"); 
    exit();
}

$row = $conn->query("SELECT * FROM forums WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
    Firstname:
    <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>"><br><br>
    Lastname:
    <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>"><br><br>
    Email:
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    Password:
    <input type="text" name="passwords" value="<?php echo $row['passwords']; ?>"><br><br>
    Phone:
    <input type="tel" name="phone" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" value="<?php echo $row['phone']; ?>">
    <br><br><button name="update">Update</button>
    <a href="dashboard.php">Back</a>
</form>
