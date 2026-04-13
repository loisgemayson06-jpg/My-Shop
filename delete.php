<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
require_once "config.php";

if(isset($_GET["id"])){
    $id = (int)$_GET["id"];
    $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("location: clients.php");
exit;
?>