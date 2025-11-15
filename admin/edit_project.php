<?php
include "../php/auth.php";
include "../php/db.php";

// Get the project ID from URL
$id = $_GET['id'];

// Prepare and execute SELECT query using PDO
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$project = $stmt->fetch(PDO::FETCH_ASSOC);

// Optional: redirect if project not found
if (!$project) {
    header("Location: manage_projects.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include "header.php"; ?>

<div class="content">

<h1>Edit Project</h1>

<form action="../php/edit_project_action.php" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($project['id']); ?>">

    <input type="text" name="title" value="<?= htmlspecialchars($project['title']); ?>" required><br><br>

    <textarea name="description" required><?= htmlspecialchars($project['description']); ?></textarea><br><br>

    <button type="submit">Update Project</button>
</form>
</div>
</body>
</html>
