<?php
include "../php/auth.php"; 
include "../php/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
</head>
<body>
<?php include "header.php";?>
<div class="content">
<h1>Add New Project</h1>

<form action="../php/insert_project.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Project Title" required><br><br>
    <textarea name="description" placeholder="Project Description" required></textarea><br><br>
    <label>Project Image:</label>
    <input type="file" name="image" accept="image/*" required><br><br>
    <button type="submit">Save Project</button>
</form>

</div>
</body>
</html>
