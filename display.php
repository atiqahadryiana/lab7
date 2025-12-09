<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "Lab_7");
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2 style="text-align:center;">User List</h2>

<table>
<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['matric'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['accessLevel'] ?></td>
    <td class="action-links">
        <a href="update.php?matric=<?= $row['matric'] ?>">Update</a>
        <a href="delete.php?matric=<?= $row['matric'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<br><br>
<a href="logout.php" style="margin-left:20px;">Logout</a>

</body>
</html>
