<?php
include "../php/auth.php";
include "../php/db.php";

$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Posts</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Manage Posts</h1>
    <a href="add_post.php" class="btn">+ Add New Post</a><br><br>

    <div class="cards-container">
        <?php foreach ($posts as $post): ?>
        <div class="card">
            <?php if(!empty($post['image'])): ?>
                <img src="../uploads/post_images/<?= htmlspecialchars($post['image']); ?>" alt="<?= htmlspecialchars($post['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($post['title']); ?></h3>
            <p><?= htmlspecialchars(substr($post['content'],0,100)); ?>...</p>
            <div class="date"><?= $post['created_at']; ?></div>
            <div class="actions">
                <a href="edit_post.php?id=<?= $post['id']; ?>" class="edit">Edit</a>
                <a href="../php/delete_post.php?id=<?= $post['id']; ?>" class="delete" onclick="return confirm('Delete this post?')">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
