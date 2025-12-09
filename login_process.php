<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Lab_7");

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['matric'] = $row['matric'];
        header("Location: display.php");
        exit();
    }
}

echo "<script>alert('Invalid Credentials');window.location='login.php';</script>";
?>
