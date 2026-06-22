<?php

include "db.php";

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];

    mysqli_query(
    $conn,
    "INSERT INTO posts(title,content,author)
    VALUES('$title','$content','$author')"
    );

    echo "Post Added Successfully";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>
</head>
<body>

<h2>Create Blog Post</h2>

<form method="POST">

Title:
<input type="text" name="title" required>

<br><br>

Content:
<textarea name="content" required></textarea>

<br><br>

Author:
<input type="text" name="author" required>

<br><br>

<button type="submit" name="submit">
Add Post
</button>

</form>

</body>
</html>