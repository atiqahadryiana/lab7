<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit(); }

$conn = new mysqli("localhost","root","","Lab_7");

$matric = $_GET['matric'];
$conn->query("DELETE FROM users WHERE matric='$matric'");

header("Location: display.php");
?>
