<?php

include "db.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM posts WHERE id=$id"
);

echo "Post Deleted Successfully";

?>

<br><br>

<a href="view_posts.php">
Back to Posts
</a>