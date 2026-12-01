<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$stmt = $conn->prepare("SELECT firstname, lastname, email, phone, roles, hobbies, github, profile_image FROM forums WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="thishome.css">
</head>
<body>
    <div class="box">
        <div class="header">
            <h2>Welcome, <?php echo htmlspecialchars($user['firstname']) ?></h2>
            <!-- <a href="list.php" class="btn">Users</a> -->
            <a href="../logout.php" class="btn">Logout</a>
        </div>

        
        <img src="../<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile" class="profile-img">
        <div class="row"><span>Full Name:</span> <b><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></b></div>
        <div class="row"><span>Email:</span> <b><?= htmlspecialchars($user['email']) ?></b></div>
        <div class="row"><span>Phone:</span> <b><?= htmlspecialchars($user['phone']) ?></b></div>
        <div class="row"><span>Role:</span> <b><?= htmlspecialchars($user['roles']) ?></b></div>
        <div class="row"><span>Hobbies:</span> <b><?= htmlspecialchars($user['hobbies']) ?></b></div>        
        <div class="row"><span>GitHub:</span> <a href="<?= htmlspecialchars($user['github']) ?>" target="_blank">View Profile</a></div>
        
    </div>
</body>
</html>