<?php
include "../php/auth.php";
include "../php/db.php";

// Fetch all blogs
$blogsQuery = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
$blogs = $blogsQuery->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Blogs</title>
<link rel="stylesheet" href="assets/css/admin.css">
<style>
.cards-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: calc(33.333% - 20px);
    padding: 15px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.card h3 {
    font-size: 1.2em;
    margin-bottom: 8px;
}

.card p {
    font-size: 0.95em;
    color: #555;
    flex-grow: 1;
}

.card .date {
    font-size: 0.85em;
    color: #888;
    margin-top: 10px;
}

.card .actions {
    margin-top: 10px;
}

.card .actions a {
    text-decoration: none;
    padding: 5px 10px;
    margin-right: 5px;
    border-radius: 5px;
    font-size: 0.8em;
}

.card .edit { background: #4CAF50; color: #fff; }
.card .delete { background: #f44336; color: #fff; }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Manage Blogs</h1>
    <a href="add_blog.php" class="btn">+ Add New Blog</a><br><br>

    <div class="cards-container">
        <?php foreach ($blogs as $b): ?>
        <div class="card">
            <?php if($b['image']): ?>
            <img src="../uploads/blog_images/<?= htmlspecialchars($b['image']); ?>" alt="<?= htmlspecialchars($b['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($b['title']); ?></h3>
            <p><?= htmlspecialchars(substr($b['content'], 0, 100)) ?>...</p>
            <div class="date"><?= $b['created_at']; ?></div>
            <div class="actions">
                <a href="edit_blog.php?id=<?= $b['id']; ?>" class="edit">Edit</a>
                <a href="../php/delete_blog.php?id=<?= $b['id']; ?>" class="delete" onclick="return confirm('Delete this blog?')">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
