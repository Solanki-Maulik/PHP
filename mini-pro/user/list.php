<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$stmt = $conn->prepare("SELECT firstname, lastname, email, phone, roles, hobbies, github, profile_image FROM forums WHERE id != ? AND (knowns IS NULL OR knowns != 'super')");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$users = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
    <link rel="stylesheet" href="list.css">
</head>
<body>
    <div class="box">
        <div class="header">
            <h2>Other Users</h2>
            <a href="thishome.php" class="btn">
                <button>Back</button>
            </a>
        </div>

        <?php while ($u = $users->fetch_assoc()): ?>
            <div class="user-card">
                
                <img src="../<?= htmlspecialchars($u['profile_image']) ?>" alt="Profile" class="profile-img">
                <div class="row"><span>Name:</span> <b><?= htmlspecialchars($u['firstname'] . ' ' . $u['lastname']) ?></b></div>
                <div class="row"><span>Email:</span> <b><?= htmlspecialchars($u['email']) ?></b></div>
                <div class="row"><span>Phone:</span> <b><?= htmlspecialchars($u['phone']) ?></b></div>
                <div class="row"><span>Role:</span> <b><?= htmlspecialchars($u['roles']) ?></b></div>
                <div class="row"><span>Hobbies:</span> <b><?= htmlspecialchars($u['hobbies']) ?></b></div>
                <div class="row"><span>GitHub:</span> <a href="<?= htmlspecialchars($u['github']) ?>" target="_blank">View Profile</a></div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
