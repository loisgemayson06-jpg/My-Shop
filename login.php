<?php
session_start();

if (isset($_SESSION['email'])) {
    header("Location: clients.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "users_db";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if ($password == $user['password']) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            header("Location: clients.php");
            exit();
        }
    }

    $_SESSION['login_error'] = "Incorrect email or password";
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>