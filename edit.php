<?php
//Security And Access Control
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
require_once "config.php";

$id = $name = $email = $phone = $address = $errorMessage = "";

if($_SERVER['REQUEST_METHOD'] == 'GET'){//Its job is to find the right client and fill the form with their existing details.
    if(!isset($_GET["id"])) { header("location: clients.php"); exit; }
    $id = $_GET["id"];
    $result = $conn->query("SELECT * FROM clients WHERE id=$id");
    $row = $result->fetch_assoc();
    if(!$row) { header("location: clients.php"); exit; }
    $name = $row["name"]; $email = $row["email"]; $phone = $row["phone"]; $address = $row["address"];
} else {//It switches from "reading" the database to "collecting" what the user typed in the form.
    $id = $_POST["id"]; $name = $_POST["name"]; $email = $_POST["email"]; $phone = $_POST["phone"]; $address = $_POST["address"];
    if(empty($name)|| empty($email) || empty($phone) || empty($address)){
        $errorMessage = "All the fields are required";
    } else {
        //5. Handle user input
        $stmt = $conn->prepare("UPDATE clients SET name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
        if ($stmt->execute()) {
            header("location: clients.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Edit Client</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
    body {
        background: url('images/background.gif') no-repeat center center fixed; 
        background-size: cover;
        
        display: flex;            
        justify-content: center;   
        align-items: center;      
        min-height: 100vh;         
        margin: 0;                
    }

    .container {
        background: rgba(255, 255, 255, 0.9); 
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        
        position: relative; 
    }
</style>
</head>
<body>
    <div class="container my-5">
        <h2>Edit Client</h2>
        <?php if($errorMessage) echo "<div class='alert alert-warning'>$errorMessage</div>"; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="mb-3"><label>Name</label><input type="text" class="form-control" name="name" value="<?php echo $name; ?>"></div>
            <div class="mb-3"><label>Email</label><input type="text" class="form-control" name="email" value="<?php echo $email; ?>"></div>
            <div class="mb-3"><label>Phone</label><input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>"></div>
            <div class="mb-3"><label>Address</label><input type="text" class="form-control" name="address" value="<?php echo $address; ?>"></div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a class="btn btn-outline-primary" href="clients.php">Cancel</a>
        </form>
    </div>
</body>
</html>