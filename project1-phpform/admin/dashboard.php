<?php 
session_start(); 
require '../db.php'; 

if (!isset($_SESSION['knowns']) || $_SESSION['knowns'] != 'super') { 
    header("Location: ../login.php"); 
    exit(); 
} 

$sql = "SELECT id, firstname, lastname, email, roles, profile_image FROM forums WHERE knowns IS NULL OR knowns != 'super'"; 
$result = mysqli_query($conn, $sql); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="box">
        <div class="top-bar">
            <h2>Admin Dashboard</h2>
            <div class="top-btns">
                <a href="create.php" class="btn btn-create">+ Create User</a>
                <a href="../logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td>
                        
                    <img src="../<?= htmlspecialchars($row["profile_image"]) ?>" alt="Photo" class="profile-img">   
                    </td>
                    <td><?= htmlspecialchars($row["firstname"] . " " . $row["lastname"]) ?></td>
                    <td><?= htmlspecialchars($row["email"]) ?></td>
                    <td><?= htmlspecialchars($row["roles"]) ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>

                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
