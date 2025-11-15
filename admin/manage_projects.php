<?php
include "../php/auth.php";
include "../php/db.php";

// Fetch all projects using PDO
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include "header.php"; ?>

<div class="content">
    <h1>Manage Projects</h1>

    <a href="add_project.php" class="btn add">+ Add Project</a>
    <br><br>

     <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($projects as $p): ?>
            <tr>
                <td><img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>" class="project-img">
</td>
                <td><?php echo $p['title']; ?></td>
                <td><?php echo $p['description']; ?></td>
                <td><?php echo $p['created_at']; ?></td>
                <td>
                    <a href="edit_project.php?id=<?php echo $p['id']; ?>" class="btn edit">Edit</a>
                    <a href="../php/delete_project.php?id=<?php echo $p['id']; ?>" class="btn delete"
                       onclick="return confirm('Delete this project?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>
</body>
</html>
