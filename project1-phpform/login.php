<?php
session_start();
require 'db.php';

$error_msg = '';
$email = '';

if (isset($_POST['sub'])) {
    $email = trim($_POST['email'] ?? '');
    $pwd = trim($_POST['pwd'] ?? '');

   
    if (empty($email) || empty($pwd)) {
        $error_msg = 'Email and password cannot be empty or blank spaces.';
    } else {
        $stmt = mysqli_query($conn, 'SELECT id, knowns, email, passwords FROM forums WHERE email = "' . $email . '"');
        $result = mysqli_fetch_assoc($stmt);

        if ($user = $result) {
            if (password_verify($pwd, $user['passwords'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['knowns'] = $user['knowns'];
                mysqli_close($conn);

                if ($user['knowns'] === 'super') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: user/thishome.php');
                }
                exit();
            }
        }

        mysqli_close($conn);
        $error_msg = 'Invalid email or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Maulik Solanki | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>  
    <div class="container">
        <div class="form-box">
            <h2>Login Form</h2>

            <?php if (!empty($error_msg)): ?>
                <p class="error"><?php echo htmlspecialchars($error_msg); ?></p>
            <?php endif; ?>

            <form action="" method="POST" novalidate>
                <div class="row">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" pattern=".*\S+.*"  oninput="this.value = this.value.replace(/\s/g, '')">
                </div>

                <div class="row">
                    <label for="pwd">Password:</label>
                    <div class="pwd-wrap">
                        <input type="password" id="pwd" name="pwd" pattern=".*\S+.*">
                        <i class="fa-solid fa-eye-slash" id="eyeicon" style="cursor: pointer;"></i>
                    </div>
                </div>

                <div class="btn-row">
                    <input type="submit" id="sub-btn" value="Login" name="sub">
                </div>

                <p class="bottom-text">
                    Not registered yet? <a href="index.php">Register</a>
                </p>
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