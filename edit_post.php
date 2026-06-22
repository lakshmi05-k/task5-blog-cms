<?php

include "db.php";

$id = $_GET['id'];

$post = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM posts WHERE id=$id")
);

if(isset($_POST['update']))
{
$title = $_POST['title'];
$content = $_POST['content'];
$author = $_POST['author'];

mysqli_query(
$conn,
"UPDATE posts
SET title='$title',
content='$content',
author='$author'
WHERE id=$id"
);

echo "Post Updated Successfully";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">

Title:
<input type="text" name="title"
value="<?php echo $post['title']; ?>">

<br><br>

Content:
<textarea name="content"><?php echo $post['content']; ?></textarea>

<br><br>

Author:
<input type="text" name="author"
value="<?php echo $post['author']; ?>">

<br><br>

<button type="submit" name="update">
Update Post
</button>

</form>

</body>
</html>