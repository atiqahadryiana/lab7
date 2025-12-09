<?php
$conn = new mysqli("localhost", "root", "", "Lab_7");

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$accessLevel = $_POST['accessLevel'];

$sql = "INSERT INTO users (matric, name, password, accessLevel) 
        VALUES ('$matric', '$name', '$password', '$accessLevel')";

if ($conn->query($sql)) {
    echo "<script>alert('Registration Successful');window.location='login.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
