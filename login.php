<?php

include "db.php";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'"
    );

    if(mysqli_num_rows($result) > 0)
    {
        header("Location: dashboard.php");
    }
    else
    {
        echo "Invalid Email or Password";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>User Login</h2>

<form method="POST">

Email:
<input type="email" name="email" required>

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