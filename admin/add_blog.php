<?php
include "../php/auth.php"; 
include "../php/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Blog</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Add New Blog</h1>

    <form action="../php/insert_blog.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Blog Title" required><br><br>

        <textarea name="content" placeholder="Blog Content" rows="8" required></textarea><br><br>

        <label>Blog Image (optional):</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Save Blog</button>
    </form>
</div>

</body>
</html>
