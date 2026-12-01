<?php
session_start();
require 'db.php';

$error_msg = '';

if (isset($_POST['sub'])) {
    $email = trim($_POST['email']);
    $pwd = $_POST['pwd'] ?? '';

    $stmt = $conn->prepare('SELECT id, knowns, email, passwords FROM forums WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($pwd, $user['passwords'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['knowns'] = $user['knowns'];
            $stmt->close();

            if ($user['knowns'] === 'super'){
                header('Location: admin/dashboard.php');
            } else {
                header('Location: user/thishome.php');
            }
            exit();
        }
    }

    $stmt->close();
    $error_msg = 'Invalid email or password.';

     if(!empty($error_msg)){
        $_SESSION['error_msg'] = $error_msg;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Maulik Solanki | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Login Form</h2>

            <?php if (!empty($error_msg)): ?>
                <p class="error"><?php echo htmlspecialchars($error_msg); ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="row">
                    <label for="pwd">Password:</label>
                    <div class="pwd-wrap">
                        <input type="password" id="pwd" name="pwd" required>
                        <img src="items/eyeclose.png" id="eyeicon" alt="Show Password">
                    </div>
                </div>

                <div class="btn-row">
                    <input type="submit" id="sub-btn" value="Login" name="sub">
                </div>

                <p class="bottom-text">
                    Not registered yet? <a href="registration.php">Register</a>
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
                eyeicon.src = "items/eyeopen.png";
            } else {
                password.type = "password";
                eyeicon.src = "items/eyeclose.png";
            }
        };
    </script>
</body>
</html>
