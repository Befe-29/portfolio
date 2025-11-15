<?php
include "../php/auth.php";
include "../php/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Post</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Add New Post</h1>

    <form action="../php/insert_post.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Post Title" required><br><br>

        <textarea name="content" placeholder="Post Content" rows="8" required></textarea><br><br>

        <label>Post Image (optional):</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Save Post</button>
    </form>
</div>

</body>
</html>
