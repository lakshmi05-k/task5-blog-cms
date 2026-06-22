<?php

include "db.php";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query(
    $conn,
    "SELECT * FROM admins
    WHERE username='$username'
    AND password='$password'"
    );

    if(mysqli_num_rows($result)>0)
    {
        header("Location: admin_dashboard.php");
    }
    else
    {
        echo "Invalid Admin Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<form method="POST">

Username:
<input type="text" name="username" required>

<br><br>

Password:
<input type="password" name="password" required>

<br><br>

<button type="submit" name="login">
Login
</button>

</form>

</body>
</html>