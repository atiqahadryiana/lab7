<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Registration</h2>

<form action="register_process.php" method="POST">
    <input type="text" name="matric" placeholder="Matric No" required>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="accessLevel">
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select>

    <button type="submit">Register</button>
</form>

<br>
<a href="login.php">Back to Login</a>
</div>

</body>
</html>
