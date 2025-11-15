<?php
include "../php/auth.php";
include "../php/db.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_blogs.php");
    exit;
}

// Fetch blog
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = :id");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    header("Location: manage_blogs.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Blog</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Edit Blog</h1>

    <form action="../php/edit_blog_action.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $blog['id']; ?>">

        <input type="text" name="title" value="<?= htmlspecialchars($blog['title']); ?>" placeholder="Title" required><br><br>

        <textarea name="content" rows="8" placeholder="Content" required><?= htmlspecialchars($blog['content']); ?></textarea><br><br>

        <?php if($blog['image']): ?>
            <img src="../uploads/blog_images/<?= htmlspecialchars($blog['image']); ?>" width="200" alt="Current Image"><br><br>
        <?php endif; ?>

        <label>Change Image (optional):</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Update Blog</button>
    </form>
</div>

</body>
</html>
