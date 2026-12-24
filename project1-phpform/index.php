<?php
session_start();
require 'db.php';

$error_msg = '';
$has_error = false;

if (isset($_POST['sub'])) {
    $fname   = trim($_POST['fname'] ?? '');
    $lname   = trim($_POST['lname'] ?? '');
    $dob     = trim($_POST['dob'] ?? '');
    $gender  = $_POST['radio'] ?? '';
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $raw_pwd = trim($_POST['pwd'] ?? '');
    $giturl  = trim($_POST['giturl'] ?? '');
    $role    = trim($_POST['role'] ?? '');
    if (isset($_POST['hobbies'])) {
    $hobby = implode(", ", $_POST['hobbies']);
    } else {
    $hobby = "None";
    }

    $imagePath = '';

    if (empty($fname)) {
        $error_fname = "Firstname is required.";
        $has_error = true;
    }
    if (empty($lname)) {
        $error_lname = "Lastname is required.";
        $has_error = true;
    }
    if (empty($dob)) {
        $error_dob = "Date of Birth is required.";
        $has_error = true;
    }
    if (empty($gender)) {
        $error_gender = "Gender is required.";
        $has_error = true;
    }
    if (empty($phone)) {
        $error_phone = "Phone number is required.";
        $has_error = true;
    } elseif (strlen($phone) != 10) {
        $error_phone = "Phone number must be 10 digits.";
        $has_error = true;
    }
    if (empty($email)) {
        $error_email = "Email is required.";
        $has_error = true;
    }
    if (empty($raw_pwd)) {
        $error_pwd = "Password is required.";
        $has_error = true;
    } elseif (strlen($raw_pwd) < 8) {
        $error_pwd = "Password must be at least 8 characters.";
        $has_error = true;
    }
    if (empty($role)) {
        $error_role = "Role is required.";
        $has_error = true;
    }

    if(empty($_FILES['profile_img']['name'])) {
        $error_msg = "Profile image is required.";
        $has_error = true;
    }

    if (!$has_error) {
        if (!empty($_FILES["profile_img"]["name"])) {
            $targetdir = "uploads/";
            $filename = basename($_FILES["profile_img"]["name"]);
            $targetfile = $targetdir . $filename;
            $temporaryfile = $_FILES["profile_img"]["tmp_name"];
            $imageFileType = strtolower(pathinfo($targetfile, PATHINFO_EXTENSION));

            if ($_FILES["profile_img"]["size"] > 2097152) {
                $error_msg = "Sorry, your file is too large (Max 2MB).";
                $has_error = true;
            } elseif ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                $error_msg = "Sorry, only JPG, JPEG & PNG files are allowed.";
                $has_error = true;
            } else {
                if (move_uploaded_file($temporaryfile, $targetfile)) {
                    $imagePath = "uploads/" . $filename;
                } else {
                    $error_msg = "Sorry, there was an error uploading your file.";
                    $has_error = true;
                }
            }
        } else {
            $error_msg = "Profile image is required.";
            $has_error = true;
        }
    }

    if (!$has_error) {
        $pwd = password_hash($raw_pwd, PASSWORD_DEFAULT);
        $stmt = mysqli_query($conn, "INSERT INTO forums (firstname, lastname, dob, gender, phone, email, passwords, github, roles, hobbies, profile_image) VALUES ('$fname', '$lname', '$dob', '$gender', '$phone', '$email', '$pwd', '$giturl', '$role', '$hobby', '$imagePath')");

        if ($stmt) {
            header("Location: login.php");
            exit();
        } else {
            $error_msg = mysqli_error($stmt);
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
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <label for="fname">First Name:</label>
                    <input type="text" id="fname" name="fname" pattern=".*\S+.*" required>
                </div>
                <?php if (!empty($error_fname)): ?>
                    <p class="error"><?= htmlspecialchars($error_fname) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="lname">Last Name:</label>
                    <input type="text" id="lname" name="lname" pattern=".*\S+.*" required>
                </div>
                <?php if (!empty($error_lname)): ?>
                    <p class="error"><?= htmlspecialchars($error_lname) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="dob">Date of Birth:</label>
                    <input type="date" id="dob" name="dob"  required>
                </div>
                <?php if (!empty($error_dob)): ?>
                    <p class="error"><?= htmlspecialchars($error_dob) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label>Gender:</label>
                    <div class="gender">
                        <label><input type="radio" name="radio" value="Male"> Male</label>
                        <label><input type="radio" name="radio" value="Female"> Female</label>
                    </div>
                </div>
                <?php if (!empty($error_gender)): ?>
                    <p class="error"><?= htmlspecialchars($error_gender) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" pattern=".*\S+.*" required>
                </div>
                <?php if (!empty($error_phone)): ?>
                    <p class="error"><?= htmlspecialchars($error_phone) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" pattern=".*\S+.*" required>
                </div>
                <?php if (!empty($error_email)): ?>
                    <p class="error"><?= htmlspecialchars($error_email) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="pwd">Set Password:</label>
                    <div class="pwd-wrap">
                        <input type="password" id="pwd" name="pwd" minlength="8" pattern=".*\S+.*" required>
                        <i class="fa-solid fa-eye-slash" id="eyeicon" style="cursor: pointer;"></i>
                    </div>
                </div>
                <?php if (!empty($error_pwd)): ?>
                    <p class="error"><?= htmlspecialchars($error_pwd) ?></p>
                <?php endif; ?>

                <div class="row">
                    <label for="giturl">GitHub URL(Optional):</label>
                    <input type="url" id="giturl" name="giturl">
                </div>

                <div class="row">
                    <label for="role">Role:</label>
                    <select id="role" name="role">
                        <option value="Website-Developer">Website Developer</option>
                        <option value="Mobile-Developer">Mobile Developer</option>
                        <option value="Software-Developer">Software Developer</option>
                        <option value=".NET-Developer">.NET Developer</option>
                    </select>
                </div>
                <?php if (!empty($error_role)): ?>
                    <p class="error"><?= htmlspecialchars($error_role) ?></p>
                <?php endif; ?>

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
                <?php if (!empty($error_msg)): ?>
                    <p class="error"><?= htmlspecialchars($error_msg) ?></p>
                <?php endif; ?>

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