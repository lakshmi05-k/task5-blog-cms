<?php
include "db.php";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query(
    $conn,
    "INSERT INTO users(name,email,password)
    VALUES('$name','$email','$password')"
    );

    echo "Registration Successful";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">

Name:
<input type="text" name="name" required>
<br><br>

Email:
<input type="email" name="email" required>
<br><br>

Password:
<input type="password" name="password" required>
<br><br>

<button type="submit" name="register">
Register
</button>

</form>

</body>
</html>