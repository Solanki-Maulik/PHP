<?php
session_start();
require '../db.php';

if (!isset($_SESSION['knowns']) || $_SESSION['knowns'] != 'super') {
    header("Location: ../login.php");
    exit();
}



$error_msg = '';
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $fn = $_POST['firstname'];
    $ln = $_POST['lastname'];
    $em = $_POST['email'];
    $phone = $_POST['phone'];
    $raw_password = $_POST['passwords'];

    if (!empty($raw_password)) {
        $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE forums SET firstname=?, lastname=?, email=?, passwords=?, phone=? WHERE id=?");
        $stmt->bind_param("sssssi", $fn, $ln, $em, $hashed_password, $phone, $id);
    } else {
        $stmt = $conn->prepare("UPDATE forums SET firstname=?, lastname=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("ssssi", $fn, $ln, $em, $phone, $id);
    }
    $stmt->execute();
    $stmt->close();

    if (empty($_POST['firstname']) || empty($_POST['lastname']) || empty($_POST['email']) || empty($_POST['phone'])) {
        $error_msg = "All fields are required.";
    }

    if (!empty($_FILES['profile_image']['name'])) {
        $targetdir = "uploads/";
        $imageFileType = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $filename = basename($_FILES['profile_image']['name']);
        $targetfile = $targetdir . $filename;
        $temporaryfile = $_FILES['profile_image']['tmp_name'];

        $uploadOk = 1;

        if ($_FILES['profile_image']['size'] > 2097152) {
            $error_msg = "File is too large. Maximum size is 2MB.";
            $uploadOk = 0;
        } else {
            $uploadOk = 1;
        }

        if ($uploadOk == 1) {
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                $error_msg = "Only JPG, JPEG, and PNG files are allowed.";
                $uploadOk = 0;
            } else {
                $uploadOk = 1;
            }
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($temporaryfile, "../" . $targetfile)) {
                $stmt = $conn->prepare("UPDATE forums SET profile_image = ? WHERE id = ?");
                $stmt->bind_param("si", $targetfile, $id);
                $stmt->execute();
                $stmt->close();
            } else {
                $error_msg = "Error uploading the file.";
            }
        }
    }

    if (empty($error_msg)) {
        header("Location: dashboard.php");
        exit();
    }
}

    if(!empty($error_msg)){
        $_SESSION['error_msg'] = $error_msg;
    }

$stmt = $conn->prepare("SELECT * FROM forums WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <div class="box">
        <h2>Edit User</h2>
        <form method="POST" enctype="multipart/form-data">
             
            <label>First Name</label>
            <input type="text" name="firstname" value="<?= htmlspecialchars($row['firstname']); ?>" required>

            <label>Last Name</label>
            <input type="text" name="lastname" value="<?= htmlspecialchars($row['lastname']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" required>

            <label>Password</label>
            <div class="pwd-wrap">
                <input type="password" id="pwd" name="passwords" placeholder="Keep blank to not change password" minlength="8">
                <i class="fa-solid fa-eye-slash" id="eyeicon" style="cursor: pointer;"></i>
            </div>

            <label>Phone</label>
            <input type="tel" name="phone" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" value="<?= htmlspecialchars($row['phone']); ?>" required>

            <label>Current Profile Image</label>
            
            <img src="../<?= htmlspecialchars($row['profile_image']); ?>" alt="Profile" class="profile-img">
            
               

            <label>Profile Image</label>
            <input type="file" name="profile_image" accept="image/png, image/jpeg">
            <?php if (!empty($error_msg)): ?>
                <p class="error"><?= htmlspecialchars($error_msg) ?></p>
            <?php endif; ?>

            <div class="btns">
                <button type="submit" name="update">Update</button>
                <a href="dashboard.php">Back</a>
            </div>
        </form>
    </div>

    <script>
        const eyeicon = document.getElementById("eyeicon");
        const password = document.getElementById("pwd");

        eyeicon.onclick = function () {
            if (password.type === "password") {
                password.type = "text";
                eyeicon.classList.remove("fa-eye-slash");
                eyeicon.classList.add("fa-eye");
            } else {
                password.type = "password";
                eyeicon.classList.remove("fa-eye");
                eyeicon.classList.add("fa-eye-slash");
            }
        };
    </script>
</body>
</html>