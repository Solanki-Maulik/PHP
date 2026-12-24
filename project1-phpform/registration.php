<?php
session_start();
require 'db.php';

$error_msg = '';

if (isset($_POST['sub'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $dob = $_POST['dob'];
    $gender = $_POST['radio'] ?? '';
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $pwd = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
    $giturl = $_POST['giturl'] ?? '';
    $role = $_POST['role'];

    if (isset($_POST['hobbies'])) {
        $hobby = implode(", ", $_POST['hobbies']);
    } else {
        $hobby = "None";
    }

    $imagePath = '';

    if (!empty($_FILES["profile_img"]["name"])) {
        $targetdir = "../uploads/";
        $imageFileType = strtolower(pathinfo($_FILES["profile_img"]["name"], PATHINFO_EXTENSION));
        $filename = basename($_FILES["profile_img"]["name"]);
        $targetfile = $targetdir . $filename;
        $temporaryfile = $_FILES["profile_img"]["tmp_name"];
        $uploadOk = 1;

        if ($_FILES["profile_img"]["size"] > 2097152) {
            $error_msg = "Sorry, your file is too large (Max 2MB).";
            $uploadOk = 0;
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            $error_msg = "Sorry, only JPG, JPEG & PNG files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($temporaryfile, $targetfile)) {
                $imagePath = "uploads/" . $filename;
            } else {
                $error_msg = "Sorry, there was an error uploading your file.";
            }
        }
    }

     if(!empty($error_msg)){
        $_SESSION['error_msg'] = $error_msg;
    }

    if (empty($error_msg)) {
        $stmt = $conn->prepare("INSERT INTO forums (firstname, lastname, dob, gender, phone, email, passwords, github, roles, hobbies, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $fname, $lname, $dob, $gender, $phone, $email, $pwd, $giturl, $role, $hobby, $imagePath);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error_msg = $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="registration.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Registration</h2>
            <?php if (!empty($error_msg)): ?>
                <p class="error"><?= htmlspecialchars($error_msg) ?></p>
            <?php endif; ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <label for="fname">First Name:</label>
                    <input type="text" id="fname" name="fname" required>
                </div>
                <div class="row">
                    <label for="lname">Last Name:</label>
                    <input type="text" id="lname" name="lname" required>
                </div>
                <div class="row">
                    <label for="dob">Date of Birth:</label>
                    <input type="date" id="dob" name="dob" required>
                </div>
                <div class="row">
                    <label>Gender:</label>
                    <div class="inline-options">
                        <label><input type="radio" name="radio" value="Male" > Male</label>
                        <label><input type="radio" name="radio" value="Female"> Female</label>
                    </div>
                </div>
                <div class="row">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>
                <div class="row">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="row">
                    <label for="pwd">Set Password:</label>
                    <div class="pwd-wrap">
                        <input type="password" id="pwd" name="pwd" minlength="8" required>
                        <i class="fa-solid fa-eye-slash" id="eyeicon" style="cursor: pointer;"></i>
                    </div>
                </div>
                <div class="row">
                    <label for="giturl">GitHub URL:</label>
                    <input type="url" id="giturl" name="giturl">
                </div>
                <div class="row">
                    <label for="role">Role:</label>
                    <select id="role" name="role">
                        <option value="Website-Developer">Website Developer</option>
                        <option value="Mobile-Developer">Mobile Developer</option>
                        <option value="Software-Developer">Software Developer</option>
                        <option value=".NET Developer">.NET Developer</option>
                    </select>
                </div>
                <div class="row">
                    <label>Hobbies:</label>
                    <div class="inline-options">
                        <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
                        <label><input type="checkbox" name="hobbies[]" value="Walk"> Walking</label>
                        <label><input type="checkbox" name="hobbies[]" value="Read"> Reading</label>
                    </div>
                </div>
                <div class="row">
                    <label for="profile_img">Profile Image:</label>
                    <input type="file" id="profile_img" name="profile_img" accept="image/*" required>
                </div>
                <div class="btn-row">
                    <input type="submit" id="sub-btn" value="Submit" name="sub">
                    <input type="reset" id="rt-btn" value="Reset" name="reset">
                </div>
                <p class="bottom-text">Already have an account? <a href="login.php">Login here</a></p>
            </form>
        </div>
    </div>
    <script>
        let eyeicon = document.getElementById("eyeicon");
        let password = document.getElementById("pwd");

        eyeicon.onclick = function () {
            if (password.type === "password") {
                password.type = "text";
                eyeicon.classList.replace("fa-eye-slash", "fa-eye");
            } else {
                password.type = "password";
                eyeicon.classList.replace("fa-eye", "fa-eye-slash");
            }
        };
    </script>
</body>
</html>