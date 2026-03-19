<?php
session_start();
include "db.php";

$message = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if($password == $user['password']){
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        }
    }

    $message = "Invalid username or password. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body class="login-page">

    <div class="login-bg-shape shape1"></div>
    <div class="login-bg-shape shape2"></div>

    <div class="login-wrapper">
        <div class="login-box minimized" id="loginBox">
            <span class="neon-line top-left"></span>
            <span class="neon-line right-mid"></span>
            <span class="neon-line left-mid"></span>
            <span class="neon-line bottom-right"></span>

            <span class="spark pink"></span>
            <span class="spark blue"></span>

            <div class="mini-login-label" id="miniLabel">❤ LOGIN ❤</div>

            <div class="login-panel">
                <div class="login-title">❤ LOGIN ❤</div>

                <?php if($message != ""): ?>
                    <div class="login-message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form method="POST" class="login-form" autocomplete="off">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>

                    <button type="submit" name="login" class="login-btn">Sign in</button>

                    <div class="login-bottom">
                        <a href="forgot_password.php" class="login-forgot">Forgot Password?</a>
                        <span class="login-heart">❤</span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const loginBox = document.getElementById("loginBox");

        loginBox.addEventListener("mouseenter", function () {
            loginBox.classList.remove("minimized");
        });

        loginBox.addEventListener("mouseleave", function () {
            loginBox.classList.add("minimized");
        });
    </script>

</body>
</html>