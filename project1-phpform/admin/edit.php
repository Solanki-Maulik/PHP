<?php
session_start();
require '../db.php';

if (!isset($_SESSION['knowns']) || $_SESSION['knowns'] != 'super') {
    header("Location: ../login.php");
    exit();
}




$error_msg = '';
$has_error = false;
$id = $_GET['id'];



if (empty($id)) {
    header("Location: dashboard.php");
    exit();
}

$stmt = mysqli_query($conn, "SELECT * FROM forums WHERE id=$id");
$row = mysqli_fetch_assoc($stmt);

if (!$row) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['update'])) {
    $fn = trim($_POST['firstname'] ?? '');
    $ln = trim($_POST['lastname'] ?? '');
    $em = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $giturl = trim($_POST['giturl'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $raw_password = $_POST['passwords'] ?? '';
    $trimmed_pwd = trim($raw_password);
    

    
    if (empty($fn)) {
        $error_fn = "First name is required.";
        $has_error = true;
    }
    if (empty($ln)) {
        $error_ln = "Last name is required.";
        $has_error = true;
    }
    if (empty($em)) {
        $error_em = "Email is required.";
        $has_error = true;
    }
    if ($raw_password !== '' && (empty($trimmed_pwd) || strlen($trimmed_pwd) < 8)) {
        $error_pwd = "Password cannot be blank spaces and must be at least 8 characters.";
        $has_error = true;
    }
    if (empty($phone)) {
        $error_phone = "Phone number is required.";
        $has_error = true;
    } elseif (strlen($phone) != 10 || !is_numeric($phone)) {
        $error_phone = "Phone number must be 10 digits.";
        $has_error = true;
    }

   

    
    $new_image_path = '';
    if (!$has_error && !empty($_FILES['profile_image']['name'])) {
        $targetdir     = "uploads/";
        $imageFileType = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $filename      = basename($_FILES['profile_image']['name']);
        $targetfile    = $targetdir . $filename;
        $temporaryfile = $_FILES['profile_image']['tmp_name'];

        if ($_FILES['profile_image']['size'] > 2097152) {
            $error_msg = "File is too large. Maximum size is 2MB.";
            $has_error = true;
        } elseif ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            $error_msg = "Only JPG, JPEG, and PNG files are allowed.";
            $has_error = true;
        } elseif (!move_uploaded_file($temporaryfile, "../" . $targetfile)) {
            $error_msg = "Error uploading the file.";
            $has_error = true;
        } else {
            $new_image_path = $targetfile;
        }
    }


    if (!$has_error) {
        if (!empty($trimmed_pwd)) {
            $hashed_password = password_hash($trimmed_pwd, PASSWORD_DEFAULT);
            $result = mysqli_query($conn, "UPDATE forums SET firstname='$fn', lastname='$ln', email='$em', passwords='$hashed_password', phone='$phone' WHERE id=$id");
        }
            if(!empty($role)) {
            $result = mysqli_query($conn, "UPDATE forums SET firstname='$fn', lastname='$ln', email='$em', passwords='$hashed_password', phone='$phone' , roles='$role' WHERE id=$id");
        } if (!empty($new_image_path)) {
            $stmt = mysqli_query($conn, "UPDATE forums SET firstname='$fn', lastname='$ln', email='$em', passwords='$hashed_password', phone='$phone', profile_image='$new_image_path' WHERE id=$id");
        }
         else {
            $result = mysqli_query($conn, "UPDATE forums SET firstname='$fn', lastname='$ln', email='$em', phone='$phone' WHERE id=$id");
        }

        

        header("Location: dashboard.php");
        exit();
    }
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
        <form method="POST" enctype="multipart/form-data" >
            <label>First Name</label>
            <input type="text" name="firstname" value="<?= htmlspecialchars($_POST['firstname'] ?? $row['firstname']); ?>" pattern=".*\S+.*" required>
            <?php if (!empty($error_fn)): ?>
                <p class="error"><?= htmlspecialchars($error_fn) ?></p>
            <?php endif; ?>

            <label>Last Name</label>
            <input type="text" name="lastname" value="<?= htmlspecialchars($_POST['lastname'] ?? $row['lastname']); ?>" pattern=".*\S+.*" required>
            <?php if (!empty($error_ln)): ?>
                <p class="error"><?= htmlspecialchars($error_ln) ?></p>
            <?php endif; ?>

            <label>Date of Birth</label>
            <input type="date" name="dob" value="<?= htmlspecialchars($_POST['dob'] ?? $row['dob']); ?>" pattern=".*\S+.*" required>
            <?php if (!empty($error_dob)): ?>
                <p class="error"><?= htmlspecialchars($error_dob) ?></p>
            <?php endif; ?>

            <label>Phone</label>
            <input type="tel" name="phone" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" value="<?= htmlspecialchars($_POST['phone'] ?? $row['phone']); ?>" pattern=".*\S+.*" required>
            <?php if (!empty($error_phone)): ?>
                <p class="error"><?= htmlspecialchars($error_phone) ?></p>
            <?php endif; ?>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $row['email']); ?>" oninput="this.value = this.value.replace(/\s/g, '')" pattern=".*\S+.*" required>
            <?php if (!empty($error_em)): ?>
                <p class="error"><?= htmlspecialchars($error_em) ?></p>
            <?php endif; ?>

            <label>Password</label>
            <div class="pwd-wrap">
                <input type="password" id="pwd" name="passwords" placeholder="Keep blank to not change password" minlength="8" pattern=".*\S+.*">
                <i class="fa-solid fa-eye-slash" id="eyeicon" style="cursor: pointer;"></i>
            </div>
            <?php if (!empty($error_pwd)): ?>
                <p class="error"><?= htmlspecialchars($error_pwd) ?></p>
            <?php endif; ?>

            <label>GitHub URL</label>
            <input type="url" name="giturl" value="<?= htmlspecialchars($_POST['giturl'] ?? $row['github']); ?>" pattern=".*\S+.*" >
            <?php if (!empty($error_giturl)): ?>
                <p class="error"><?= htmlspecialchars($error_giturl) ?></p>
            <?php endif; ?>

            <label>Current Role</label>
            <input type="text" value="<?= htmlspecialchars($row['roles']); ?>" readonly>


            <label>Update Role</label>
            <select name="role">
                <option value="Website-Developer">Website Developer</option>
                <option value="Mobile-Developer">Mobile Developer</option>
                <option value="Software-Developer">Software Developer</option>
                <option value=".NET-Developer">.NET Developer</option>

            </select>
            <?php if (!empty($error_role)): ?>
                <p class="error"><?= htmlspecialchars($error_role) ?></p>
            <?php endif; ?>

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