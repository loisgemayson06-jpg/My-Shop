<?php 
session_start(); 

// If already logged in, push them to the clients page immediately
if (isset($_SESSION['email'])) {
    header("Location: clients.php");
    exit();
}

// Aggressive Cache Control - This tells the browser NOT to store the page
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shop Login</title>
    <link rel="stylesheet" href="style.css">

    <script>
        /**
         * The "Anti-Back Button" JavaScript
         * This detects if the page is being loaded from the browser's 
         * 'Back-Forward Cache' (bfcache). If it is, it forces a hard reload.
         */
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || (typeof window.performance != "undefined" && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });
    </script>
</head>
<body>

<div class="container">
    <div class="form-box">
        <form action="login.php" method="POST">
            <h2>Login</h2>
            <?php
                if (isset($_SESSION['login_error'])) {
                    echo '<p style="color: red; text-align: center; margin-bottom: 15px;">'. htmlspecialchars($_SESSION['login_error']) . '</p>';
                    unset($_SESSION['login_error']);
                }
            ?>
            <input type="email" name="email" placeholder="Email" required>
            <div class="password-container">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="button" id="togglePassword" class="show-hide-btn">Show</button>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</div>

<script>
// Your existing password toggle script
const toggleBtn = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
toggleBtn.addEventListener("click", function () {
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleBtn.textContent = "Hide";
    } else {
        passwordInput.type = "password";
        toggleBtn.textContent = "Show";
    }
});
</script>

</body>
</html>