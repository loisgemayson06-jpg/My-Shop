<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
require_once "config.php";

$name = $email = $phone = $address = $errorMessage = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);

    if(empty($name) || empty($email) || empty($phone) || empty($address)){
        $errorMessage = "All fields are required";
    } else {
        $stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if($stmt->get_result()->num_rows > 0){
            $errorMessage = "This email is already registered";
        } else {
            $stmt = $conn->prepare("INSERT INTO clients (name,email,phone,address) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $address);
            if($stmt->execute()){
                header("Location: clients.php");
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>New Client</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
    body {
        background: url('images/background.gif') no-repeat center center fixed; 
        background-size: cover;
        
        /* Centering Logic */
        display: flex;             /* Enables Flexbox layout */
        justify-content: center;   /* Centers horizontally (left to right) */
        align-items: center;       /* Centers vertically (top to bottom) */
        min-height: 100vh;         /* Forces the body to take up the full screen height */
        margin: 0;                 /* Removes default browser spacing */
    }

    .container {
        background: rgba(255, 255, 255, 0.9); 
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        
        /* Keeps your original sizing */
        position: relative; 
    }
</style>
</head>
<body>
    <div class="container my-5">
        <h2>New Client</h2>
        <?php if($errorMessage) echo "<div class='alert alert-warning'>$errorMessage</div>"; ?>
        <form method="post">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" name="name" value="<?php echo $name; ?>">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $email; ?>">
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>">
            </div>
            <div class="mb-3">
                <label>Address</label>
                <input type="text" class="form-control" name="address" value="<?php echo $address; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a class="btn btn-outline-primary" href="clients.php">Cancel</a>
        </form>
    </div>
</body>
</html>