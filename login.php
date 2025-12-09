<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<form action="login_process.php" method="POST">
    <input type="text" name="matric" placeholder="Matric No" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

<br>
<a href="registration.php">Register New User</a>
</div>

</body>
</html>
