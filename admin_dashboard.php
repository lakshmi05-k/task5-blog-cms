<?php
include "db.php";

$user_count =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$post_count =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM posts")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
</head>
<body>

<h2>Admin Dashboard</h2>

<h3>Total Users:
<?php echo $user_count; ?>
</h3>

<h3>Total Posts:
<?php echo $post_count; ?>
</h3>

<a href="view_posts.php">
Manage Posts
</a>

</body>
</html>