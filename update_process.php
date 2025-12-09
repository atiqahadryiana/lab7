<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit(); }

$conn = new mysqli("localhost","root","","Lab_7");

$matric = $_POST['matric'];
$name = $_POST['name'];
$accessLevel = $_POST['accessLevel'];

$sql = "UPDATE users SET name='$name', accessLevel='$accessLevel' WHERE matric='$matric'";

if ($conn->query($sql)) {
    header("Location: display.php");
} else {
    echo "Update failed!";
}
?>
