<?php
include "../php/auth.php";
include "../php/db.php";

$id = $_GET['id'] ?? null;
if (!$id) header("Location: manage_posts.php");

// Fetch post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=:id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$post) header("Location: manage_posts.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include "header.php"; ?>

<div class="content">
    <h1>Edit Post</h1>
    <form action="../php/edit_post_action.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $post['id']; ?>">

        <input type="text" name="title" value="<?= htmlspecialchars($post['title']); ?>" required><br><br>
        <textarea name="content" rows="8" required><?= htmlspecialchars($post['content']); ?></textarea><br><br>

        <?php if($post['image']): ?>
            <img src="../uploads/post_images/<?= htmlspecialchars($post['image']); ?>" width="200" alt="Current Image"><br><br>
        <?php endif; ?>

        <label>Change Image (optional)</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Update Post</button>
    </form>
</div>
</body>
</html>
