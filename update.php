<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit(); }

$conn = new mysqli("localhost","root","","Lab_7");

$matric = $_GET['matric'];
$result = $conn->query("SELECT * FROM users WHERE matric='$matric'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Update User</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Update User</h2>

<form action="update_process.php" method="POST">
    <input type="hidden" name="matric" value="<?= $user['matric'] ?>">

    <input type="text" name="name" value="<?= $user['name'] ?>" required>

    <select name="accessLevel">
        <option value="student" <?= $user['accessLevel']=="student" ? "selected" : "" ?>>Student</option>
        <option value="lecturer" <?= $user['accessLevel']=="lecturer" ? "selected" : "" ?>>Lecturer</option>
    </select>

    <button type="submit">Update</button>
</form>
</div>

</body>
</html>
