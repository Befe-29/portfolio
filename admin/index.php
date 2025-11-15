<?php
session_start();
require_once "../php/db.php";

// check authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Fetch recent projects
$projectsQuery = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6");
$projects = $projectsQuery->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent blog posts (example table 'blogs')
$blogsQuery = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 4");
$blogs = $blogsQuery->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent posts (example table 'posts')
$postsQuery = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 4");
$posts = $postsQuery->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="assets/css/admin.css">

</head>
<body>

<?php include "header.php"; ?>

<div class="content">

    <!-- Projects Section -->
    <div class="dashboard-section">
        <h2>Recent Projects</h2>
        <div class="cards-container">
        <?php foreach ($projects as $p): ?>
            <div class="card">
                <?php if($p['image']): ?>
                <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($p['title']); ?></h3>
                <p><?= htmlspecialchars($p['description']); ?></p>
                <div class="date"><?= $p['created_at']; ?></div>
                <div class="actions">
                    <a href="edit_project.php?id=<?= $p['id']; ?>" class="edit">Edit</a>
                    <a href="../php/delete_project.php?id=<?= $p['id']; ?>" class="delete" onclick="return confirm('Delete this project?')">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
<!-- Blogs Section -->
<div class="dashboard-section">
    <h2>Recent Blog Posts</h2>
    <div class="cards-container">
    <?php foreach ($blogs as $b): ?>
        <div class="card">
            <?php if (!empty($b['image'])): ?>
                <img src="../uploads/blog_images/<?= htmlspecialchars($b['image']); ?>" alt="<?= htmlspecialchars($b['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($b['title']); ?></h3>
            <p><?= htmlspecialchars(substr($b['content'], 0, 100)); ?>...</p>
            <div class="date"><?= $b['created_at']; ?></div>
        </div>
    <?php endforeach; ?>
    </div>
</div>

<!-- Posts Section -->
<div class="dashboard-section">
    <h2>Recent Posts</h2>
    <div class="cards-container">
    <?php foreach ($posts as $post): ?>
        <div class="card">
            <?php if (!empty($post['image'])): ?>
                <img src="../uploads/post_images/<?= htmlspecialchars($post['image']); ?>" alt="<?= htmlspecialchars($post['title']); ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($post['title']); ?></h3>
            <p><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</p>
            <div class="date"><?= $post['created_at']; ?></div>
        </div>
    <?php endforeach; ?>
    </div>
</div>


</div>
</body>
</html>
